<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceTotalPretaxCreditAmount implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount The amount property
    */
    private ?int $amount = null;
    
    /**
     * @var string|null $credit_balance_transaction The credit_balance_transaction property
    */
    private ?string $credit_balance_transaction = null;
    
    /**
     * @var string|null $discount The discount property
    */
    private ?string $discount = null;
    
    /**
     * @var string|null $type The type property
    */
    private ?string $type = null;
    
    /**
     * Instantiates a new InvoiceTotalPretaxCreditAmount and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceTotalPretaxCreditAmount
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceTotalPretaxCreditAmount {
        return new InvoiceTotalPretaxCreditAmount();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount property value. The amount property
     * @return int|null
    */
    public function getAmount(): ?int {
        return $this->amount;
    }

    /**
     * Gets the credit_balance_transaction property value. The credit_balance_transaction property
     * @return string|null
    */
    public function getCreditBalanceTransaction(): ?string {
        return $this->credit_balance_transaction;
    }

    /**
     * Gets the discount property value. The discount property
     * @return string|null
    */
    public function getDiscount(): ?string {
        return $this->discount;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount' => fn(ParseNode $n) => $o->setAmount($n->getIntegerValue()),
            'credit_balance_transaction' => fn(ParseNode $n) => $o->setCreditBalanceTransaction($n->getStringValue()),
            'discount' => fn(ParseNode $n) => $o->setDiscount($n->getStringValue()),
            'type' => fn(ParseNode $n) => $o->setType($n->getStringValue()),
        ];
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
        $writer->writeIntegerValue('amount', $this->getAmount());
        $writer->writeStringValue('credit_balance_transaction', $this->getCreditBalanceTransaction());
        $writer->writeStringValue('discount', $this->getDiscount());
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
     * Sets the amount property value. The amount property
     * @param int|null $value Value to set for the amount property.
    */
    public function setAmount(?int $value): void {
        $this->amount = $value;
    }

    /**
     * Sets the credit_balance_transaction property value. The credit_balance_transaction property
     * @param string|null $value Value to set for the credit_balance_transaction property.
    */
    public function setCreditBalanceTransaction(?string $value): void {
        $this->credit_balance_transaction = $value;
    }

    /**
     * Sets the discount property value. The discount property
     * @param string|null $value Value to set for the discount property.
    */
    public function setDiscount(?string $value): void {
        $this->discount = $value;
    }

    /**
     * Sets the type property value. The type property
     * @param string|null $value Value to set for the type property.
    */
    public function setType(?string $value): void {
        $this->type = $value;
    }

}
