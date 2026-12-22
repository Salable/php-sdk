<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicePaymentDetails implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $charge The charge property
    */
    private ?string $charge = null;
    
    /**
     * @var string|null $payment_intent The payment_intent property
    */
    private ?string $payment_intent = null;
    
    /**
     * @var string|null $payment_record The payment_record property
    */
    private ?string $payment_record = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new InvoicePaymentDetails and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePaymentDetails
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePaymentDetails {
        return new InvoicePaymentDetails();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the charge property value. The charge property
     * @return string|null
    */
    public function getCharge(): ?string {
        return $this->charge;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'charge' => fn(ParseNode $n) => $o->setCharge($n->getStringValue()),
            'payment_intent' => fn(ParseNode $n) => $o->setPaymentIntent($n->getStringValue()),
            'payment_record' => fn(ParseNode $n) => $o->setPaymentRecord($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the payment_intent property value. The payment_intent property
     * @return string|null
    */
    public function getPaymentIntent(): ?string {
        return $this->payment_intent;
    }

    /**
     * Gets the payment_record property value. The payment_record property
     * @return string|null
    */
    public function getPaymentRecord(): ?string {
        return $this->payment_record;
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
        $writer->writeStringValue('charge', $this->getCharge());
        $writer->writeStringValue('payment_intent', $this->getPaymentIntent());
        $writer->writeStringValue('payment_record', $this->getPaymentRecord());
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
     * Sets the charge property value. The charge property
     * @param string|null $value Value to set for the charge property.
    */
    public function setCharge(?string $value): void {
        $this->charge = $value;
    }

    /**
     * Sets the payment_intent property value. The payment_intent property
     * @param string|null $value Value to set for the payment_intent property.
    */
    public function setPaymentIntent(?string $value): void {
        $this->payment_intent = $value;
    }

    /**
     * Sets the payment_record property value. The payment_record property
     * @param string|null $value Value to set for the payment_record property.
    */
    public function setPaymentRecord(?string $value): void {
        $this->payment_record = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
