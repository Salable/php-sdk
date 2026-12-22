<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceLineParent implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceLineInvoiceItemDetails|null $invoice_item_details The invoice_item_details property
    */
    private ?InvoiceLineInvoiceItemDetails $invoice_item_details = null;
    
    /**
     * @var InvoiceSubscriptionItemDetails|null $subscription_item_details The subscription_item_details property
    */
    private ?InvoiceSubscriptionItemDetails $subscription_item_details = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new InvoiceLineParent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceLineParent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceLineParent {
        return new InvoiceLineParent();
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
            'invoice_item_details' => fn(ParseNode $n) => $o->setInvoiceItemDetails($n->getObjectValue([InvoiceLineInvoiceItemDetails::class, 'createFromDiscriminatorValue'])),
            'subscription_item_details' => fn(ParseNode $n) => $o->setSubscriptionItemDetails($n->getObjectValue([InvoiceSubscriptionItemDetails::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the invoice_item_details property value. The invoice_item_details property
     * @return InvoiceLineInvoiceItemDetails|null
    */
    public function getInvoiceItemDetails(): ?InvoiceLineInvoiceItemDetails {
        return $this->invoice_item_details;
    }

    /**
     * Gets the subscription_item_details property value. The subscription_item_details property
     * @return InvoiceSubscriptionItemDetails|null
    */
    public function getSubscriptionItemDetails(): ?InvoiceSubscriptionItemDetails {
        return $this->subscription_item_details;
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
        $writer->writeObjectValue('invoice_item_details', $this->getInvoiceItemDetails());
        $writer->writeObjectValue('subscription_item_details', $this->getSubscriptionItemDetails());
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
     * Sets the invoice_item_details property value. The invoice_item_details property
     * @param InvoiceLineInvoiceItemDetails|null $value Value to set for the invoice_item_details property.
    */
    public function setInvoiceItemDetails(?InvoiceLineInvoiceItemDetails $value): void {
        $this->invoice_item_details = $value;
    }

    /**
     * Sets the subscription_item_details property value. The subscription_item_details property
     * @param InvoiceSubscriptionItemDetails|null $value Value to set for the subscription_item_details property.
    */
    public function setSubscriptionItemDetails(?InvoiceSubscriptionItemDetails $value): void {
        $this->subscription_item_details = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
