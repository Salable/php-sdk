<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OwnerListItem implements Parsable 
{
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $emailAddress The emailAddress property
    */
    private ?string $emailAddress = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $organisation The organisation property
    */
    private ?string $organisation = null;
    
    /**
     * @var OwnerListReceiptChildList|null $receipts The receipts property
    */
    private ?OwnerListReceiptChildList $receipts = null;
    
    /**
     * @var string|null $stripeCustomerId The stripeCustomerId property
    */
    private ?string $stripeCustomerId = null;
    
    /**
     * @var OwnerListSubscriptionChildList|null $subscriptions The subscriptions property
    */
    private ?OwnerListSubscriptionChildList $subscriptions = null;
    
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
     * @return OwnerListItem
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OwnerListItem {
        return new OwnerListItem();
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
     * @return string|null
    */
    public function getEmailAddress(): ?string {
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
            'emailAddress' => fn(ParseNode $n) => $o->setEmailAddress($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'organisation' => fn(ParseNode $n) => $o->setOrganisation($n->getStringValue()),
            'receipts' => fn(ParseNode $n) => $o->setReceipts($n->getObjectValue([OwnerListReceiptChildList::class, 'createFromDiscriminatorValue'])),
            'stripeCustomerId' => fn(ParseNode $n) => $o->setStripeCustomerId($n->getStringValue()),
            'subscriptions' => fn(ParseNode $n) => $o->setSubscriptions($n->getObjectValue([OwnerListSubscriptionChildList::class, 'createFromDiscriminatorValue'])),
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
     * @return string|null
    */
    public function getName(): ?string {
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
     * Gets the receipts property value. The receipts property
     * @return OwnerListReceiptChildList|null
    */
    public function getReceipts(): ?OwnerListReceiptChildList {
        return $this->receipts;
    }

    /**
     * Gets the stripeCustomerId property value. The stripeCustomerId property
     * @return string|null
    */
    public function getStripeCustomerId(): ?string {
        return $this->stripeCustomerId;
    }

    /**
     * Gets the subscriptions property value. The subscriptions property
     * @return OwnerListSubscriptionChildList|null
    */
    public function getSubscriptions(): ?OwnerListSubscriptionChildList {
        return $this->subscriptions;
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
        $writer->writeStringValue('emailAddress', $this->getEmailAddress());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('organisation', $this->getOrganisation());
        $writer->writeObjectValue('receipts', $this->getReceipts());
        $writer->writeStringValue('stripeCustomerId', $this->getStripeCustomerId());
        $writer->writeObjectValue('subscriptions', $this->getSubscriptions());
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
     * @param string|null $value Value to set for the emailAddress property.
    */
    public function setEmailAddress(?string $value): void {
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
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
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
     * Sets the receipts property value. The receipts property
     * @param OwnerListReceiptChildList|null $value Value to set for the receipts property.
    */
    public function setReceipts(?OwnerListReceiptChildList $value): void {
        $this->receipts = $value;
    }

    /**
     * Sets the stripeCustomerId property value. The stripeCustomerId property
     * @param string|null $value Value to set for the stripeCustomerId property.
    */
    public function setStripeCustomerId(?string $value): void {
        $this->stripeCustomerId = $value;
    }

    /**
     * Sets the subscriptions property value. The subscriptions property
     * @param OwnerListSubscriptionChildList|null $value Value to set for the subscriptions property.
    */
    public function setSubscriptions(?OwnerListSubscriptionChildList $value): void {
        $this->subscriptions = $value;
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
