<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes string, SubscriptionPlanListSummary_archivedAtMember1
*/
class SubscriptionPlanListSummary_archivedAt implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * @var SubscriptionPlanListSummary_archivedAtMember1|null $subscriptionPlanListSummary_archivedAtMember1 Composed type representation for type SubscriptionPlanListSummary_archivedAtMember1
    */
    private ?SubscriptionPlanListSummary_archivedAtMember1 $subscriptionPlanListSummary_archivedAtMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubscriptionPlanListSummary_archivedAt
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubscriptionPlanListSummary_archivedAt {
        $result = new SubscriptionPlanListSummary_archivedAt();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setSubscriptionPlanListSummaryArchivedAtMember1(new SubscriptionPlanListSummary_archivedAtMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSubscriptionPlanListSummaryArchivedAtMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSubscriptionPlanListSummaryArchivedAtMember1());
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
     * Gets the SubscriptionPlanListSummary_archivedAtMember1 property value. Composed type representation for type SubscriptionPlanListSummary_archivedAtMember1
     * @return SubscriptionPlanListSummary_archivedAtMember1|null
    */
    public function getSubscriptionPlanListSummaryArchivedAtMember1(): ?SubscriptionPlanListSummary_archivedAtMember1 {
        return $this->subscriptionPlanListSummary_archivedAtMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getSubscriptionPlanListSummaryArchivedAtMember1());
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
     * Sets the SubscriptionPlanListSummary_archivedAtMember1 property value. Composed type representation for type SubscriptionPlanListSummary_archivedAtMember1
     * @param SubscriptionPlanListSummary_archivedAtMember1|null $value Value to set for the SubscriptionPlanListSummary_archivedAtMember1 property.
    */
    public function setSubscriptionPlanListSummaryArchivedAtMember1(?SubscriptionPlanListSummary_archivedAtMember1 $value): void {
        $this->subscriptionPlanListSummary_archivedAtMember1 = $value;
    }

}
