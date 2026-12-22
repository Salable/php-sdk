<?php

namespace Salable\SDK\Api\Destinations;

/**
 * A paginated endpoint that returns a list of event destinations.
*/
class DestinationsRequestBuilderGetQueryParameters 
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
     * @var string|null $event Returns only destinations linked to this event ID.
    */
    public ?string $event = null;
    
    /**
     * @var string|null $eventId Deprecated: use `event` instead.
    */
    public ?string $eventId = null;
    
    /**
     * @var string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public ?string $limit = null;
    
    /**
     * Instantiates a new DestinationsRequestBuilderGetQueryParameters and sets the default values.
     * @param string|null $after 
     * @param string|null $before 
     * @param string|null $event Returns only destinations linked to this event ID.
     * @param string|null $eventId Deprecated: use `event` instead.
     * @param string|null $limit The number of records returned in a response. Value between 1 and 100. Defaults to 25.
    */
    public function __construct(?string $after = null, ?string $before = null, ?string $event = null, ?string $eventId = null, ?string $limit = null) {
        $this->after = $after;
        $this->before = $before;
        $this->event = $event;
        $this->eventId = $eventId;
        $this->limit = $limit;
    }

}
