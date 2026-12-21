<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceSubscriptionDetails implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var InvoiceSubscriptionMetadata|null $metadata The metadata property
    */
    private ?InvoiceSubscriptionMetadata $metadata = null;
    
    /**
     * Instantiates a new InvoiceSubscriptionDetails and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceSubscriptionDetails
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceSubscriptionDetails {
        return new InvoiceSubscriptionDetails();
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
            'metadata' => fn(ParseNode $n) => $o->setMetadata($n->getObjectValue([InvoiceSubscriptionMetadata::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the metadata property value. The metadata property
     * @return InvoiceSubscriptionMetadata|null
    */
    public function getMetadata(): ?InvoiceSubscriptionMetadata {
        return $this->metadata;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('metadata', $this->getMetadata());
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
     * Sets the metadata property value. The metadata property
     * @param InvoiceSubscriptionMetadata|null $value Value to set for the metadata property.
    */
    public function setMetadata(?InvoiceSubscriptionMetadata $value): void {
        $this->metadata = $value;
    }

}
