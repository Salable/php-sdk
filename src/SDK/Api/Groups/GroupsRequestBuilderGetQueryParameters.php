<?php

namespace Salable\SDK\Api\Groups;

/**
 * List Groups
*/
class GroupsRequestBuilderGetQueryParameters 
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
     * @var string|null $owner Filter by owner ID or value.
    */
    public ?string $owner = null;
    
    /**
     * @var string|null $search Search by group name.
    */
    public ?string $search = null;
    
    /**
     * @var string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, name:asc, name:desc, owner:asc, owner:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * Instantiates a new GroupsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $owner Filter by owner ID or value.
     * @param string|null $search Search by group name.
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, name:asc, name:desc, owner:asc, owner:desc, createdAt:asc, createdAt:desc, updatedAt:asc, updatedAt:desc.
    */
    public function __construct(?string $after = null, ?string $before = null, ?array $expand = null, ?string $limit = null, ?string $owner = null, ?string $search = null, ?string $sort = null) {
        $this->after = $after;
        $this->before = $before;
        $this->expand = $expand?? [];
        $this->limit = $limit;
        $this->owner = $owner;
        $this->search = $search;
        $this->sort = $sort;
    }

}
