<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, SubscriptionPlanWithEntitlements_archivedAtMember1
*/
class SubscriptionPlanWithEntitlements_archivedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var SubscriptionPlanWithEntitlements_archivedAtMember1|null $subscriptionPlanWithEntitlements_archivedAtMember1 Composed type representation for type SubscriptionPlanWithEntitlements_archivedAtMember1
    */
    private ?SubscriptionPlanWithEntitlements_archivedAtMember1 $subscriptionPlanWithEntitlements_archivedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubscriptionPlanWithEntitlements_archivedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubscriptionPlanWithEntitlements_archivedAt {
        $result = new SubscriptionPlanWithEntitlements_archivedAt();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSubscriptionPlanWithEntitlementsArchivedAtMember1(new SubscriptionPlanWithEntitlements_archivedAtMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSubscriptionPlanWithEntitlementsArchivedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSubscriptionPlanWithEntitlementsArchivedAtMember1());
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
     * Gets the SubscriptionPlanWithEntitlements_archivedAtMember1 property value. Composed type representation for type SubscriptionPlanWithEntitlements_archivedAtMember1
     * @return SubscriptionPlanWithEntitlements_archivedAtMember1|null
    */
    public function getSubscriptionPlanWithEntitlementsArchivedAtMember1(): ?SubscriptionPlanWithEntitlements_archivedAtMember1 {
        return $this->subscriptionPlanWithEntitlements_archivedAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getSubscriptionPlanWithEntitlementsArchivedAtMember1());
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
     * Sets the SubscriptionPlanWithEntitlements_archivedAtMember1 property value. Composed type representation for type SubscriptionPlanWithEntitlements_archivedAtMember1
     * @param SubscriptionPlanWithEntitlements_archivedAtMember1|null $value Value to set for the SubscriptionPlanWithEntitlements_archivedAtMember1 property.
    */
    public function setSubscriptionPlanWithEntitlementsArchivedAtMember1(?SubscriptionPlanWithEntitlements_archivedAtMember1 $value): void {
        $this->subscriptionPlanWithEntitlements_archivedAtMember1 = $value;
    }

}
