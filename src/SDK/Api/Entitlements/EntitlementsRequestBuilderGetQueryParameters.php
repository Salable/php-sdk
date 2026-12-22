<?php

namespace Salable\SDK\Api\Entitlements;

/**
 * List Entitlements
*/
class EntitlementsRequestBuilderGetQueryParameters 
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
     * @var string|null $plan Returns only entitlements linked to this plan ID.
    */
    public ?string $plan = null;
    
    /**
     * @var string|null $planId Deprecated: use `plan` instead.
    */
    public ?string $planId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * Instantiates a new EntitlementsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $plan Returns only entitlements linked to this plan ID.
     * @param string|null $planId Deprecated: use `plan` instead.
     * @param string|null $search 
     * @param string|null $sort Sort results by a field and direction. Supported values: name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public function __construct(?string $after = null, ?string $before = null, ?string $limit = null, ?string $plan = null, ?string $planId = null, ?string $search = null, ?string $sort = null) {
        $this->after = $after;
        $this->before = $before;
        $this->limit = $limit;
        $this->plan = $plan;
        $this->planId = $planId;
        $this->search = $search;
        $this->sort = $sort;
    }

}
