<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceThresholdReason implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount_gte The amount_gte property
    */
    private ?int $amount_gte = null;
    
    /**
     * @var array<InvoiceThresholdItemReason>|null $item_reasons The item_reasons property
    */
    private ?array $item_reasons = null;
    
    /**
     * Instantiates a new InvoiceThresholdReason and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceThresholdReason
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceThresholdReason {
        return new InvoiceThresholdReason();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount_gte property value. The amount_gte property
     * @return int|null
    */
    public function getAmountGte(): ?int {
        return $this->amount_gte;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount_gte' => fn(ParseNode $n) => $o->setAmountGte($n->getIntegerValue()),
            'item_reasons' => fn(ParseNode $n) => $o->setItemReasons($n->getCollectionOfObjectValues([InvoiceThresholdItemReason::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the item_reasons property value. The item_reasons property
     * @return array<InvoiceThresholdItemReason>|null
    */
    public function getItemReasons(): ?array {
        return $this->item_reasons;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('amount_gte', $this->getAmountGte());
        $writer->writeCollectionOfObjectValues('item_reasons', $this->getItemReasons());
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
     * Sets the amount_gte property value. The amount_gte property
     * @param int|null $value Value to set for the amount_gte property.
    */
    public function setAmountGte(?int $value): void {
        $this->amount_gte = $value;
    }

    /**
     * Sets the item_reasons property value. The item_reasons property
     * @param array<InvoiceThresholdItemReason>|null $value Value to set for the item_reasons property.
    */
    public function setItemReasons(?array $value): void {
        $this->item_reasons = $value;
    }

}
