<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceParent implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceQuoteDetails|null $quote_details The quote_details property
    */
    private ?InvoiceQuoteDetails $quote_details = null;
    
    /**
     * @var InvoiceParentSubscriptionDetails|null $subscription_details The subscription_details property
    */
    private ?InvoiceParentSubscriptionDetails $subscription_details = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new InvoiceParent and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceParent
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceParent {
        return new InvoiceParent();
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
            'quote_details' => fn(ParseNode $n) => $o->setQuoteDetails($n->getObjectValue([InvoiceQuoteDetails::class, 'createFromDiscriminatorValue'])),
            'subscription_details' => fn(ParseNode $n) => $o->setSubscriptionDetails($n->getObjectValue([InvoiceParentSubscriptionDetails::class, 'createFromDiscriminatorValue'])),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
    }

    /**
     * Gets the quote_details property value. The quote_details property
     * @return InvoiceQuoteDetails|null
    */
    public function getQuoteDetails(): ?InvoiceQuoteDetails {
        return $this->quote_details;
    }

    /**
     * Gets the subscription_details property value. The subscription_details property
     * @return InvoiceParentSubscriptionDetails|null
    */
    public function getSubscriptionDetails(): ?InvoiceParentSubscriptionDetails {
        return $this->subscription_details;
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
        $writer->writeObjectValue('quote_details', $this->getQuoteDetails());
        $writer->writeObjectValue('subscription_details', $this->getSubscriptionDetails());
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
     * Sets the quote_details property value. The quote_details property
     * @param InvoiceQuoteDetails|null $value Value to set for the quote_details property.
    */
    public function setQuoteDetails(?InvoiceQuoteDetails $value): void {
        $this->quote_details = $value;
    }

    /**
     * Sets the subscription_details property value. The subscription_details property
     * @param InvoiceParentSubscriptionDetails|null $value Value to set for the subscription_details property.
    */
    public function setSubscriptionDetails(?InvoiceParentSubscriptionDetails $value): void {
        $this->subscription_details = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
