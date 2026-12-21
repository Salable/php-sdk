<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, UsageWithRecords_stripeSubscriptionItemIdMember1
*/
class UsageWithRecords_stripeSubscriptionItemId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var UsageWithRecords_stripeSubscriptionItemIdMember1|null $usageWithRecords_stripeSubscriptionItemIdMember1 Composed type representation for type UsageWithRecords_stripeSubscriptionItemIdMember1
    */
    private ?UsageWithRecords_stripeSubscriptionItemIdMember1 $usageWithRecords_stripeSubscriptionItemIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UsageWithRecords_stripeSubscriptionItemId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UsageWithRecords_stripeSubscriptionItemId {
        $result = new UsageWithRecords_stripeSubscriptionItemId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsageWithRecordsStripeSubscriptionItemIdMember1(new UsageWithRecords_stripeSubscriptionItemIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsageWithRecordsStripeSubscriptionItemIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsageWithRecordsStripeSubscriptionItemIdMember1());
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
     * Gets the UsageWithRecords_stripeSubscriptionItemIdMember1 property value. Composed type representation for type UsageWithRecords_stripeSubscriptionItemIdMember1
     * @return UsageWithRecords_stripeSubscriptionItemIdMember1|null
    */
    public function getUsageWithRecordsStripeSubscriptionItemIdMember1(): ?UsageWithRecords_stripeSubscriptionItemIdMember1 {
        return $this->usageWithRecords_stripeSubscriptionItemIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsageWithRecordsStripeSubscriptionItemIdMember1());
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
     * Sets the UsageWithRecords_stripeSubscriptionItemIdMember1 property value. Composed type representation for type UsageWithRecords_stripeSubscriptionItemIdMember1
     * @param UsageWithRecords_stripeSubscriptionItemIdMember1|null $value Value to set for the UsageWithRecords_stripeSubscriptionItemIdMember1 property.
    */
    public function setUsageWithRecordsStripeSubscriptionItemIdMember1(?UsageWithRecords_stripeSubscriptionItemIdMember1 $value): void {
        $this->usageWithRecords_stripeSubscriptionItemIdMember1 = $value;
    }

}
