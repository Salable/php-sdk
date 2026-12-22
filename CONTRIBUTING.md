# Contributing

The supported PHP versions are 8.2, 8.3, 8.4, and 8.5.

## API versions

`versions.json` lists the API versions this package ships. The PR and release workflows build exactly what it lists:

```json
{
  "about": "...",
  "fields": { "version": "...", "spec": "...", "status": "...", "sunset": "..." },
  "versions": [
    { "version": "v1", "spec": "https://salable.app/openapi.yaml", "status": "deprecated", "sunset": "2027-06-30" },
    { "version": "v2", "spec": "https://salable.app/openapi.v2.yaml", "status": "active" }
  ]
}
```

`about` and `fields` are documentation: they describe each property and when to change it, and the scripts ignore them. Only `versions` is read.

| Field | Meaning |
|-------|---------|
| `version` | `v` and a number. It is the value sent on the `version` header. `v1` is the plain client, `new Salable(...)`. Any other version is a factory on it: `v2` gives `Salable::v2(...)`. |
| `spec` | URL of that version's OpenAPI description, or a path relative to the repository root. |
| `status` | `active` or `deprecated`. At least one entry must be active. |
| `sunset` | Optional `YYYY-MM-DD`. Quoted in the deprecation notice. |

To change what is published, edit this file, run `./scripts/generate.sh`, and commit the result. No hand-written file needs to change to add or deprecate a version.

`new Salable(...)` is `v1` permanently. Do not repoint it at a newer version: a package upgrade would then change which API version existing code calls, with no error where the shapes happen to match.

| Change | Edit | Commit type |
|--------|------|-------------|
| Add a version | Add an entry | `feat:` |
| Deprecate a version | Set `status` to `deprecated`, and `sunset` if there is a date | `feat:` |
| Remove a version | Delete the entry | `feat!:` |

Removing a version also means moving the hand-written tests, the example, and the README examples off it. The tests name a version in their imports and in `SalableTest::API_VERSION`. Once `v1` is removed there is no `new Salable(...)`; `Salable` remains as the home of the `Salable::v2(...)` entry points.

## Generated client

`scripts/generate.sh` rebuilds all of the following from `versions.json`. Do not edit them by hand:

- `src/SDK/`: the Kiota client for `v1`, in the namespace `Salable\SDK`.
- `src/SDK/V2/`, `src/SDK/V3/`, and so on: one Kiota client per later version, in `Salable\SDK\V2`, `Salable\SDK\V3`.
- `src/Salable.php`: the `Salable` client for `v1`, the `Salable::v2(...)` entry points, and `Salable::API_VERSIONS`.
- `src/SalableV2.php` and so on: the client class for each later version.

Everything the versions share (authentication, retries, the User-Agent, the version header) is hand-written in `src/SalableBase.php` and does not name a version. Changes that should survive regeneration belong there or in `src/ApiKeyAccessTokenProvider.php`. Changes to the API surface belong in the published spec; the SDK generates from it unmodified.

These generated files are committed. Composer installs `salable/sdk` from the git tag, so the tag has to contain them. The release workflow regenerates them and includes them in the release commit, so you do not need to keep them in step with the published spec by hand.

The specs are not committed. `generate.sh` downloads each one into `specs/` on every run. It needs [Kiota](https://github.com/microsoft/kiota) 1.40, `jq`, and `curl`:

```bash
./scripts/generate.sh
```

## Checks

```bash
composer validate --strict
composer install
vendor/bin/php-cs-fixer fix --dry-run --diff
vendor/bin/phpstan analyse --no-progress
vendor/bin/phpunit
```

The PR workflow generates the clients from `versions.json` with Kiota 1.40.0, then runs these checks on each supported PHP version. One test checks every built version without naming any: each has an entry point, the right request builders, and sends its own `version` header.

## Commits and versions

Use conventional commits. `feat` and `fix` drive minor and patch releases. A breaking spec change uses `feat!:` or a `BREAKING CHANGE:` footer.

A push to `main` or `beta` runs the Release SDK workflow. The Salable API pipeline dispatches it when the published spec changes, and you can also run it by hand from the Actions tab. Every run downloads the spec for each version in `versions.json` once, runs the pull request checks on every supported PHP version against those specs, then generates, tests, and releases from the same files. A dispatched run commits the regenerated client as `fix: openapi spec updated` so a patch version is cut. A push does the same only when the published spec has moved since the client was last committed. Either way the tag contains the client that was tested.

Publish the preview from the `beta` branch. semantic-release tags that branch as `v1.0.0-beta.1`, `v1.0.0-beta.2`, and so on, and marks the GitHub Release as a prerelease. Composer treats the `-beta` suffix as beta stability, so applications install it only when they opt in:

```bash
composer require salable/sdk:^1.0@beta
```

`v1.0.0` is published from `main`. A push to `main` tags the next stable version. The `beta` branch remains the prerelease line.

semantic-release tags the release, writes `CHANGELOG.md`, and commits the regenerated client. It authenticates with a GitHub App token, the same way the Ruby SDK does. The app needs repository permissions **Contents**, **Issues**, and **Pull requests** set to read and write. Leave the webhook inactive.

Create the app on the Salable organization so it can be installed on `Salable/php-sdk`. On the repository, set the Actions secret `PRIVATE_KEY` to the app private key, and set `CLIENT_ID` as either an Actions secret or a repository variable. The release workflow reads `secrets.CLIENT_ID` first, then `vars.CLIENT_ID`.

## Publishing

semantic-release creates the GitHub tag and changelog. Beta tags are GitHub prereleases. Packagist publishes `salable/sdk` from those tags, including `v1.0.0-beta.N`, only after a one-time setup:

1. Submit [github.com/Salable/php-sdk](https://github.com/Salable/php-sdk) on [Packagist](https://packagist.org/packages/submit) as `salable/sdk`.
2. Enable the Packagist GitHub webhook so new tags update the package automatically.

That registration is outside this repository. CI does not call the Packagist API.
