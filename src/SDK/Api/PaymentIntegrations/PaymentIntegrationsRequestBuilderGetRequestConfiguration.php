<?php

namespace Salable\SDK\Api\PaymentIntegrations;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PaymentIntegrationsRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PaymentIntegrationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PaymentIntegrationsRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PaymentIntegrationsRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PaymentIntegrationsRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PaymentIntegrationsRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PaymentIntegrationsRequestBuilderGetQueryParameters.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @return PaymentIntegrationsRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?string $after = null, ?string $before = null, ?string $limit = null): PaymentIntegrationsRequestBuilderGetQueryParameters {
        return new PaymentIntegrationsRequestBuilderGetQueryParameters($after, $before, $limit);
    }

}
