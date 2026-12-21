<?php

namespace Salable\SDK\Api\LineItems\Item;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Salable\SDK\Models\LineItemUpdateFlatRate;
use Salable\SDK\Models\LineItemUpdateMetered;
use Salable\SDK\Models\LineItemUpdatePerSeat;
use Salable\SDK\Models\LineItemUpdateToken;

/**
 * Composed type wrapper for classes LineItemUpdateFlatRate, LineItemUpdateMetered, LineItemUpdatePerSeat, LineItemUpdateToken
*/
class UpdateLineItemRequestSchema implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var LineItemUpdateFlatRate|null $lineItemUpdateFlatRate Composed type representation for type LineItemUpdateFlatRate
    */
    private ?LineItemUpdateFlatRate $lineItemUpdateFlatRate = null;
    
    /**
     * @var LineItemUpdateMetered|null $lineItemUpdateMetered Composed type representation for type LineItemUpdateMetered
    */
    private ?LineItemUpdateMetered $lineItemUpdateMetered = null;
    
    /**
     * @var LineItemUpdatePerSeat|null $lineItemUpdatePerSeat Composed type representation for type LineItemUpdatePerSeat
    */
    private ?LineItemUpdatePerSeat $lineItemUpdatePerSeat = null;
    
    /**
     * @var LineItemUpdateToken|null $lineItemUpdateToken Composed type representation for type LineItemUpdateToken
    */
    private ?LineItemUpdateToken $lineItemUpdateToken = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateLineItemRequestSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateLineItemRequestSchema {
        $result = new UpdateLineItemRequestSchema();
        $result->setLineItemUpdateFlatRate(new LineItemUpdateFlatRate());
        $result->setLineItemUpdateMetered(new LineItemUpdateMetered());
        $result->setLineItemUpdatePerSeat(new LineItemUpdatePerSeat());
        $result->setLineItemUpdateToken(new LineItemUpdateToken());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getLineItemUpdateFlatRate() !== null || $this->getLineItemUpdateMetered() !== null || $this->getLineItemUpdatePerSeat() !== null || $this->getLineItemUpdateToken() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getLineItemUpdateFlatRate(), $this->getLineItemUpdateMetered(), $this->getLineItemUpdatePerSeat(), $this->getLineItemUpdateToken());
        }
        return [];
    }

    /**
     * Gets the LineItemUpdateFlatRate property value. Composed type representation for type LineItemUpdateFlatRate
     * @return LineItemUpdateFlatRate|null
    */
    public function getLineItemUpdateFlatRate(): ?LineItemUpdateFlatRate {
        return $this->lineItemUpdateFlatRate;
    }

    /**
     * Gets the LineItemUpdateMetered property value. Composed type representation for type LineItemUpdateMetered
     * @return LineItemUpdateMetered|null
    */
    public function getLineItemUpdateMetered(): ?LineItemUpdateMetered {
        return $this->lineItemUpdateMetered;
    }

    /**
     * Gets the LineItemUpdatePerSeat property value. Composed type representation for type LineItemUpdatePerSeat
     * @return LineItemUpdatePerSeat|null
    */
    public function getLineItemUpdatePerSeat(): ?LineItemUpdatePerSeat {
        return $this->lineItemUpdatePerSeat;
    }

    /**
     * Gets the LineItemUpdateToken property value. Composed type representation for type LineItemUpdateToken
     * @return LineItemUpdateToken|null
    */
    public function getLineItemUpdateToken(): ?LineItemUpdateToken {
        return $this->lineItemUpdateToken;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getLineItemUpdateFlatRate(), $this->getLineItemUpdateMetered(), $this->getLineItemUpdatePerSeat(), $this->getLineItemUpdateToken());
    }

    /**
     * Sets the LineItemUpdateFlatRate property value. Composed type representation for type LineItemUpdateFlatRate
     * @param LineItemUpdateFlatRate|null $value Value to set for the LineItemUpdateFlatRate property.
    */
    public function setLineItemUpdateFlatRate(?LineItemUpdateFlatRate $value): void {
        $this->lineItemUpdateFlatRate = $value;
    }

    /**
     * Sets the LineItemUpdateMetered property value. Composed type representation for type LineItemUpdateMetered
     * @param LineItemUpdateMetered|null $value Value to set for the LineItemUpdateMetered property.
    */
    public function setLineItemUpdateMetered(?LineItemUpdateMetered $value): void {
        $this->lineItemUpdateMetered = $value;
    }

    /**
     * Sets the LineItemUpdatePerSeat property value. Composed type representation for type LineItemUpdatePerSeat
     * @param LineItemUpdatePerSeat|null $value Value to set for the LineItemUpdatePerSeat property.
    */
    public function setLineItemUpdatePerSeat(?LineItemUpdatePerSeat $value): void {
        $this->lineItemUpdatePerSeat = $value;
    }

    /**
     * Sets the LineItemUpdateToken property value. Composed type representation for type LineItemUpdateToken
     * @param LineItemUpdateToken|null $value Value to set for the LineItemUpdateToken property.
    */
    public function setLineItemUpdateToken(?LineItemUpdateToken $value): void {
        $this->lineItemUpdateToken = $value;
    }

}
