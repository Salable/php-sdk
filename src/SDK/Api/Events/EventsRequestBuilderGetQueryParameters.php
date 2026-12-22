<?php

namespace Salable\SDK\Api\Events;

/**
 * By default, the response is sorted by createdAt in descending order.
*/
class EventsRequestBuilderGetQueryParameters 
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
     * @var string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, type:asc, type:desc, createdAt:asc, createdAt:desc.
    */
    public ?string $sort = null;
    
    /**
     * @var array<GetTypesQueryParameterType> $types 
    */
    public array $types;
    
    /**
     * Instantiates a new EventsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
     * @param string|null $sort Sort results by a field and direction. Supported values: id:asc, id:desc, type:asc, type:desc, createdAt:asc, createdAt:desc.
     * @param array<GetTypesQueryParameterType>|null $types 
    */
    public function __construct(?string $after = null, ?string $before = null, ?string $limit = null, ?string $sort = null, ?array $types = null) {
        $this->after = $after;
        $this->before = $before;
        $this->limit = $limit;
        $this->sort = $sort;
        $this->types = $types?? [];
    }

}
