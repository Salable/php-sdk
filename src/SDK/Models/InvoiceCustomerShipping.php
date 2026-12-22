<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceCustomerShipping implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceCustomerShippingAddress|null $address The address property
    */
    private ?InvoiceCustomerShippingAddress $address = null;
    
    /**
     * @var string|null $carrier The carrier property
    */
    private ?string $carrier = null;
    
    /**
     * @var string|null $name The name property
    */
    private ?string $name = null;
    
    /**
     * @var string|null $phone The phone property
    */
    private ?string $phone = null;
    
    /**
     * @var string|null $tracking_number The tracking_number property
    */
    private ?string $tracking_number = null;
    
    /**
     * Instantiates a new InvoiceCustomerShipping and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceCustomerShipping
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceCustomerShipping {
        return new InvoiceCustomerShipping();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the address property value. The address property
     * @return InvoiceCustomerShippingAddress|null
    */
    public function getAddress(): ?InvoiceCustomerShippingAddress {
        return $this->address;
    }

    /**
     * Gets the carrier property value. The carrier property
     * @return string|null
    */
    public function getCarrier(): ?string {
        return $this->carrier;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'address' => fn(ParseNode $n) => $o->setAddress($n->getObjectValue([InvoiceCustomerShippingAddress::class, 'createFromDiscriminatorValue'])),
            'carrier' => fn(ParseNode $n) => $o->setCarrier($n->getStringValue()),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'tracking_number' => fn(ParseNode $n) => $o->setTrackingNumber($n->getStringValue()),
        ];
    }

    /**
     * Gets the name property value. The name property
     * @return string|null
    */
    public function getName(): ?string {
        return $this->name;
    }

    /**
     * Gets the phone property value. The phone property
     * @return string|null
    */
    public function getPhone(): ?string {
        return $this->phone;
    }

    /**
     * Gets the tracking_number property value. The tracking_number property
     * @return string|null
    */
    public function getTrackingNumber(): ?string {
        return $this->tracking_number;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('address', $this->getAddress());
        $writer->writeStringValue('carrier', $this->getCarrier());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeStringValue('tracking_number', $this->getTrackingNumber());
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
     * Sets the address property value. The address property
     * @param InvoiceCustomerShippingAddress|null $value Value to set for the address property.
    */
    public function setAddress(?InvoiceCustomerShippingAddress $value): void {
        $this->address = $value;
    }

    /**
     * Sets the carrier property value. The carrier property
     * @param string|null $value Value to set for the carrier property.
    */
    public function setCarrier(?string $value): void {
        $this->carrier = $value;
    }

    /**
     * Sets the name property value. The name property
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->name = $value;
    }

    /**
     * Sets the phone property value. The phone property
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->phone = $value;
    }

    /**
     * Sets the tracking_number property value. The tracking_number property
     * @param string|null $value Value to set for the tracking_number property.
    */
    public function setTrackingNumber(?string $value): void {
        $this->tracking_number = $value;
    }

}
