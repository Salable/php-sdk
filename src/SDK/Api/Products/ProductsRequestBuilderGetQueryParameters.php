<?php

namespace Salable\SDK\Api\Products;

use Salable\SDK\Models\BooleanString;

/**
 * Returns a list of your products. By default, products are sorted by `createdAt` in descending order.
*/
class ProductsRequestBuilderGetQueryParameters 
{
    /**
     * @var string|null $after Return records after this cursor for forward pagination. Use the `nextCursor` from a previous response.
    */
    public ?string $after = null;
    
    /**
     * @var string|null $before Return records before this cursor for backwards pagination. Use the `previousCursor` from a previous response.
    */
    public ?string $before = null;
    
    /**
     * @var array<GetExpandQueryParameterType> $expand Expand related resources inline. Accepts a comma-separated list. Supported values: `plans`, `settings`.
    */
    public array $expand;
    
    /**
     * @var BooleanString|null $includeArchived When set to `true`, includes archived products in the results. Defaults to `false`.
    */
    public ?BooleanString $includeArchived = null;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * @var string|null $search Filter products by name.
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: name:asc, name:desc, id:asc, id:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * Instantiates a new ProductsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after Return records after this cursor for forward pagination. Use the `nextCursor` from a previous response.
     * @param string|null $before Return records before this cursor for backwards pagination. Use the `previousCursor` from a previous response.
     * @param array<GetExpandQueryParameterType>|null $expand Expand related resources inline. Accepts a comma-separated list. Supported values: `plans`, `settings`.
     * @param BooleanString|null $includeArchived When set to `true`, includes archived products in the results. Defaults to `false`.
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $search Filter products by name.
     * @param string|null $sort Sort results by a field and direction. Supported values: name:asc, name:desc, id:asc, id:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public function __construct(?string $after = null, ?string $before = null, ?array $expand = null, ?BooleanString $includeArchived = null, ?string $limit = null, ?string $search = null, ?string $sort = null) {
        $this->after = $after;
        $this->before = $before;
        $this->expand = $expand?? [];
        $this->includeArchived = $includeArchived;
        $this->limit = $limit;
        $this->search = $search;
        $this->sort = $sort;
    }

}
