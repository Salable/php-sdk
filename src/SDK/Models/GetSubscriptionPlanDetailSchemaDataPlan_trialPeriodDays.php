<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1, int
*/
class GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDays implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1|null $getSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1
    */
    private ?GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 $getSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 = null;
    
    /**
     * @var int|null $integer Composed type representation for type int
    */
    private ?int $integer = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDays
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDays {
        $result = new GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDays();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1(new GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1());
        }
        return [];
    }

    /**
     * Gets the GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 property value. Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1
     * @return GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1|null
    */
    public function getGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1(): ?GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 {
        return $this->getSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1;
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        return $this->integer;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1());
        }
    }

    /**
     * Sets the GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 property value. Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1
     * @param GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1|null $value Value to set for the GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 property.
    */
    public function setGetSubscriptionPlanDetailSchemaDataPlanTrialPeriodDaysMember1(?GetSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 $value): void {
        $this->getSubscriptionPlanDetailSchemaDataPlan_trialPeriodDaysMember1 = $value;
    }

    /**
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->integer = $value;
    }

}
