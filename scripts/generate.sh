#!/usr/bin/env bash
# Build one Kiota client per API version listed in versions.json, plus the entry
# points that select them. v1 is the plain client, new Salable(...), in the namespace
# Salable\SDK. Every later version is a factory on it, Salable::v2(...), in
# Salable\SDK\V2. That mapping is permanent: Salable never moves to a newer version.
# See CONTRIBUTING.md.
#
# Each entry's spec is a URL or a path relative to the repository root. To build a
# version from another spec without editing the map, set SALABLE_SPEC_<VERSION>,
# for example SALABLE_SPEC_V1=./openapi.yaml.
set -euo pipefail

root="$(cd "$(dirname "$0")/.." && pwd)"
cd "$root"

kiota="${KIOTA:-kiota}"
map="versions.json"

# versions.json documents its own fields under "about" and "fields". Only the
# "versions" list is read.
list="$(mktemp)"
trap 'rm -f "$list"' EXIT
jq '.versions' "$map" > "$list"
out="src/SDK"

jq -e '
  type == "array" and length > 0
  and all(.[];
    (.version | type == "string" and test("^v[0-9]+$"))
    and (.spec | type == "string" and length > 0)
    and (.status == "active" or .status == "deprecated")
    and ((.sunset // "2000-01-01") | type == "string" and test("^[0-9]{4}-[0-9]{2}-[0-9]{2}$")))
  and ([.[].version] | length == (unique | length))
  and any(.[]; .status == "active")
' "$list" > /dev/null || {
  echo "generate: \"versions\" in $map must be a non-empty list of {version: \"vN\", spec, status: active|deprecated, sunset?: YYYY-MM-DD} with unique versions and at least one active" >&2
  exit 1
}

# Everything below is rebuilt from the map, so a version removed from it leaves nothing behind.
rm -rf "$out" specs src/Salable.php
find src -maxdepth 1 -name 'SalableV[0-9]*.php' -delete
mkdir -p "$out" specs

newest_active="$(jq -r '[.[] | select(.status == "active") | .version] | sort_by(ltrimstr("v") | tonumber) | last' "$list")"

plain="v1"
has_plain=false
plain_deprecated=""
factories=""
names=""

# Oldest first, so the plain client in src/SDK is written before the versions nested under it.
while IFS=$'\t' read -r version spec status sunset; do
  upper="V${version#v}"
  override="SALABLE_SPEC_${upper}"
  spec="${!override:-$spec}"

  if [[ "$spec" =~ ^https?:// ]]; then
    curl -fsSL "$spec" -o "specs/$version.yaml"
    spec="specs/$version.yaml"
  fi
  [[ -f "$spec" ]] || { echo "generate: spec for $version not found at $spec" >&2; exit 1; }

  namespace="Salable\\SDK\\$upper"
  target="$out/$upper"
  if [[ "$version" == "$plain" ]]; then
    namespace="Salable\\SDK"
    target="$out"
  fi

  "$kiota" generate \
    --openapi "$spec" \
    --output "$target" \
    --language php \
    --class-name Salable \
    --namespace-name "$namespace" \
    --clean-output \
    --exclude-backward-compatible \
    --log-level error

  deprecated=""
  if [[ "$status" == "deprecated" ]]; then
    deprecated="Salable API $version is deprecated"
    [[ -n "$sunset" ]] && deprecated+=" and stops working after $sunset"
    deprecated+=". Use Salable::v${newest_active#v}()."
  fi

  names+="${names:+, }'$version'"

  if [[ "$version" == "$plain" ]]; then
    has_plain=true
    plain_deprecated="$deprecated"
    continue
  fi

  deprecated_tag=""
  [[ -n "$deprecated" ]] && deprecated_tag=$'\n     *\n     * @deprecated '"$deprecated"

  factories+="
    /**
     * Returns a client for Salable API $version. Its request builders and models are the $version
     * shapes, and every request sends version: $version.
     *
     * @param ClientInterface|null \$httpClient Replaces the default timeout, retry handler, and User-Agent. The version header is still sent.
     * @param callable|null        \$handler    Transfer handler under the default middleware. Internal tests use this. Do not combine it with \$httpClient.$deprecated_tag
     */
    public static function v${version#v}(
        string \$apiKey,
        ?string \$baseUrl = null,
        ?ClientInterface \$httpClient = null,
        ?callable \$handler = null,
    ): Salable$upper {
        return new Salable$upper(\$apiKey, \$baseUrl, \$httpClient, \$handler);
    }
"

  cat > "src/Salable$upper.php" <<PHP
<?php

// Written by scripts/generate.sh from versions.json. Do not edit.

declare(strict_types=1);

namespace Salable;

use GuzzleHttp\\ClientInterface;
use Salable\\SDK\\$upper\\Api\\ApiRequestBuilder;
use Salable\\SDK\\$upper\\Salable as GeneratedClient;

/**
 * Client for Salable API $version. Create one with Salable::v${version#v}().
 *
 * Resource calls use the Kiota request builders on {@see \$api}. Those methods
 * return promises; call wait() on the promise to get the result.
 */
final class Salable$upper extends SalableBase
{
    public readonly ApiRequestBuilder \$api;

    /**
     * @internal Use Salable::v${version#v}().
     */
    public function __construct(
        string \$apiKey,
        ?string \$baseUrl = null,
        ?ClientInterface \$httpClient = null,
        ?callable \$handler = null,
    ) {
        parent::__construct('$version', \$apiKey, \$baseUrl, \$httpClient, \$handler);
        \$client = new GeneratedClient(\$this->adapter);
        self::useCrLfMultipartWriter();
        \$this->api = \$client->api();
    }
}
PHP
done < <(jq -r 'sort_by(.version | ltrimstr("v") | tonumber) | .[] | [.version, .spec, .status, (.sunset // "")] | join("\t")' "$list")

if $has_plain; then
  deprecated_tag=""
  [[ -n "$plain_deprecated" ]] && deprecated_tag=$'\n     *\n     * @deprecated '"$plain_deprecated"

  cat > src/Salable.php <<PHP
<?php

// Written by scripts/generate.sh from versions.json. Do not edit.

declare(strict_types=1);

namespace Salable;

use GuzzleHttp\\ClientInterface;
use Salable\\SDK\\Api\\ApiRequestBuilder;
use Salable\\SDK\\Salable as GeneratedClient;

/**
 * Official PHP client for the Salable API. new Salable('your-api-key') is the $plain client:
 * its request builders and models are the $plain shapes, and every request sends version: $plain.
 * Later API versions are separate clients created from here, for example Salable::v2().
 *
 * Resource calls use the Kiota request builders on {@see \$api}. Those methods
 * return promises; call wait() on the promise to get the result.
 */
final class Salable extends SalableBase
{
    /**
     * API versions this package was built with, oldest first.
     *
     * @var list<string>
     */
    public const API_VERSIONS = [$names];

    public readonly ApiRequestBuilder \$api;

    /**
     * @param ClientInterface|null \$httpClient Replaces the default timeout, retry handler, and User-Agent. The version header is still sent.
     * @param callable|null        \$handler    Transfer handler under the default middleware. Internal tests use this. Do not combine it with \$httpClient.$deprecated_tag
     */
    public function __construct(
        string \$apiKey,
        ?string \$baseUrl = null,
        ?ClientInterface \$httpClient = null,
        ?callable \$handler = null,
    ) {
        parent::__construct('$plain', \$apiKey, \$baseUrl, \$httpClient, \$handler);
        \$client = new GeneratedClient(\$this->adapter);
        self::useCrLfMultipartWriter();
        \$this->api = \$client->api();
    }
$factories}
PHP
else
  cat > src/Salable.php <<PHP
<?php

// Written by scripts/generate.sh from versions.json. Do not edit.

declare(strict_types=1);

namespace Salable;

use GuzzleHttp\\ClientInterface;

/**
 * Entry points for the Salable API clients, for example Salable::v2().
 * API $plain has been removed from this package, so there is no new Salable(...).
 */
abstract class Salable extends SalableBase
{
    /**
     * API versions this package was built with, oldest first.
     *
     * @var list<string>
     */
    public const API_VERSIONS = [$names];
$factories}
PHP
fi
