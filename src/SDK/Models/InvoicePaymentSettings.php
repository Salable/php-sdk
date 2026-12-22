<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class InvoicePaymentSettings implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $default_mandate The default_mandate property
    */
    private ?string $default_mandate = null;
    
    /**
     * @var array<string>|null $payment_method_types The payment_method_types property
    */
    private ?array $payment_method_types = null;
    
    /**
     * Instantiates a new InvoicePaymentSettings and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoicePaymentSettings
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoicePaymentSettings {
        return new InvoicePaymentSettings();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the default_mandate property value. The default_mandate property
     * @return string|null
    */
    public function getDefaultMandate(): ?string {
        return $this->default_mandate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'default_mandate' => fn(ParseNode $n) => $o->setDefaultMandate($n->getStringValue()),
            'payment_method_types' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setPaymentMethodTypes($val);
            },
        ];
    }

    /**
     * Gets the payment_method_types property value. The payment_method_types property
     * @return array<string>|null
    */
    public function getPaymentMethodTypes(): ?array {
        return $this->payment_method_types;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('default_mandate', $this->getDefaultMandate());
        $writer->writeCollectionOfPrimitiveValues('payment_method_types', $this->getPaymentMethodTypes());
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
     * Sets the default_mandate property value. The default_mandate property
     * @param string|null $value Value to set for the default_mandate property.
    */
    public function setDefaultMandate(?string $value): void {
        $this->default_mandate = $value;
    }

    /**
     * Sets the payment_method_types property value. The payment_method_types property
     * @param array<string>|null $value Value to set for the payment_method_types property.
    */
    public function setPaymentMethodTypes(?array $value): void {
        $this->payment_method_types = $value;
    }

}
