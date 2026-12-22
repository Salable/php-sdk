<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoicePaymentRecord implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount_paid The amount_paid property
    */
    private ?int $amount_paid = null;
    
    /**
     * @var int|null $amount_requested The amount_requested property
    */
    private ?int $amount_requested = null;
    
    /**
     * @var int|null $created The created property
    */
    private ?int $created = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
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
     * @var bool|null $is_default The is_default property
    */
    private ?bool $is_default = null;
    
    /**
     * @var bool|null $livemode The livemode property
    */
    private ?bool $livemode = null;
    
    /**
     * @var InvoicePaymentDetails|null $payment The payment property
    */
    private ?InvoicePaymentDetails $payment = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var InvoicePaymentTransitions|null $status_transitions The status_transitions property
    */
    private ?InvoicePaymentTransitions $status_transitions = null;
    
    /**
     * Instantiates a new InvoicePaymentRecord and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePaymentRecord
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePaymentRecord {
        return new InvoicePaymentRecord();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount_paid property value. The amount_paid property
     * @return int|null
    */
    public function getAmountPaid(): ?int {
        return $this->amount_paid;
    }

    /**
     * Gets the amount_requested property value. The amount_requested property
     * @return int|null
    */
    public function getAmountRequested(): ?int {
        return $this->amount_requested;
    }

    /**
     * Gets the created property value. The created property
     * @return int|null
    */
    public function getCreated(): ?int {
        return $this->created;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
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
            'amount_paid' => fn(ParseNode $n) => $o->setAmountPaid($n->getIntegerValue()),
            'amount_requested' => fn(ParseNode $n) => $o->setAmountRequested($n->getIntegerValue()),
            'created' => fn(ParseNode $n) => $o->setCreated($n->getIntegerValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'object' => fn(ParseNode $n) => $o->setEscapedObject($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice' => fn(ParseNode $n) => $o->setInvoice($n->getStringValue()),
            'is_default' => fn(ParseNode $n) => $o->setIsDefault($n->getBooleanValue()),
            'livemode' => fn(ParseNode $n) => $o->setLivemode($n->getBooleanValue()),
            'payment' => fn(ParseNode $n) => $o->setPayment($n->getObjectValue([InvoicePaymentDetails::class, 'createFromDiscriminatorValue'])),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'status_transitions' => fn(ParseNode $n) => $o->setStatusTransitions($n->getObjectValue([InvoicePaymentTransitions::class, 'createFromDiscriminatorValue'])),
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
     * Gets the is_default property value. The is_default property
     * @return bool|null
    */
    public function getIsDefault(): ?bool {
        return $this->is_default;
    }

    /**
     * Gets the livemode property value. The livemode property
     * @return bool|null
    */
    public function getLivemode(): ?bool {
        return $this->livemode;
    }

    /**
     * Gets the payment property value. The payment property
     * @return InvoicePaymentDetails|null
    */
    public function getPayment(): ?InvoicePaymentDetails {
        return $this->payment;
    }

    /**
     * Gets the status property value. The status property
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the status_transitions property value. The status_transitions property
     * @return InvoicePaymentTransitions|null
    */
    public function getStatusTransitions(): ?InvoicePaymentTransitions {
        return $this->status_transitions;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount_paid', $this->getAmountPaid());
        $writer->writeIntegerValue('amount_requested', $this->getAmountRequested());
        $writer->writeIntegerValue('created', $this->getCreated());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('object', $this->getEscapedObject());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoice', $this->getInvoice());
        $writer->writeBooleanValue('is_default', $this->getIsDefault());
        $writer->writeBooleanValue('livemode', $this->getLivemode());
        $writer->writeObjectValue('payment', $this->getPayment());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeObjectValue('status_transitions', $this->getStatusTransitions());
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
     * Sets the amount_paid property value. The amount_paid property
     * @param int|null $value Value to set for the amount_paid property.
    */
    public function setAmountPaid(?int $value): void {
        $this->amount_paid = $value;
    }

    /**
     * Sets the amount_requested property value. The amount_requested property
     * @param int|null $value Value to set for the amount_requested property.
    */
    public function setAmountRequested(?int $value): void {
        $this->amount_requested = $value;
    }

    /**
     * Sets the created property value. The created property
     * @param int|null $value Value to set for the created property.
    */
    public function setCreated(?int $value): void {
        $this->created = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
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
     * Sets the is_default property value. The is_default property
     * @param bool|null $value Value to set for the is_default property.
    */
    public function setIsDefault(?bool $value): void {
        $this->is_default = $value;
    }

    /**
     * Sets the livemode property value. The livemode property
     * @param bool|null $value Value to set for the livemode property.
    */
    public function setLivemode(?bool $value): void {
        $this->livemode = $value;
    }

    /**
     * Sets the payment property value. The payment property
     * @param InvoicePaymentDetails|null $value Value to set for the payment property.
    */
    public function setPayment(?InvoicePaymentDetails $value): void {
        $this->payment = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the status_transitions property value. The status_transitions property
     * @param InvoicePaymentTransitions|null $value Value to set for the status_transitions property.
    */
    public function setStatusTransitions(?InvoicePaymentTransitions $value): void {
        $this->status_transitions = $value;
    }

}
