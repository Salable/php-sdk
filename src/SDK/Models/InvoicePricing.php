<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicePricing implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoicePriceDetails|null $price_details The price_details property
    */
    private ?InvoicePriceDetails $price_details = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * @var string|null $unit_amount_decimal The unit_amount_decimal property
    */
    private ?string $unit_amount_decimal = null;
    
    /**
     * Instantiates a new InvoicePricing and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePricing
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePricing {
        return new InvoicePricing();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'price_details' => fn(ParseNode $n) => $o->setPriceDetails($n->getObjectValue([InvoicePriceDetails::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
            'unit_amount_decimal' => fn(ParseNode $n) => $o->setUnitAmountDecimal($n->getStringValue()),
        ];
    }

    /**
     * Gets the price_details property value. The price_details property
     * @return InvoicePriceDetails|null
    */
    public function getPriceDetails(): ?InvoicePriceDetails {
        return $this->price_details;
    }

    /**
     * Gets the type property value. The type property
     * @return string|null
    */
    public function getType(): ?string {
        return $this->type;
    }

    /**
     * Gets the unit_amount_decimal property value. The unit_amount_decimal property
     * @return string|null
    */
    public function getUnitAmountDecimal(): ?string {
        return $this->unit_amount_decimal;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('price_details', $this->getPriceDetails());
        $writer->writeStringValue('type', $this->getType());
        $writer->writeStringValue('unit_amount_decimal', $this->getUnitAmountDecimal());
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
     * Sets the price_details property value. The price_details property
     * @param InvoicePriceDetails|null $value Value to set for the price_details property.
    */
    public function setPriceDetails(?InvoicePriceDetails $value): void {
        $this->price_details = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

    /**
     * Sets the unit_amount_decimal property value. The unit_amount_decimal property
     * @param string|null $value Value to set for the unit_amount_decimal property.
    */
    public function setUnitAmountDecimal(?string $value): void {
        $this->unit_amount_decimal = $value;
    }

}
