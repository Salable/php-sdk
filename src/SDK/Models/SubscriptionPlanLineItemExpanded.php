<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SubscriptionPlanLineItemExpanded implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $createdAt The createdAt property
    */
    private ?string $createdAt = null;
    
    /**
     * @var string|null $expiryDate The expiryDate property
    */
    private ?string $expiryDate = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var SubscriptionLineItem|null $lineItem The lineItem property
    */
    private ?SubscriptionLineItem $lineItem = null;
    
    /**
     * @var string|null $lineItemStripeProductId The lineItemStripeProductId property
    */
    private ?string $lineItemStripeProductId = null;
    
    /**
     * @var string|null $organisation The organisation property
    */
    private ?string $organisation = null;
    
    /**
     * @var int|null $quantity The quantity property
    */
    private ?int $quantity = null;
    
    /**
     * @var string|null $stripePriceId The stripePriceId property
    */
    private ?string $stripePriceId = null;
    
    /**
     * @var string|null $stripeSubscriptionItemId The stripeSubscriptionItemId property
    */
    private ?string $stripeSubscriptionItemId = null;
    
    /**
     * @var LineItemSubscriptionPlan|null $subscriptionPlan The subscriptionPlan property
    */
    private ?LineItemSubscriptionPlan $subscriptionPlan = null;
    
    /**
     * @var string|null $subscriptionPlanId The subscriptionPlanId property
    */
    private ?string $subscriptionPlanId = null;
    
    /**
     * @var string|null $type One of: metered, unit.
    */
    private ?string $type = null;
    
    /**
     * @var string|null $updatedAt The updatedAt property
    */
    private ?string $updatedAt = null;
    
    /**
     * @var string|null $usageId The usageId property
    */
    private ?string $usageId = null;
    
    /**
     * Instantiates a new SubscriptionPlanLineItemExpanded and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubscriptionPlanLineItemExpanded
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubscriptionPlanLineItemExpanded {
        return new SubscriptionPlanLineItemExpanded();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the createdAt property value. The createdAt property
     * @return string|null
    */
    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }

    /**
     * Gets the expiryDate property value. The expiryDate property
     * @return string|null
    */
    public function getExpiryDate(): ?string {
        return $this->expiryDate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getStringValue()),
            'expiryDate' => fn(ParseNode $n) => $o->setExpiryDate($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'lineItem' => fn(ParseNode $n) => $o->setLineItem($n->getObjectValue([SubscriptionLineItem::class, 'createFromDiscriminatorValue'])),
            'lineItemStripeProductId' => fn(ParseNode $n) => $o->setLineItemStripeProductId($n->getStringValue()),
            'organisation' => fn(ParseNode $n) => $o->setOrganisation($n->getStringValue()),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getIntegerValue()),
            'stripePriceId' => fn(ParseNode $n) => $o->setStripePriceId($n->getStringValue()),
            'stripeSubscriptionItemId' => fn(ParseNode $n) => $o->setStripeSubscriptionItemId($n->getStringValue()),
            'subscriptionPlan' => fn(ParseNode $n) => $o->setSubscriptionPlan($n->getObjectValue([LineItemSubscriptionPlan::class, 'createFromDiscriminatorValue'])),
            'subscriptionPlanId' => fn(ParseNode $n) => $o->setSubscriptionPlanId($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getStringValue()),
            'usageId' => fn(ParseNode $n) => $o->setUsageId($n->getStringValue()),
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
     * Gets the lineItem property value. The lineItem property
     * @return SubscriptionLineItem|null
    */
    public function getLineItem(): ?SubscriptionLineItem {
        return $this->lineItem;
    }

    /**
     * Gets the lineItemStripeProductId property value. The lineItemStripeProductId property
     * @return string|null
    */
    public function getLineItemStripeProductId(): ?string {
        return $this->lineItemStripeProductId;
    }

    /**
     * Gets the organisation property value. The organisation property
     * @return string|null
    */
    public function getOrganisation(): ?string {
        return $this->organisation;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return int|null
    */
    public function getQuantity(): ?int {
        return $this->quantity;
    }

    /**
     * Gets the stripePriceId property value. The stripePriceId property
     * @return string|null
    */
    public function getStripePriceId(): ?string {
        return $this->stripePriceId;
    }

    /**
     * Gets the stripeSubscriptionItemId property value. The stripeSubscriptionItemId property
     * @return string|null
    */
    public function getStripeSubscriptionItemId(): ?string {
        return $this->stripeSubscriptionItemId;
    }

    /**
     * Gets the subscriptionPlan property value. The subscriptionPlan property
     * @return LineItemSubscriptionPlan|null
    */
    public function getSubscriptionPlan(): ?LineItemSubscriptionPlan {
        return $this->subscriptionPlan;
    }

    /**
     * Gets the subscriptionPlanId property value. The subscriptionPlanId property
     * @return string|null
    */
    public function getSubscriptionPlanId(): ?string {
        return $this->subscriptionPlanId;
    }

    /**
     * Gets the type property value. One of: metered, unit.
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the updatedAt property value. The updatedAt property
     * @return string|null
    */
    public function getUpdatedAt(): ?string {
        return $this->updatedAt;
    }

    /**
     * Gets the usageId property value. The usageId property
     * @return string|null
    */
    public function getUsageId(): ?string {
        return $this->usageId;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('expiryDate', $this->getExpiryDate());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('lineItem', $this->getLineItem());
        $writer->writeStringValue('lineItemStripeProductId', $this->getLineItemStripeProductId());
        $writer->writeStringValue('organisation', $this->getOrganisation());
        $writer->writeIntegerValue('quantity', $this->getQuantity());
        $writer->writeStringValue('stripePriceId', $this->getStripePriceId());
        $writer->writeStringValue('stripeSubscriptionItemId', $this->getStripeSubscriptionItemId());
        $writer->writeObjectValue('subscriptionPlan', $this->getSubscriptionPlan());
        $writer->writeStringValue('subscriptionPlanId', $this->getSubscriptionPlanId());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeStringValue('updatedAt', $this->getUpdatedAt());
        $writer->writeStringValue('usageId', $this->getUsageId());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the createdAt property value. The createdAt property
     * @param string|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?string $value): void {
        $this->createdAt = $value;
    }

    /**
     * Sets the expiryDate property value. The expiryDate property
     * @param string|null $value Value to set for the expiryDate property.
    */
    public function setExpiryDate(?string $value): void {
        $this->expiryDate = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the lineItem property value. The lineItem property
     * @param SubscriptionLineItem|null $value Value to set for the lineItem property.
    */
    public function setLineItem(?SubscriptionLineItem $value): void {
        $this->lineItem = $value;
    }

    /**
     * Sets the lineItemStripeProductId property value. The lineItemStripeProductId property
     * @param string|null $value Value to set for the lineItemStripeProductId property.
    */
    public function setLineItemStripeProductId(?string $value): void {
        $this->lineItemStripeProductId = $value;
    }

    /**
     * Sets the organisation property value. The organisation property
     * @param string|null $value Value to set for the organisation property.
    */
    public function setOrganisation(?string $value): void {
        $this->organisation = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param int|null $value Value to set for the quantity property.
    */
    public function setQuantity(?int $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the stripePriceId property value. The stripePriceId property
     * @param string|null $value Value to set for the stripePriceId property.
    */
    public function setStripePriceId(?string $value): void {
        $this->stripePriceId = $value;
    }

    /**
     * Sets the stripeSubscriptionItemId property value. The stripeSubscriptionItemId property
     * @param string|null $value Value to set for the stripeSubscriptionItemId property.
    */
    public function setStripeSubscriptionItemId(?string $value): void {
        $this->stripeSubscriptionItemId = $value;
    }

    /**
     * Sets the subscriptionPlan property value. The subscriptionPlan property
     * @param LineItemSubscriptionPlan|null $value Value to set for the subscriptionPlan property.
    */
    public function setSubscriptionPlan(?LineItemSubscriptionPlan $value): void {
        $this->subscriptionPlan = $value;
    }

    /**
     * Sets the subscriptionPlanId property value. The subscriptionPlanId property
     * @param string|null $value Value to set for the subscriptionPlanId property.
    */
    public function setSubscriptionPlanId(?string $value): void {
        $this->subscriptionPlanId = $value;
    }

    /**
     * Sets the type property value. One of: metered, unit.
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the updatedAt property value. The updatedAt property
     * @param string|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?string $value): void {
        $this->updatedAt = $value;
    }

    /**
     * Sets the usageId property value. The usageId property
     * @param string|null $value Value to set for the usageId property.
    */
    public function setUsageId(?string $value): void {
        $this->usageId = $value;
    }

}
