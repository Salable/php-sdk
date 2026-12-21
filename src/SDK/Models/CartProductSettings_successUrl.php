<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CartProductSettings_successUrlMember1, string
*/
class CartProductSettings_successUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CartProductSettings_successUrlMember1|null $cartProductSettings_successUrlMember1 Composed type representation for type CartProductSettings_successUrlMember1
    */
    private ?CartProductSettings_successUrlMember1 $cartProductSettings_successUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CartProductSettings_successUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CartProductSettings_successUrl {
        $result = new CartProductSettings_successUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCartProductSettingsSuccessUrlMember1(new CartProductSettings_successUrlMember1());
        }
        return $result;
    }

    /**
     * Gets the CartProductSettings_successUrlMember1 property value. Composed type representation for type CartProductSettings_successUrlMember1
     * @return CartProductSettings_successUrlMember1|null
    */
    public function getCartProductSettingsSuccessUrlMember1(): ?CartProductSettings_successUrlMember1 {
        return $this->cartProductSettings_successUrlMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCartProductSettingsSuccessUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCartProductSettingsSuccessUrlMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        return $this->string;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getCartProductSettingsSuccessUrlMember1());
        }
    }

    /**
     * Sets the CartProductSettings_successUrlMember1 property value. Composed type representation for type CartProductSettings_successUrlMember1
     * @param CartProductSettings_successUrlMember1|null $value Value to set for the CartProductSettings_successUrlMember1 property.
    */
    public function setCartProductSettingsSuccessUrlMember1(?CartProductSettings_successUrlMember1 $value): void {
        $this->cartProductSettings_successUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
