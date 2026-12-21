<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PlanSubscriptionOwner_emailAddressMember1, string
*/
class PlanSubscriptionOwner_emailAddress implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PlanSubscriptionOwner_emailAddressMember1|null $planSubscriptionOwner_emailAddressMember1 Composed type representation for type PlanSubscriptionOwner_emailAddressMember1
    */
    private ?PlanSubscriptionOwner_emailAddressMember1 $planSubscriptionOwner_emailAddressMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanSubscriptionOwner_emailAddress
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanSubscriptionOwner_emailAddress {
        $result = new PlanSubscriptionOwner_emailAddress();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPlanSubscriptionOwnerEmailAddressMember1(new PlanSubscriptionOwner_emailAddressMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPlanSubscriptionOwnerEmailAddressMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPlanSubscriptionOwnerEmailAddressMember1());
        }
        return [];
    }

    /**
     * Gets the PlanSubscriptionOwner_emailAddressMember1 property value. Composed type representation for type PlanSubscriptionOwner_emailAddressMember1
     * @return PlanSubscriptionOwner_emailAddressMember1|null
    */
    public function getPlanSubscriptionOwnerEmailAddressMember1(): ?PlanSubscriptionOwner_emailAddressMember1 {
        return $this->planSubscriptionOwner_emailAddressMember1;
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
            $writer->writeObjectValue(null, $this->getPlanSubscriptionOwnerEmailAddressMember1());
        }
    }

    /**
     * Sets the PlanSubscriptionOwner_emailAddressMember1 property value. Composed type representation for type PlanSubscriptionOwner_emailAddressMember1
     * @param PlanSubscriptionOwner_emailAddressMember1|null $value Value to set for the PlanSubscriptionOwner_emailAddressMember1 property.
    */
    public function setPlanSubscriptionOwnerEmailAddressMember1(?PlanSubscriptionOwner_emailAddressMember1 $value): void {
        $this->planSubscriptionOwner_emailAddressMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
