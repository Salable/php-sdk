<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class InvoiceThresholdItemReason implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var array<string>|null $line_item_ids The line_item_ids property
    */
    private ?array $line_item_ids = null;
    
    /**
     * @var int|null $usage_gte The usage_gte property
    */
    private ?int $usage_gte = null;
    
    /**
     * Instantiates a new InvoiceThresholdItemReason and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceThresholdItemReason
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceThresholdItemReason {
        return new InvoiceThresholdItemReason();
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
            'line_item_ids' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setLineItemIds($val);
            },
            'usage_gte' => fn(ParseNode $n) => $o->setUsageGte($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the line_item_ids property value. The line_item_ids property
     * @return array<string>|null
    */
    public function getLineItemIds(): ?array {
        return $this->line_item_ids;
    }

    /**
     * Gets the usage_gte property value. The usage_gte property
     * @return int|null
    */
    public function getUsageGte(): ?int {
        return $this->usage_gte;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfPrimitiveValues('line_item_ids', $this->getLineItemIds());
        $writer->writeIntegerValue('usage_gte', $this->getUsageGte());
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
     * Sets the line_item_ids property value. The line_item_ids property
     * @param array<string>|null $value Value to set for the line_item_ids property.
    */
    public function setLineItemIds(?array $value): void {
        $this->line_item_ids = $value;
    }

    /**
     * Sets the usage_gte property value. The usage_gte property
     * @param int|null $value Value to set for the usage_gte property.
    */
    public function setUsageGte(?int $value): void {
        $this->usage_gte = $value;
    }

}
