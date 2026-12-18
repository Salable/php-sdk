<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, Usage_inactiveAtMember1
*/
class Usage_inactiveAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var Usage_inactiveAtMember1|null $usage_inactiveAtMember1 Composed type representation for type Usage_inactiveAtMember1
    */
    private ?Usage_inactiveAtMember1 $usage_inactiveAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Usage_inactiveAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Usage_inactiveAt {
        $result = new Usage_inactiveAt();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsageInactiveAtMember1(new Usage_inactiveAtMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsageInactiveAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsageInactiveAtMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Gets the Usage_inactiveAtMember1 property value. Composed type representation for type Usage_inactiveAtMember1
     * @return Usage_inactiveAtMember1|null
    */
    public function getUsageInactiveAtMember1(): ?Usage_inactiveAtMember1 {
        return $this->usage_inactiveAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsageInactiveAtMember1());
        }
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

    /**
     * Sets the Usage_inactiveAtMember1 property value. Composed type representation for type Usage_inactiveAtMember1
     * @param Usage_inactiveAtMember1|null $value Value to set for the Usage_inactiveAtMember1 property.
    */
    public function setUsageInactiveAtMember1(?Usage_inactiveAtMember1 $value): void {
        $this->usage_inactiveAtMember1 = $value;
    }

}
