<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceTotalTax implements AdditionalDataHolder, Parsable 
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
     * @var string|null $tax_behavior The tax_behavior property
    */
    private ?string $tax_behavior = null;
    
    /**
     * @var InvoiceTotalTaxRateDetails|null $tax_rate_details The tax_rate_details property
    */
    private ?InvoiceTotalTaxRateDetails $tax_rate_details = null;
    
    /**
     * @var string|null $taxability_reason The taxability_reason property
    */
    private ?string $taxability_reason = null;
    
    /**
     * @var int|null $taxable_amount The taxable_amount property
    */
    private ?int $taxable_amount = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new InvoiceTotalTax and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceTotalTax
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceTotalTax {
        return new InvoiceTotalTax();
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
            'tax_behavior' => fn(ParseNode $n) => $o->setTaxBehavior($n->getStringValue()),
            'tax_rate_details' => fn(ParseNode $n) => $o->setTaxRateDetails($n->getObjectValue([InvoiceTotalTaxRateDetails::class, 'createFromDiscriminatorValue'])),
            'taxability_reason' => fn(ParseNode $n) => $o->setTaxabilityReason($n->getStringValue()),
            'taxable_amount' => fn(ParseNode $n) => $o->setTaxableAmount($n->getIntegerValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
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
     * Gets the tax_behavior property value. The tax_behavior property
     * @return string|null
    */
    public function getTaxBehavior(): ?string {
        return $this->tax_behavior;
    }

    /**
     * Gets the tax_rate_details property value. The tax_rate_details property
     * @return InvoiceTotalTaxRateDetails|null
    */
    public function getTaxRateDetails(): ?InvoiceTotalTaxRateDetails {
        return $this->tax_rate_details;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount', $this->getAmount());
        $writer->writeStringValue('taxability_reason', $this->getTaxabilityReason());
        $writer->writeIntegerValue('taxable_amount', $this->getTaxableAmount());
        $writer->writeStringValue('tax_behavior', $this->getTaxBehavior());
        $writer->writeObjectValue('tax_rate_details', $this->getTaxRateDetails());
        $writer->writeStringValue('type', $this->getType());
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

    /**
     * Sets the tax_behavior property value. The tax_behavior property
     * @param string|null $value Value to set for the tax_behavior property.
    */
    public function setTaxBehavior(?string $value): void {
        $this->tax_behavior = $value;
    }

    /**
     * Sets the tax_rate_details property value. The tax_rate_details property
     * @param InvoiceTotalTaxRateDetails|null $value Value to set for the tax_rate_details property.
    */
    public function setTaxRateDetails(?InvoiceTotalTaxRateDetails $value): void {
        $this->tax_rate_details = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
