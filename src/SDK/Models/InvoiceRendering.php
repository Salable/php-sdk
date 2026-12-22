<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class InvoiceRendering implements AdditionalDataHolder, Parsable 
{
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var string|null $amount_tax_display The amount_tax_display property
    */
    private ?string $amount_tax_display = null;
    
    /**
     * @var InvoiceRenderingPdf|null $pdf The pdf property
    */
    private ?InvoiceRenderingPdf $pdf = null;
    
    /**
     * @var string|null $template The template property
    */
    private ?string $template = null;
    
    /**
     * @var int|null $template_version The template_version property
    */
    private ?int $template_version = null;
    
    /**
     * Instantiates a new InvoiceRendering and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return InvoiceRendering
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): InvoiceRendering {
        return new InvoiceRendering();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount_tax_display property value. The amount_tax_display property
     * @return string|null
    */
    public function getAmountTaxDisplay(): ?string {
        return $this->amount_tax_display;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'amount_tax_display' => fn(ParseNode $n) => $o->setAmountTaxDisplay($n->getStringValue()),
            'pdf' => fn(ParseNode $n) => $o->setPdf($n->getObjectValue([InvoiceRenderingPdf::class, 'createFromDiscriminatorValue'])),
            'template' => fn(ParseNode $n) => $o->setTemplate($n->getStringValue()),
            'template_version' => fn(ParseNode $n) => $o->setTemplateVersion($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the pdf property value. The pdf property
     * @return InvoiceRenderingPdf|null
    */
    public function getPdf(): ?InvoiceRenderingPdf {
        return $this->pdf;
    }

    /**
     * Gets the template property value. The template property
     * @return string|null
    */
    public function getTemplate(): ?string {
        return $this->template;
    }

    /**
     * Gets the template_version property value. The template_version property
     * @return int|null
    */
    public function getTemplateVersion(): ?int {
        return $this->template_version;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('amount_tax_display', $this->getAmountTaxDisplay());
        $writer->writeObjectValue('pdf', $this->getPdf());
        $writer->writeStringValue('template', $this->getTemplate());
        $writer->writeIntegerValue('template_version', $this->getTemplateVersion());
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
     * Sets the amount_tax_display property value. The amount_tax_display property
     * @param string|null $value Value to set for the amount_tax_display property.
    */
    public function setAmountTaxDisplay(?string $value): void {
        $this->amount_tax_display = $value;
    }

    /**
     * Sets the pdf property value. The pdf property
     * @param InvoiceRenderingPdf|null $value Value to set for the pdf property.
    */
    public function setPdf(?InvoiceRenderingPdf $value): void {
        $this->pdf = $value;
    }

    /**
     * Sets the template property value. The template property
     * @param string|null $value Value to set for the template property.
    */
    public function setTemplate(?string $value): void {
        $this->template = $value;
    }

    /**
     * Sets the template_version property value. The template_version property
     * @param int|null $value Value to set for the template_version property.
    */
    public function setTemplateVersion(?int $value): void {
        $this->template_version = $value;
    }

}
