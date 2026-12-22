<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class InvoiceLine implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount The amount property
    */
    private ?int $amount = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var array<InvoiceDiscountAmount>|null $discount_amounts The discount_amounts property
    */
    private ?array $discount_amounts = null;
    
    /**
     * @var bool|null $discountable The discountable property
    */
    private ?bool $discountable = null;
    
    /**
     * @var array<string>|null $discounts The discounts property
    */
    private ?array $discounts = null;
    
    /**
     * @var string|null $escapedObject The object property
    */
    private ?string $escapedObject = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoice The invoice property
    */
    private ?string $invoice = null;
    
    /**
     * @var bool|null $livemode The livemode property
    */
    private ?bool $livemode = null;
    
    /**
     * @var InvoiceLineParent|null $parent The parent property
    */
    private ?InvoiceLineParent $parent = null;
    
    /**
     * @var InvoicePeriod|null $period The period property
    */
    private ?InvoicePeriod $period = null;
    
    /**
     * @var array<InvoicePretaxCreditAmount>|null $pretax_credit_amounts The pretax_credit_amounts property
    */
    private ?array $pretax_credit_amounts = null;
    
    /**
     * @var InvoicePricing|null $pricing The pricing property
    */
    private ?InvoicePricing $pricing = null;
    
    /**
     * @var int|null $quantity The quantity property
    */
    private ?int $quantity = null;
    
    /**
     * @var string|null $subscription The subscription property
    */
    private ?string $subscription = null;
    
    /**
     * @var array<InvoiceTax>|null $taxes The taxes property
    */
    private ?array $taxes = null;
    
    /**
     * Instantiates a new InvoiceLine and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceLine
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceLine {
        return new InvoiceLine();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return int|null
    */
    public function getAmount(): ?int {
        return $this->amount;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the discountable property value. The discountable property
     * @return bool|null
    */
    public function getDiscountable(): ?bool {
        return $this->discountable;
    }

    /**
     * Gets the discount_amounts property value. The discount_amounts property
     * @return array<InvoiceDiscountAmount>|null
    */
    public function getDiscountAmounts(): ?array {
        return $this->discount_amounts;
    }

    /**
     * Gets the discounts property value. The discounts property
     * @return array<string>|null
    */
    public function getDiscounts(): ?array {
        return $this->discounts;
    }

    /**
     * Gets the object property value. The object property
     * @return string|null
    */
    public function getEscapedObject(): ?string {
        return $this->escapedObject;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getIntegerValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'discount_amounts' => fn(ParseNode $n) => $o->setDiscountAmounts($n->getCollectionOfObjectValues([InvoiceDiscountAmount::class, 'createFromDiscriminatorValue'])),
            'discountable' => fn(ParseNode $n) => $o->setDiscountable($n->getBooleanValue()),
            'discounts' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setDiscounts($val);
            },
            'object' => fn(ParseNode $n) => $o->setEscapedObject($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getStringValue()),
            'livemode' => fn(ParseNode $n) => $o->setLivemode($n->getBooleanValue()),
            'parent' => fn(ParseNode $n) => $o->setParent($n->getObjectValue([InvoiceLineParent::class, 'createFromDiscriminatorValue'])),
            'period' => fn(ParseNode $n) => $o->setPeriod($n->getObjectValue([InvoicePeriod::class, 'createFromDiscriminatorValue'])),
            'pretax_credit_amounts' => fn(ParseNode $n) => $o->setPretaxCreditAmounts($n->getCollectionOfObjectValues([InvoicePretaxCreditAmount::class, 'createFromDiscriminatorValue'])),
            'pricing' => fn(ParseNode $n) => $o->setPricing($n->getObjectValue([InvoicePricing::class, 'createFromDiscriminatorValue'])),
            'quantity' => fn(ParseNode $n) => $o->setQuantity($n->getIntegerValue()),
            'subscription' => fn(ParseNode $n) => $o->setSubscription($n->getStringValue()),
            'taxes' => fn(ParseNode $n) => $o->setTaxes($n->getCollectionOfObjectValues([InvoiceTax::class, 'createFromDiscriminatorValue'])),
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
     * Gets the invoice property value. The invoice property
     * @return string|null
    */
    public function getInvoice(): ?string {
        return $this->invoice;
    }

    /**
     * Gets the livemode property value. The livemode property
     * @return bool|null
    */
    public function getLivemode(): ?bool {
        return $this->livemode;
    }

    /**
     * Gets the parent property value. The parent property
     * @return InvoiceLineParent|null
    */
    public function getParent(): ?InvoiceLineParent {
        return $this->parent;
    }

    /**
     * Gets the period property value. The period property
     * @return InvoicePeriod|null
    */
    public function getPeriod(): ?InvoicePeriod {
        return $this->period;
    }

    /**
     * Gets the pretax_credit_amounts property value. The pretax_credit_amounts property
     * @return array<InvoicePretaxCreditAmount>|null
    */
    public function getPretaxCreditAmounts(): ?array {
        return $this->pretax_credit_amounts;
    }

    /**
     * Gets the pricing property value. The pricing property
     * @return InvoicePricing|null
    */
    public function getPricing(): ?InvoicePricing {
        return $this->pricing;
    }

    /**
     * Gets the quantity property value. The quantity property
     * @return int|null
    */
    public function getQuantity(): ?int {
        return $this->quantity;
    }

    /**
     * Gets the subscription property value. The subscription property
     * @return string|null
    */
    public function getSubscription(): ?string {
        return $this->subscription;
    }

    /**
     * Gets the taxes property value. The taxes property
     * @return array<InvoiceTax>|null
    */
    public function getTaxes(): ?array {
        return $this->taxes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount', $this->getAmount());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeBooleanValue('discountable', $this->getDiscountable());
        $writer->writeCollectionOfPrimitiveValues('discounts', $this->getDiscounts());
        $writer->writeCollectionOfObjectValues('discount_amounts', $this->getDiscountAmounts());
        $writer->writeStringValue('object', $this->getEscapedObject());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoice', $this->getInvoice());
        $writer->writeBooleanValue('livemode', $this->getLivemode());
        $writer->writeObjectValue('parent', $this->getParent());
        $writer->writeObjectValue('period', $this->getPeriod());
        $writer->writeCollectionOfObjectValues('pretax_credit_amounts', $this->getPretaxCreditAmounts());
        $writer->writeObjectValue('pricing', $this->getPricing());
        $writer->writeIntegerValue('quantity', $this->getQuantity());
        $writer->writeStringValue('subscription', $this->getSubscription());
        $writer->writeCollectionOfObjectValues('taxes', $this->getTaxes());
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
     * Sets the amount property value. The amount property
     * @param int|null $value Value to set for the amount property.
    */
    public function setAmount(?int $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the discountable property value. The discountable property
     * @param bool|null $value Value to set for the discountable property.
    */
    public function setDiscountable(?bool $value): void {
        $this->discountable = $value;
    }

    /**
     * Sets the discount_amounts property value. The discount_amounts property
     * @param array<InvoiceDiscountAmount>|null $value Value to set for the discount_amounts property.
    */
    public function setDiscountAmounts(?array $value): void {
        $this->discount_amounts = $value;
    }

    /**
     * Sets the discounts property value. The discounts property
     * @param array<string>|null $value Value to set for the discounts property.
    */
    public function setDiscounts(?array $value): void {
        $this->discounts = $value;
    }

    /**
     * Sets the object property value. The object property
     * @param string|null $value Value to set for the object property.
    */
    public function setEscapedObject(?string $value): void {
        $this->escapedObject = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice property value. The invoice property
     * @param string|null $value Value to set for the invoice property.
    */
    public function setInvoice(?string $value): void {
        $this->invoice = $value;
    }

    /**
     * Sets the livemode property value. The livemode property
     * @param bool|null $value Value to set for the livemode property.
    */
    public function setLivemode(?bool $value): void {
        $this->livemode = $value;
    }

    /**
     * Sets the parent property value. The parent property
     * @param InvoiceLineParent|null $value Value to set for the parent property.
    */
    public function setParent(?InvoiceLineParent $value): void {
        $this->parent = $value;
    }

    /**
     * Sets the period property value. The period property
     * @param InvoicePeriod|null $value Value to set for the period property.
    */
    public function setPeriod(?InvoicePeriod $value): void {
        $this->period = $value;
    }

    /**
     * Sets the pretax_credit_amounts property value. The pretax_credit_amounts property
     * @param array<InvoicePretaxCreditAmount>|null $value Value to set for the pretax_credit_amounts property.
    */
    public function setPretaxCreditAmounts(?array $value): void {
        $this->pretax_credit_amounts = $value;
    }

    /**
     * Sets the pricing property value. The pricing property
     * @param InvoicePricing|null $value Value to set for the pricing property.
    */
    public function setPricing(?InvoicePricing $value): void {
        $this->pricing = $value;
    }

    /**
     * Sets the quantity property value. The quantity property
     * @param int|null $value Value to set for the quantity property.
    */
    public function setQuantity(?int $value): void {
        $this->quantity = $value;
    }

    /**
     * Sets the subscription property value. The subscription property
     * @param string|null $value Value to set for the subscription property.
    */
    public function setSubscription(?string $value): void {
        $this->subscription = $value;
    }

    /**
     * Sets the taxes property value. The taxes property
     * @param array<InvoiceTax>|null $value Value to set for the taxes property.
    */
    public function setTaxes(?array $value): void {
        $this->taxes = $value;
    }

}
