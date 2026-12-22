<?php

// Written by scripts/generate.sh from versions.json. Do not edit.

declare(strict_types=1);

namespace Salable;

use GuzzleHttp\ClientInterface;
use Salable\SDK\Api\ApiRequestBuilder;
use Salable\SDK\Salable as GeneratedClient;

/**
 * Official PHP client for the Salable API. new Salable('your-api-key') is the v1 client:
 * its request builders and models are the v1 shapes, and every request sends version: v1.
 * Later API versions are separate clients created from here, for example Salable::v2().
 *
 * Resource calls use the Kiota request builders on {@see $api}. Those methods
 * return promises; call wait() on the promise to get the result.
 */
final class Salable extends SalableBase
{
    /**
     * API versions this package was built with, oldest first.
     *
     * @var list<string>
     */
    public const API_VERSIONS = ['v1'];

    public readonly ApiRequestBuilder $api;

    /**
     * @param ClientInterface|null $httpClient Replaces the default timeout, retry handler, and User-Agent. The version header is still sent.
     * @param callable|null        $handler    Transfer handler under the default middleware. Internal tests use this. Do not combine it with $httpClient.
     */
    public function __construct(
        string $apiKey,
        ?string $baseUrl = null,
        ?ClientInterface $httpClient = null,
        ?callable $handler = null,
    ) {
        parent::__construct('v1', $apiKey, $baseUrl, $httpClient, $handler);
        $client = new GeneratedClient($this->adapter);
        self::useCrLfMultipartWriter();
        $this->api = $client->api();
    }
}
