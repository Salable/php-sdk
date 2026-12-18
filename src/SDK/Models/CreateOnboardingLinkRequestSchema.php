<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CreateOnboardingLinkRequestSchema implements Parsable 
{
    /**
     * @var string|null $refreshUrl The refreshUrl property
    */
    private ?string $refreshUrl = null;
    
    /**
     * @var string|null $returnUrl The returnUrl property
    */
    private ?string $returnUrl = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateOnboardingLinkRequestSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateOnboardingLinkRequestSchema {
        return new CreateOnboardingLinkRequestSchema();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'refreshUrl' => fn(ParseNode $n) => $o->setRefreshUrl($n->getStringValue()),
            'returnUrl' => fn(ParseNode $n) => $o->setReturnUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the refreshUrl property value. The refreshUrl property
     * @return string|null
    */
    public function getRefreshUrl(): ?string {
        return $this->refreshUrl;
    }

    /**
     * Gets the returnUrl property value. The returnUrl property
     * @return string|null
    */
    public function getReturnUrl(): ?string {
        return $this->returnUrl;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('refreshUrl', $this->getRefreshUrl());
        $writer->writeStringValue('returnUrl', $this->getReturnUrl());
    }

    /**
     * Sets the refreshUrl property value. The refreshUrl property
     * @param string|null $value Value to set for the refreshUrl property.
    */
    public function setRefreshUrl(?string $value): void {
        $this->refreshUrl = $value;
    }

    /**
     * Sets the returnUrl property value. The returnUrl property
     * @param string|null $value Value to set for the returnUrl property.
    */
    public function setReturnUrl(?string $value): void {
        $this->returnUrl = $value;
    }

}
