<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes int, SubscriptionPlanListSummary_trialPeriodDaysMember1
*/
class SubscriptionPlanListSummary_trialPeriodDays implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * @var SubscriptionPlanListSummary_trialPeriodDaysMember1|null $subscriptionPlanListSummary_trialPeriodDaysMember1 Composed type representation for type SubscriptionPlanListSummary_trialPeriodDaysMember1
    */
    private ?SubscriptionPlanListSummary_trialPeriodDaysMember1 $subscriptionPlanListSummary_trialPeriodDaysMember1 = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubscriptionPlanListSummary_trialPeriodDays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubscriptionPlanListSummary_trialPeriodDays {
        $result = new SubscriptionPlanListSummary_trialPeriodDays();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setSubscriptionPlanListSummaryTrialPeriodDaysMember1(new SubscriptionPlanListSummary_trialPeriodDaysMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSubscriptionPlanListSummaryTrialPeriodDaysMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSubscriptionPlanListSummaryTrialPeriodDaysMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Gets the SubscriptionPlanListSummary_trialPeriodDaysMember1 property value. Composed type representation for type SubscriptionPlanListSummary_trialPeriodDaysMember1
     * @return SubscriptionPlanListSummary_trialPeriodDaysMember1|null
    */
    public function getSubscriptionPlanListSummaryTrialPeriodDaysMember1(): ?SubscriptionPlanListSummary_trialPeriodDaysMember1 {
        return $this->subscriptionPlanListSummary_trialPeriodDaysMember1;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getSubscriptionPlanListSummaryTrialPeriodDaysMember1());
        }
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

    /**
     * Sets the SubscriptionPlanListSummary_trialPeriodDaysMember1 property value. Composed type representation for type SubscriptionPlanListSummary_trialPeriodDaysMember1
     * @param SubscriptionPlanListSummary_trialPeriodDaysMember1|null $value Value to set for the SubscriptionPlanListSummary_trialPeriodDaysMember1 property.
    */
    public function setSubscriptionPlanListSummaryTrialPeriodDaysMember1(?SubscriptionPlanListSummary_trialPeriodDaysMember1 $value): void {
        $this->subscriptionPlanListSummary_trialPeriodDaysMember1 = $value;
    }

}
