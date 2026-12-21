<?php

namespace Salable\SDK\Api\Plans\Item;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;
use Salable\SDK\Models\BooleanString;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PlansItemRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PlansItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PlansItemRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PlansItemRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PlansItemRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PlansItemRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PlansItemRequestBuilderGetQueryParameters.
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param BooleanString|null $includeArchived 
     * @return PlansItemRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?BooleanString $includeArchived = null): PlansItemRequestBuilderGetQueryParameters {
        return new PlansItemRequestBuilderGetQueryParameters($expand, $includeArchived);
    }

}
