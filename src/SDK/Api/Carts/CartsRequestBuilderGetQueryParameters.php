<?php

namespace Salable\SDK\Api\Carts;

/**
 * Returns a list of active carts. By default, carts are sorted by creation date in descending order.
*/
class CartsRequestBuilderGetQueryParameters 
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
     * @var array<GetExpandQueryParameterType> $expand Expand related resources inline. Accepts a comma-separated list. Supported values: `owner`.
    */
    public array $expand;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * @var array<string>|null $owner Filter by owner ID. Accepts a comma-separated list of owner IDs.
    */
    public ?array $owner = null;
    
    /**
     * @var array<string>|null $ownerId Deprecated: use `owner` instead.
    */
    public ?array $ownerId = null;
    
    /**
     * @var string|null $search Search carts by ID.
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, owner:asc, owner:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc, status:asc, status:desc.
    */
    public ?string $sort = null;
    
    /**
     * @var array<GetStatusQueryParameterType> $status Filter by cart status. Accepts a comma-separated list. One of `active`, `abandoned`, `complete`.
    */
    public array $status;
    
    /**
     * Instantiates a new CartsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after Return records after this cursor for forward pagination. Use the `nextCursor` from a previous response.
     * @param string|null $before Return records before this cursor for backwards pagination. Use the `previousCursor` from a previous response.
     * @param array<GetExpandQueryParameterType>|null $expand Expand related resources inline. Accepts a comma-separated list. Supported values: `owner`.
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param array<string>|null $owner Filter by owner ID. Accepts a comma-separated list of owner IDs.
     * @param array<string>|null $ownerId Deprecated: use `owner` instead.
     * @param string|null $search Search carts by ID.
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, owner:asc, owner:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc, status:asc, status:desc.
     * @param array<GetStatusQueryParameterType>|null $status Filter by cart status. Accepts a comma-separated list. One of `active`, `abandoned`, `complete`.
    */
    public function __construct(?string $after = null, ?string $before = null, ?array $expand = null, ?string $limit = null, ?array $owner = null, ?array $ownerId = null, ?string $search = null, ?string $sort = null, ?array $status = null) {
        $this->after = $after;
        $this->before = $before;
        $this->expand = $expand?? [];
        $this->limit = $limit;
        $this->owner = $owner;
        $this->ownerId = $ownerId;
        $this->search = $search;
        $this->sort = $sort;
        $this->status = $status?? [];
    }

}
