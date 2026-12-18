<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1, string
*/
class GetSubscriptionPlanDetailSchemaDataPlan_tierTagId implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1|null $getSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1
    */
    private ?GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 $getSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GetSubscriptionPlanDetailSchemaDataPlan_tierTagId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GetSubscriptionPlanDetailSchemaDataPlan_tierTagId {
        $result = new GetSubscriptionPlanDetailSchemaDataPlan_tierTagId();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1(new GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1());
        }
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1());
        }
        return [];
    }

    /**
     * Gets the GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 property value. Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1
     * @return GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1|null
    */
    public function getGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1(): ?GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 {
        return $this->getSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1;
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
            $writer->writeObjectValue(null, $this->getGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1());
        }
    }

    /**
     * Sets the GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 property value. Composed type representation for type GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1
     * @param GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1|null $value Value to set for the GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 property.
    */
    public function setGetSubscriptionPlanDetailSchemaDataPlanTierTagIdMember1(?GetSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 $value): void {
        $this->getSubscriptionPlanDetailSchemaDataPlan_tierTagIdMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
