<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceShippingTax implements AdditionalDataHolder, Parsable 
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
     * @var InvoiceShippingTaxRate|null $rate The rate property
    */
    private ?InvoiceShippingTaxRate $rate = null;
    
    /**
     * @var string|null $taxability_reason The taxability_reason property
    */
    private ?string $taxability_reason = null;
    
    /**
     * @var int|null $taxable_amount The taxable_amount property
    */
    private ?int $taxable_amount = null;
    
    /**
     * Instantiates a new InvoiceShippingTax and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceShippingTax
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceShippingTax {
        return new InvoiceShippingTax();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getIntegerValue()),
            'rate' => fn(ParseNode $n) => $o->setRate($n->getObjectValue([InvoiceShippingTaxRate::class, 'createFromDiscriminatorValue'])),
            'taxability_reason' => fn(ParseNode $n) => $o->setTaxabilityReason($n->getStringValue()),
            'taxable_amount' => fn(ParseNode $n) => $o->setTaxableAmount($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the rate property value. The rate property
     * @return InvoiceShippingTaxRate|null
    */
    public function getRate(): ?InvoiceShippingTaxRate {
        return $this->rate;
    }

    /**
     * Gets the taxability_reason property value. The taxability_reason property
     * @return string|null
    */
    public function getTaxabilityReason(): ?string {
        return $this->taxability_reason;
    }

    /**
     * Gets the taxable_amount property value. The taxable_amount property
     * @return int|null
    */
    public function getTaxableAmount(): ?int {
        return $this->taxable_amount;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount', $this->getAmount());
        $writer->writeObjectValue('rate', $this->getRate());
        $writer->writeStringValue('taxability_reason', $this->getTaxabilityReason());
        $writer->writeIntegerValue('taxable_amount', $this->getTaxableAmount());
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
     * Sets the rate property value. The rate property
     * @param InvoiceShippingTaxRate|null $value Value to set for the rate property.
    */
    public function setRate(?InvoiceShippingTaxRate $value): void {
        $this->rate = $value;
    }

    /**
     * Sets the taxability_reason property value. The taxability_reason property
     * @param string|null $value Value to set for the taxability_reason property.
    */
    public function setTaxabilityReason(?string $value): void {
        $this->taxability_reason = $value;
    }

    /**
     * Sets the taxable_amount property value. The taxable_amount property
     * @param int|null $value Value to set for the taxable_amount property.
    */
    public function setTaxableAmount(?int $value): void {
        $this->taxable_amount = $value;
    }

}
