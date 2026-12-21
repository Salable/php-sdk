<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, UsageWithRecords_inactiveAtMember1
*/
class UsageWithRecords_inactiveAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var UsageWithRecords_inactiveAtMember1|null $usageWithRecords_inactiveAtMember1 Composed type representation for type UsageWithRecords_inactiveAtMember1
    */
    private ?UsageWithRecords_inactiveAtMember1 $usageWithRecords_inactiveAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageWithRecords_inactiveAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageWithRecords_inactiveAt {
        $result = new UsageWithRecords_inactiveAt();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsageWithRecordsInactiveAtMember1(new UsageWithRecords_inactiveAtMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsageWithRecordsInactiveAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsageWithRecordsInactiveAtMember1());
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
     * Gets the UsageWithRecords_inactiveAtMember1 property value. Composed type representation for type UsageWithRecords_inactiveAtMember1
     * @return UsageWithRecords_inactiveAtMember1|null
    */
    public function getUsageWithRecordsInactiveAtMember1(): ?UsageWithRecords_inactiveAtMember1 {
        return $this->usageWithRecords_inactiveAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsageWithRecordsInactiveAtMember1());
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
     * Sets the UsageWithRecords_inactiveAtMember1 property value. Composed type representation for type UsageWithRecords_inactiveAtMember1
     * @param UsageWithRecords_inactiveAtMember1|null $value Value to set for the UsageWithRecords_inactiveAtMember1 property.
    */
    public function setUsageWithRecordsInactiveAtMember1(?UsageWithRecords_inactiveAtMember1 $value): void {
        $this->usageWithRecords_inactiveAtMember1 = $value;
    }

}
