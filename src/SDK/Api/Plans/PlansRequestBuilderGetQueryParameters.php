<?php

namespace Salable\SDK\Api\Plans;

use Salable\SDK\Models\BooleanString;
use Salable\SDK\Models\Currency;

/**
 * List Plans
*/
class PlansRequestBuilderGetQueryParameters 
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
     * @var Currency|null $currency 
    */
    public ?Currency $currency = null;
    
    /**
     * @var array<GetExpandQueryParameterType> $expand 
    */
    public array $expand;
    
    /**
     * @var BooleanString|null $includeArchived 
    */
    public ?BooleanString $includeArchived = null;
    
    /**
     * @var BooleanString|null $includeFilterOptions 
    */
    public ?BooleanString $includeFilterOptions = null;
    
    /**
     * @var GetIntervalQueryParameterType|null $interval 
    */
    public ?GetIntervalQueryParameterType $interval = null;
    
    /**
     * @var string|null $intervalCount 
    */
    public ?string $intervalCount = null;
    
    /**
     * @var string|null $isActive 
    */
    public ?string $isActive = null;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * @var array<string>|null $product Accepts a comma-separated list of product IDs. Returns plans belonging to any of the specified product IDs.
    */
    public ?array $product = null;
    
    /**
     * @var array<string>|null $productId Deprecated: use `product` instead.
    */
    public ?array $productId = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, name:asc, name:desc, product:asc, product:desc, status:asc, status:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * Instantiates a new PlansRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param Currency|null $currency 
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param BooleanString|null $includeArchived 
     * @param BooleanString|null $includeFilterOptions 
     * @param GetIntervalQueryParameterType|null $interval 
     * @param string|null $intervalCount 
     * @param string|null $isActive 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param array<string>|null $product Accepts a comma-separated list of product IDs. Returns plans belonging to any of the specified product IDs.
     * @param array<string>|null $productId Deprecated: use `product` instead.
     * @param string|null $search 
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, name:asc, name:desc, product:asc, product:desc, status:asc, status:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public function __construct(?string $after = null, ?string $before = null, ?Currency $currency = null, ?array $expand = null, ?BooleanString $includeArchived = null, ?BooleanString $includeFilterOptions = null, ?GetIntervalQueryParameterType $interval = null, ?string $intervalCount = null, ?string $isActive = null, ?string $limit = null, ?array $product = null, ?array $productId = null, ?string $search = null, ?string $sort = null) {
        $this->after = $after;
        $this->before = $before;
        $this->currency = $currency;
        $this->expand = $expand?? [];
        $this->includeArchived = $includeArchived;
        $this->includeFilterOptions = $includeFilterOptions;
        $this->interval = $interval;
        $this->intervalCount = $intervalCount;
        $this->isActive = $isActive;
        $this->limit = $limit;
        $this->product = $product;
        $this->productId = $productId;
        $this->search = $search;
        $this->sort = $sort;
    }

}
