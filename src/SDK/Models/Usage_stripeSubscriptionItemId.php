<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, Usage_stripeSubscriptionItemIdMember1
*/
class Usage_stripeSubscriptionItemId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var Usage_stripeSubscriptionItemIdMember1|null $usage_stripeSubscriptionItemIdMember1 Composed type representation for type Usage_stripeSubscriptionItemIdMember1
    */
    private ?Usage_stripeSubscriptionItemIdMember1 $usage_stripeSubscriptionItemIdMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Usage_stripeSubscriptionItemId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Usage_stripeSubscriptionItemId {
        $result = new Usage_stripeSubscriptionItemId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setUsageStripeSubscriptionItemIdMember1(new Usage_stripeSubscriptionItemIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getUsageStripeSubscriptionItemIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getUsageStripeSubscriptionItemIdMember1());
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
     * Gets the Usage_stripeSubscriptionItemIdMember1 property value. Composed type representation for type Usage_stripeSubscriptionItemIdMember1
     * @return Usage_stripeSubscriptionItemIdMember1|null
    */
    public function getUsageStripeSubscriptionItemIdMember1(): ?Usage_stripeSubscriptionItemIdMember1 {
        return $this->usage_stripeSubscriptionItemIdMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getUsageStripeSubscriptionItemIdMember1());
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
     * Sets the Usage_stripeSubscriptionItemIdMember1 property value. Composed type representation for type Usage_stripeSubscriptionItemIdMember1
     * @param Usage_stripeSubscriptionItemIdMember1|null $value Value to set for the Usage_stripeSubscriptionItemIdMember1 property.
    */
    public function setUsageStripeSubscriptionItemIdMember1(?Usage_stripeSubscriptionItemIdMember1 $value): void {
        $this->usage_stripeSubscriptionItemIdMember1 = $value;
    }

}
