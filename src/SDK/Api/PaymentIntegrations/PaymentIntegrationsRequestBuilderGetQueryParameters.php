<?php

namespace Salable\SDK\Api\PaymentIntegrations;

/**
 * List Payment Integrations
*/
class PaymentIntegrationsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $after 
    */
    public ?string $after = null;
    
    /**
     * @var string|null $before 
    */
    public ?string $before = null;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * Instantiates a new PaymentIntegrationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public function __construct(?string $after = null, ?string $before = null, ?string $limit = null) {
        $this->after = $after;
        $this->before = $before;
        $this->limit = $limit;
    }

}
