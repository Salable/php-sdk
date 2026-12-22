<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceShippingCost implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount_subtotal The amount_subtotal property
    */
    private ?int $amount_subtotal = null;
    
    /**
     * @var int|null $amount_tax The amount_tax property
    */
    private ?int $amount_tax = null;
    
    /**
     * @var int|null $amount_total The amount_total property
    */
    private ?int $amount_total = null;
    
    /**
     * @var string|null $shipping_rate The shipping_rate property
    */
    private ?string $shipping_rate = null;
    
    /**
     * @var array<InvoiceShippingTax>|null $taxes The taxes property
    */
    private ?array $taxes = null;
    
    /**
     * Instantiates a new InvoiceShippingCost and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceShippingCost
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceShippingCost {
        return new InvoiceShippingCost();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount_subtotal property value. The amount_subtotal property
     * @return int|null
    */
    public function getAmountSubtotal(): ?int {
        return $this->amount_subtotal;
    }

    /**
     * Gets the amount_tax property value. The amount_tax property
     * @return int|null
    */
    public function getAmountTax(): ?int {
        return $this->amount_tax;
    }

    /**
     * Gets the amount_total property value. The amount_total property
     * @return int|null
    */
    public function getAmountTotal(): ?int {
        return $this->amount_total;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount_subtotal' => fn(ParseNode $n) => $o->setAmountSubtotal($n->getIntegerValue()),
            'amount_tax' => fn(ParseNode $n) => $o->setAmountTax($n->getIntegerValue()),
            'amount_total' => fn(ParseNode $n) => $o->setAmountTotal($n->getIntegerValue()),
            'shipping_rate' => fn(ParseNode $n) => $o->setShippingRate($n->getStringValue()),
            'taxes' => fn(ParseNode $n) => $o->setTaxes($n->getCollectionOfObjectValues([InvoiceShippingTax::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the shipping_rate property value. The shipping_rate property
     * @return string|null
    */
    public function getShippingRate(): ?string {
        return $this->shipping_rate;
    }

    /**
     * Gets the taxes property value. The taxes property
     * @return array<InvoiceShippingTax>|null
    */
    public function getTaxes(): ?array {
        return $this->taxes;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount_subtotal', $this->getAmountSubtotal());
        $writer->writeIntegerValue('amount_tax', $this->getAmountTax());
        $writer->writeIntegerValue('amount_total', $this->getAmountTotal());
        $writer->writeStringValue('shipping_rate', $this->getShippingRate());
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
     * Sets the amount_subtotal property value. The amount_subtotal property
     * @param int|null $value Value to set for the amount_subtotal property.
    */
    public function setAmountSubtotal(?int $value): void {
        $this->amount_subtotal = $value;
    }

    /**
     * Sets the amount_tax property value. The amount_tax property
     * @param int|null $value Value to set for the amount_tax property.
    */
    public function setAmountTax(?int $value): void {
        $this->amount_tax = $value;
    }

    /**
     * Sets the amount_total property value. The amount_total property
     * @param int|null $value Value to set for the amount_total property.
    */
    public function setAmountTotal(?int $value): void {
        $this->amount_total = $value;
    }

    /**
     * Sets the shipping_rate property value. The shipping_rate property
     * @param string|null $value Value to set for the shipping_rate property.
    */
    public function setShippingRate(?string $value): void {
        $this->shipping_rate = $value;
    }

    /**
     * Sets the taxes property value. The taxes property
     * @param array<InvoiceShippingTax>|null $value Value to set for the taxes property.
    */
    public function setTaxes(?array $value): void {
        $this->taxes = $value;
    }

}
