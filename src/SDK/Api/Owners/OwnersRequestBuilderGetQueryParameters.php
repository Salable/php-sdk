<?php

namespace Salable\SDK\Api\Owners;

/**
 * List Owners
*/
class OwnersRequestBuilderGetQueryParameters 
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
     * @var array<GetExpandQueryParameterType> $expand 
    */
    public array $expand;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * @var string|null $search 
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, value:asc, value:desc, name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * @var string|null $stripeCustomer Filter by Stripe customer ID.
    */
    public ?string $stripeCustomer = null;
    
    /**
     * @var string|null $stripeCustomerId Deprecated: use `stripeCustomer` instead.
    */
    public ?string $stripeCustomerId = null;
    
    /**
     * Instantiates a new OwnersRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $search 
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, value:asc, value:desc, name:asc, name:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
     * @param string|null $stripeCustomer Filter by Stripe customer ID.
     * @param string|null $stripeCustomerId Deprecated: use `stripeCustomer` instead.
    */
    public function __construct(?string $after = null, ?string $before = null, ?array $expand = null, ?string $limit = null, ?string $search = null, ?string $sort = null, ?string $stripeCustomer = null, ?string $stripeCustomerId = null) {
        $this->after = $after;
        $this->before = $before;
        $this->expand = $expand?? [];
        $this->limit = $limit;
        $this->search = $search;
        $this->sort = $sort;
        $this->stripeCustomer = $stripeCustomer;
        $this->stripeCustomerId = $stripeCustomerId;
    }

}
