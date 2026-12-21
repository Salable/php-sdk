<?php

namespace Salable\SDK\Api\Plans\Item;

use Salable\SDK\Models\BooleanString;

/**
 * Retrieve Plan
*/
class PlansItemRequestBuilderGetQueryParameters 
{
    /**
     * @var array<GetExpandQueryParameterType> $expand 
    */
    public array $expand;
    
    /**
     * @var BooleanString|null $includeArchived 
    */
    public ?BooleanString $includeArchived = null;
    
    /**
     * Instantiates a new PlansItemRequestBuilderGetQueryParameters and sets the default values.
     * @param array<GetExpandQueryParameterType>|null $expand 
     * @param BooleanString|null $includeArchived 
    */
    public function __construct(?array $expand = null, ?BooleanString $includeArchived = null) {
        $this->expand = $expand?? [];
        $this->includeArchived = $includeArchived;
    }

}
