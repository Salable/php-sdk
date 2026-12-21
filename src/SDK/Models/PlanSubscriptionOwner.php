<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PlanSubscriptionOwner implements Parsable 
{
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var PlanSubscriptionOwner_emailAddress|null $emailAddress The emailAddress property
    */
    private ?PlanSubscriptionOwner_emailAddress $emailAddress = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var PlanSubscriptionOwner_name|null $name The name property
    */
    private ?PlanSubscriptionOwner_name $name = null;
    
    /**
     * @var string|null $organisation The organisation property
    */
    private ?string $organisation = null;
    
    /**
     * @var PlanSubscriptionOwner_stripeCustomerId|null $stripeCustomerId The stripeCustomerId property
    */
    private ?PlanSubscriptionOwner_stripeCustomerId $stripeCustomerId = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var string|null $value The value property
    */
    private ?string $value = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PlanSubscriptionOwner
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PlanSubscriptionOwner {
        return new PlanSubscriptionOwner();
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the emailAddress property value. The emailAddress property
     * @return PlanSubscriptionOwner_emailAddress|null
    */
    public function getEmailAddress(): ?PlanSubscriptionOwner_emailAddress {
        return $this->emailAddress;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'emailAddress' => fn(ParseNode $n) => $o->setEmailAddress($n->getObjectValue([PlanSubscriptionOwner_emailAddress::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getObjectValue([PlanSubscriptionOwner_name::class, 'createFromDiscriminatorValue'])),
            'organisation' => fn(ParseNode $n) => $o->setOrganisation($n->getStringValue()),
            'stripeCustomerId' => fn(ParseNode $n) => $o->setStripeCustomerId($n->getObjectValue([PlanSubscriptionOwner_stripeCustomerId::class, 'createFromDiscriminatorValue'])),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'value' => fn(ParseNode $n) => $o->setValue($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the name property value. The name property
     * @return PlanSubscriptionOwner_name|null
    */
    public function getName(): ?PlanSubscriptionOwner_name {
        return $this->name;
    }

    /**
     * Gets the organisation property value. The organisation property
     * @return string|null
    */
    public function getOrganisation(): ?string {
        return $this->organisation;
    }

    /**
     * Gets the stripeCustomerId property value. The stripeCustomerId property
     * @return PlanSubscriptionOwner_stripeCustomerId|null
    */
    public function getStripeCustomerId(): ?PlanSubscriptionOwner_stripeCustomerId {
        return $this->stripeCustomerId;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the value property value. The value property
     * @return string|null
    */
    public function getValue(): ?string {
        return $this->value;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('emailAddress', $this->getEmailAddress());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('name', $this->getName());
        $writer->writeStringValue('organisation', $this->getOrganisation());
        $writer->writeObjectValue('stripeCustomerId', $this->getStripeCustomerId());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('value', $this->getValue());
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the emailAddress property value. The emailAddress property
     * @param PlanSubscriptionOwner_emailAddress|null $value Value to set for the emailAddress property.
    */
    public function setEmailAddress(?PlanSubscriptionOwner_emailAddress $value): void {
        $this->emailAddress = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param PlanSubscriptionOwner_name|null $value Value to set for the name property.
    */
    public function setName(?PlanSubscriptionOwner_name $value): void {
        $this->name = $value;
    }

    /**
     * Sets the organisation property value. The organisation property
     * @param string|null $value Value to set for the organisation property.
    */
    public function setOrganisation(?string $value): void {
        $this->organisation = $value;
    }

    /**
     * Sets the stripeCustomerId property value. The stripeCustomerId property
     * @param PlanSubscriptionOwner_stripeCustomerId|null $value Value to set for the stripeCustomerId property.
    */
    public function setStripeCustomerId(?PlanSubscriptionOwner_stripeCustomerId $value): void {
        $this->stripeCustomerId = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the value property value. The value property
     * @param string|null $value Value to set for the value property.
    */
    public function setValue(?string $value): void {
        $this->value = $value;
    }

}
