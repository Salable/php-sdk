<?php

declare(strict_types=1);

namespace Salable;

use Composer\InstalledVersions;
use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware as GuzzleMiddleware;
use GuzzleHttp\Utils;
use InvalidArgumentException;
use Microsoft\Kiota\Abstractions\ApiClientBuilder;
use Microsoft\Kiota\Abstractions\Authentication\BaseBearerTokenAuthenticationProvider;
use Microsoft\Kiota\Http\GuzzleRequestAdapter;
use Microsoft\Kiota\Http\Middleware\HeadersInspectionHandler;
use Microsoft\Kiota\Http\Middleware\KiotaMiddleware;
use Microsoft\Kiota\Http\Middleware\ParametersNameDecodingHandler;
use Microsoft\Kiota\Http\Middleware\RetryHandler;
use Microsoft\Kiota\Http\Middleware\UserAgentHandler;
use Microsoft\Kiota\Http\Middleware\Options\UserAgentHandlerOption;
use OutOfBoundsException;
use Psr\Http\Message\RequestInterface;
use Salable\Serialization\CrLfMultipartSerializationWriterFactory;

/**
 * What every API version's client shares: authentication, the default HTTP stack, and the
 * version header. The clients themselves are generated from versions.json: Salable for v1,
 * and SalableV2, SalableV3, and so on for later versions. Each one carries its version's
 * request builders and models on $api and sends the same version on every request, so the
 * two cannot disagree.
 */
abstract class SalableBase
{
    public const DEFAULT_BASE_URL = 'https://salable.app';

    public const DEFAULT_TIMEOUT = 30.0;

    private const PRODUCT_NAME = 'salable-php';

    private const VERSION_HANDLER_NAME = 'salableVersion';

    /**
     * API version this client was built for. Sent on the version header.
     */
    public readonly string $apiVersion;

    /**
     * Adapter the generated client for this version sends through.
     */
    protected readonly GuzzleRequestAdapter $adapter;

    private readonly ClientInterface $httpClient;

    /**
     * @param ClientInterface|null $httpClient Replaces the default timeout, retry handler, and User-Agent. The version header is still sent.
     * @param callable|null        $handler    Transfer handler under the default middleware. Internal tests use this. Do not combine it with $httpClient.
     */
    protected function __construct(
        string $apiVersion,
        string $apiKey,
        ?string $baseUrl,
        ?ClientInterface $httpClient,
        ?callable $handler,
    ) {
        if (trim($apiKey) === '') {
            throw new InvalidArgumentException('salable: api key is required');
        }
        if ($httpClient !== null && $handler !== null) {
            throw new InvalidArgumentException('salable: pass either an HTTP client or a handler, not both');
        }
        if ($httpClient !== null && !$httpClient instanceof Client) {
            throw new InvalidArgumentException('salable: http client must be a GuzzleHttp\Client');
        }

        $this->apiVersion = $apiVersion;
        $origin = self::validateBaseUrl($baseUrl ?? self::DEFAULT_BASE_URL);
        $this->httpClient = $httpClient === null
            ? self::defaultHttpClient($handler, $this->apiVersion)
            : self::clientSendingVersion($httpClient, $this->apiVersion);

        $tokenProvider = new ApiKeyAccessTokenProvider($apiKey, self::allowedHosts($origin));
        $authProvider = new BaseBearerTokenAuthenticationProvider($tokenProvider);
        $this->adapter = new GuzzleRequestAdapter($authProvider, null, null, $this->httpClient);
        $this->adapter->setBaseUrl($origin);
    }

    /**
     * Package version when installed by Composer, or 0.0.0 for a local checkout.
     */
    public static function version(): string
    {
        if (!class_exists(InstalledVersions::class)) {
            return '0.0.0';
        }

        try {
            $version = InstalledVersions::getPrettyVersion('salable/sdk');
        } catch (OutOfBoundsException) {
            return '0.0.0';
        }

        if (!is_string($version) || $version === '' || str_starts_with($version, 'dev-')) {
            return '0.0.0';
        }

        return ltrim($version, 'v');
    }

    /**
     * A generated client registers Kiota's multipart writer, which uses LF. Each version's
     * client calls this after building its generated client, so regeneration does not drop
     * the CRLF writer.
     */
    protected static function useCrLfMultipartWriter(): void
    {
        ApiClientBuilder::registerDefaultSerializer(CrLfMultipartSerializationWriterFactory::class);
    }

    private static function validateBaseUrl(string $baseUrl): string
    {
        $parts = parse_url($baseUrl);
        $scheme = is_array($parts) ? ($parts['scheme'] ?? '') : '';
        $host = is_array($parts) ? ($parts['host'] ?? '') : '';
        if ($host === '' || ($scheme !== 'https' && $scheme !== 'http')) {
            throw new InvalidArgumentException(sprintf('salable: invalid base URL "%s"', $baseUrl));
        }

        return rtrim($baseUrl, '/');
    }

    /**
     * Sets the version header closest to the network, so retries send it again.
     */
    private static function versionHeaderMiddleware(string $version): callable
    {
        return static function (callable $handler) use ($version): callable {
            return static function (RequestInterface $request, array $options) use ($handler, $version) {
                return $handler($request->withHeader('version', $version), $options);
            };
        };
    }

    /**
     * @return list<string>
     */
    private static function allowedHosts(string $baseUrl): array
    {
        $host = parse_url($baseUrl, PHP_URL_HOST);
        $hosts = ['salable.app'];
        if (is_string($host) && $host !== '' && !in_array($host, $hosts, true)) {
            $hosts[] = $host;
        }

        return $hosts;
    }

    private static function defaultHttpClient(?callable $handler, string $version): Client
    {
        $userAgent = new UserAgentHandlerOption();
        $userAgent->setProductName(self::PRODUCT_NAME);
        $userAgent->setProductVersion(self::version());

        $stack = new HandlerStack($handler ?? Utils::chooseHandler());
        $stack->push(KiotaMiddleware::parameterNamesDecoding(), ParametersNameDecodingHandler::HANDLER_NAME);
        $stack->push(GuzzleMiddleware::redirect(), 'kiotaRedirectHandler');
        $stack->push(KiotaMiddleware::userAgent($userAgent), UserAgentHandler::HANDLER_NAME);
        $stack->push(KiotaMiddleware::retry(), RetryHandler::HANDLER_NAME);
        $stack->push(KiotaMiddleware::headersInspection(), HeadersInspectionHandler::HANDLER_NAME);
        $stack->unshift(self::versionHeaderMiddleware($version), self::VERSION_HANDLER_NAME);

        return new Client([
            'handler' => $stack,
            'timeout' => self::DEFAULT_TIMEOUT,
        ]);
    }

    /**
     * Returns a client that sends the version header without changing the caller's client.
     */
    private static function clientSendingVersion(Client $client, string $version): Client
    {
        $config = $client->getConfig();
        $inner = $config['handler'] ?? Utils::chooseHandler();
        $stack = new HandlerStack($inner);
        $stack->unshift(self::versionHeaderMiddleware($version), self::VERSION_HANDLER_NAME);
        $config['handler'] = $stack;

        return new Client($config);
    }
}
