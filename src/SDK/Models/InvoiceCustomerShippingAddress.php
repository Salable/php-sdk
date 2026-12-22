<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceCustomerShippingAddress implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $city The city property
    */
    private ?string $city = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var string|null $line1 The line1 property
    */
    private ?string $line1 = null;
    
    /**
     * @var string|null $line2 The line2 property
    */
    private ?string $line2 = null;
    
    /**
     * @var string|null $postal_code The postal_code property
    */
    private ?string $postal_code = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * Instantiates a new InvoiceCustomerShippingAddress and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceCustomerShippingAddress
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceCustomerShippingAddress {
        return new InvoiceCustomerShippingAddress();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the city property value. The city property
     * @return string|null
    */
    public function getCity(): ?string {
        return $this->city;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'city' => fn(ParseNode $n) => $o->setCity($n->getStringValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'line1' => fn(ParseNode $n) => $o->setLine1($n->getStringValue()),
            'line2' => fn(ParseNode $n) => $o->setLine2($n->getStringValue()),
            'postal_code' => fn(ParseNode $n) => $o->setPostalCode($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
        ];
    }

    /**
     * Gets the line1 property value. The line1 property
     * @return string|null
    */
    public function getLine1(): ?string {
        return $this->line1;
    }

    /**
     * Gets the line2 property value. The line2 property
     * @return string|null
    */
    public function getLine2(): ?string {
        return $this->line2;
    }

    /**
     * Gets the postal_code property value. The postal_code property
     * @return string|null
    */
    public function getPostalCode(): ?string {
        return $this->postal_code;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('city', $this->getCity());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeStringValue('line1', $this->getLine1());
        $writer->writeStringValue('line2', $this->getLine2());
        $writer->writeStringValue('postal_code', $this->getPostalCode());
        $writer->writeStringValue('state', $this->getState());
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
     * Sets the city property value. The city property
     * @param string|null $value Value to set for the city property.
    */
    public function setCity(?string $value): void {
        $this->city = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the line1 property value. The line1 property
     * @param string|null $value Value to set for the line1 property.
    */
    public function setLine1(?string $value): void {
        $this->line1 = $value;
    }

    /**
     * Sets the line2 property value. The line2 property
     * @param string|null $value Value to set for the line2 property.
    */
    public function setLine2(?string $value): void {
        $this->line2 = $value;
    }

    /**
     * Sets the postal_code property value. The postal_code property
     * @param string|null $value Value to set for the postal_code property.
    */
    public function setPostalCode(?string $value): void {
        $this->postal_code = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

}
