<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceShippingTaxRate implements AdditionalDataHolder, Parsable 
{
    /**
     * @var bool|null $active The active property
    */
    private ?bool $active = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $country The country property
    */
    private ?string $country = null;
    
    /**
     * @var int|null $created The created property
    */
    private ?int $created = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var string|null $display_name The display_name property
    */
    private ?string $display_name = null;
    
    /**
     * @var float|null $effective_percentage The effective_percentage property
    */
    private ?float $effective_percentage = null;
    
    /**
     * @var string|null $escapedObject The object property
    */
    private ?string $escapedObject = null;
    
    /**
     * @var InvoiceShippingTaxFlatAmount|null $flat_amount The flat_amount property
    */
    private ?InvoiceShippingTaxFlatAmount $flat_amount = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var bool|null $inclusive The inclusive property
    */
    private ?bool $inclusive = null;
    
    /**
     * @var string|null $jurisdiction The jurisdiction property
    */
    private ?string $jurisdiction = null;
    
    /**
     * @var string|null $jurisdiction_level The jurisdiction_level property
    */
    private ?string $jurisdiction_level = null;
    
    /**
     * @var bool|null $livemode The livemode property
    */
    private ?bool $livemode = null;
    
    /**
     * @var float|null $percentage The percentage property
    */
    private ?float $percentage = null;
    
    /**
     * @var string|null $rate_type The rate_type property
    */
    private ?string $rate_type = null;
    
    /**
     * @var string|null $state The state property
    */
    private ?string $state = null;
    
    /**
     * @var string|null $tax_type The tax_type property
    */
    private ?string $tax_type = null;
    
    /**
     * Instantiates a new InvoiceShippingTaxRate and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceShippingTaxRate
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceShippingTaxRate {
        return new InvoiceShippingTaxRate();
    }

    /**
     * Gets the active property value. The active property
     * @return bool|null
    */
    public function getActive(): ?bool {
        return $this->active;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the country property value. The country property
     * @return string|null
    */
    public function getCountry(): ?string {
        return $this->country;
    }

    /**
     * Gets the created property value. The created property
     * @return int|null
    */
    public function getCreated(): ?int {
        return $this->created;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the display_name property value. The display_name property
     * @return string|null
    */
    public function getDisplayName(): ?string {
        return $this->display_name;
    }

    /**
     * Gets the effective_percentage property value. The effective_percentage property
     * @return float|null
    */
    public function getEffectivePercentage(): ?float {
        return $this->effective_percentage;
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
            'active' => fn(ParseNode $n) => $o->setActive($n->getBooleanValue()),
            'country' => fn(ParseNode $n) => $o->setCountry($n->getStringValue()),
            'created' => fn(ParseNode $n) => $o->setCreated($n->getIntegerValue()),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'display_name' => fn(ParseNode $n) => $o->setDisplayName($n->getStringValue()),
            'effective_percentage' => fn(ParseNode $n) => $o->setEffectivePercentage($n->getFloatValue()),
            'object' => fn(ParseNode $n) => $o->setEscapedObject($n->getStringValue()),
            'flat_amount' => fn(ParseNode $n) => $o->setFlatAmount($n->getObjectValue([InvoiceShippingTaxFlatAmount::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'inclusive' => fn(ParseNode $n) => $o->setInclusive($n->getBooleanValue()),
            'jurisdiction' => fn(ParseNode $n) => $o->setJurisdiction($n->getStringValue()),
            'jurisdiction_level' => fn(ParseNode $n) => $o->setJurisdictionLevel($n->getStringValue()),
            'livemode' => fn(ParseNode $n) => $o->setLivemode($n->getBooleanValue()),
            'percentage' => fn(ParseNode $n) => $o->setPercentage($n->getFloatValue()),
            'rate_type' => fn(ParseNode $n) => $o->setRateType($n->getStringValue()),
            'state' => fn(ParseNode $n) => $o->setState($n->getStringValue()),
            'tax_type' => fn(ParseNode $n) => $o->setTaxType($n->getStringValue()),
        ];
    }

    /**
     * Gets the flat_amount property value. The flat_amount property
     * @return InvoiceShippingTaxFlatAmount|null
    */
    public function getFlatAmount(): ?InvoiceShippingTaxFlatAmount {
        return $this->flat_amount;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the inclusive property value. The inclusive property
     * @return bool|null
    */
    public function getInclusive(): ?bool {
        return $this->inclusive;
    }

    /**
     * Gets the jurisdiction property value. The jurisdiction property
     * @return string|null
    */
    public function getJurisdiction(): ?string {
        return $this->jurisdiction;
    }

    /**
     * Gets the jurisdiction_level property value. The jurisdiction_level property
     * @return string|null
    */
    public function getJurisdictionLevel(): ?string {
        return $this->jurisdiction_level;
    }

    /**
     * Gets the livemode property value. The livemode property
     * @return bool|null
    */
    public function getLivemode(): ?bool {
        return $this->livemode;
    }

    /**
     * Gets the percentage property value. The percentage property
     * @return float|null
    */
    public function getPercentage(): ?float {
        return $this->percentage;
    }

    /**
     * Gets the rate_type property value. The rate_type property
     * @return string|null
    */
    public function getRateType(): ?string {
        return $this->rate_type;
    }

    /**
     * Gets the state property value. The state property
     * @return string|null
    */
    public function getState(): ?string {
        return $this->state;
    }

    /**
     * Gets the tax_type property value. The tax_type property
     * @return string|null
    */
    public function getTaxType(): ?string {
        return $this->tax_type;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('active', $this->getActive());
        $writer->writeStringValue('country', $this->getCountry());
        $writer->writeIntegerValue('created', $this->getCreated());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeStringValue('display_name', $this->getDisplayName());
        $writer->writeFloatValue('effective_percentage', $this->getEffectivePercentage());
        $writer->writeStringValue('object', $this->getEscapedObject());
        $writer->writeObjectValue('flat_amount', $this->getFlatAmount());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('inclusive', $this->getInclusive());
        $writer->writeStringValue('jurisdiction', $this->getJurisdiction());
        $writer->writeStringValue('jurisdiction_level', $this->getJurisdictionLevel());
        $writer->writeBooleanValue('livemode', $this->getLivemode());
        $writer->writeFloatValue('percentage', $this->getPercentage());
        $writer->writeStringValue('rate_type', $this->getRateType());
        $writer->writeStringValue('state', $this->getState());
        $writer->writeStringValue('tax_type', $this->getTaxType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the active property value. The active property
     * @param bool|null $value Value to set for the active property.
    */
    public function setActive(?bool $value): void {
        $this->active = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the country property value. The country property
     * @param string|null $value Value to set for the country property.
    */
    public function setCountry(?string $value): void {
        $this->country = $value;
    }

    /**
     * Sets the created property value. The created property
     * @param int|null $value Value to set for the created property.
    */
    public function setCreated(?int $value): void {
        $this->created = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the display_name property value. The display_name property
     * @param string|null $value Value to set for the display_name property.
    */
    public function setDisplayName(?string $value): void {
        $this->display_name = $value;
    }

    /**
     * Sets the effective_percentage property value. The effective_percentage property
     * @param float|null $value Value to set for the effective_percentage property.
    */
    public function setEffectivePercentage(?float $value): void {
        $this->effective_percentage = $value;
    }

    /**
     * Sets the object property value. The object property
     * @param string|null $value Value to set for the object property.
    */
    public function setEscapedObject(?string $value): void {
        $this->escapedObject = $value;
    }

    /**
     * Sets the flat_amount property value. The flat_amount property
     * @param InvoiceShippingTaxFlatAmount|null $value Value to set for the flat_amount property.
    */
    public function setFlatAmount(?InvoiceShippingTaxFlatAmount $value): void {
        $this->flat_amount = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the inclusive property value. The inclusive property
     * @param bool|null $value Value to set for the inclusive property.
    */
    public function setInclusive(?bool $value): void {
        $this->inclusive = $value;
    }

    /**
     * Sets the jurisdiction property value. The jurisdiction property
     * @param string|null $value Value to set for the jurisdiction property.
    */
    public function setJurisdiction(?string $value): void {
        $this->jurisdiction = $value;
    }

    /**
     * Sets the jurisdiction_level property value. The jurisdiction_level property
     * @param string|null $value Value to set for the jurisdiction_level property.
    */
    public function setJurisdictionLevel(?string $value): void {
        $this->jurisdiction_level = $value;
    }

    /**
     * Sets the livemode property value. The livemode property
     * @param bool|null $value Value to set for the livemode property.
    */
    public function setLivemode(?bool $value): void {
        $this->livemode = $value;
    }

    /**
     * Sets the percentage property value. The percentage property
     * @param float|null $value Value to set for the percentage property.
    */
    public function setPercentage(?float $value): void {
        $this->percentage = $value;
    }

    /**
     * Sets the rate_type property value. The rate_type property
     * @param string|null $value Value to set for the rate_type property.
    */
    public function setRateType(?string $value): void {
        $this->rate_type = $value;
    }

    /**
     * Sets the state property value. The state property
     * @param string|null $value Value to set for the state property.
    */
    public function setState(?string $value): void {
        $this->state = $value;
    }

    /**
     * Sets the tax_type property value. The tax_type property
     * @param string|null $value Value to set for the tax_type property.
    */
    public function setTaxType(?string $value): void {
        $this->tax_type = $value;
    }

}
