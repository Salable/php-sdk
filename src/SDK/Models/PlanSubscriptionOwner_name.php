<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes PlanSubscriptionOwner_nameMember1, string
*/
class PlanSubscriptionOwner_name implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var PlanSubscriptionOwner_nameMember1|null $planSubscriptionOwner_nameMember1 Composed type representation for type PlanSubscriptionOwner_nameMember1
    */
    private ?PlanSubscriptionOwner_nameMember1 $planSubscriptionOwner_nameMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanSubscriptionOwner_name
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanSubscriptionOwner_name {
        $result = new PlanSubscriptionOwner_name();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setPlanSubscriptionOwnerNameMember1(new PlanSubscriptionOwner_nameMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getPlanSubscriptionOwnerNameMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getPlanSubscriptionOwnerNameMember1());
        }
        return [];
    }

    /**
     * Gets the PlanSubscriptionOwner_nameMember1 property value. Composed type representation for type PlanSubscriptionOwner_nameMember1
     * @return PlanSubscriptionOwner_nameMember1|null
    */
    public function getPlanSubscriptionOwnerNameMember1(): ?PlanSubscriptionOwner_nameMember1 {
        return $this->planSubscriptionOwner_nameMember1;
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
            $writer->writeObjectValue(null, $this->getPlanSubscriptionOwnerNameMember1());
        }
    }

    /**
     * Sets the PlanSubscriptionOwner_nameMember1 property value. Composed type representation for type PlanSubscriptionOwner_nameMember1
     * @param PlanSubscriptionOwner_nameMember1|null $value Value to set for the PlanSubscriptionOwner_nameMember1 property.
    */
    public function setPlanSubscriptionOwnerNameMember1(?PlanSubscriptionOwner_nameMember1 $value): void {
        $this->planSubscriptionOwner_nameMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
