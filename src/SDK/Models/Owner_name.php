<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes Owner_nameMember1, string
*/
class Owner_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var Owner_nameMember1|null $owner_nameMember1 Composed type representation for type Owner_nameMember1
    */
    private ?Owner_nameMember1 $owner_nameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Owner_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Owner_name {
        $result = new Owner_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setOwnerNameMember1(new Owner_nameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getOwnerNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getOwnerNameMember1());
        }
        return [];
    }

    /**
     * Gets the Owner_nameMember1 property value. Composed type representation for type Owner_nameMember1
     * @return Owner_nameMember1|null
    */
    public function getOwnerNameMember1(): ?Owner_nameMember1 {
        return $this->owner_nameMember1;
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getOwnerNameMember1());
        }
    }

    /**
     * Sets the Owner_nameMember1 property value. Composed type representation for type Owner_nameMember1
     * @param Owner_nameMember1|null $value Value to set for the Owner_nameMember1 property.
    */
    public function setOwnerNameMember1(?Owner_nameMember1 $value): void {
        $this->owner_nameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
