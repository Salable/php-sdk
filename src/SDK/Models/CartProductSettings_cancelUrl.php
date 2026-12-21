<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes CartProductSettings_cancelUrlMember1, string
*/
class CartProductSettings_cancelUrl implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var CartProductSettings_cancelUrlMember1|null $cartProductSettings_cancelUrlMember1 Composed type representation for type CartProductSettings_cancelUrlMember1
    */
    private ?CartProductSettings_cancelUrlMember1 $cartProductSettings_cancelUrlMember1 = null;
    
    /**
     * @var string|null $string Composed type representation for type string
    */
    private ?string $string = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CartProductSettings_cancelUrl
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CartProductSettings_cancelUrl {
        $result = new CartProductSettings_cancelUrl();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setCartProductSettingsCancelUrlMember1(new CartProductSettings_cancelUrlMember1());
        }
        return $result;
    }

    /**
     * Gets the CartProductSettings_cancelUrlMember1 property value. Composed type representation for type CartProductSettings_cancelUrlMember1
     * @return CartProductSettings_cancelUrlMember1|null
    */
    public function getCartProductSettingsCancelUrlMember1(): ?CartProductSettings_cancelUrlMember1 {
        return $this->cartProductSettings_cancelUrlMember1;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getCartProductSettingsCancelUrlMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getCartProductSettingsCancelUrlMember1());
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
            $writer->writeObjectValue(null, $this->getCartProductSettingsCancelUrlMember1());
        }
    }

    /**
     * Sets the CartProductSettings_cancelUrlMember1 property value. Composed type representation for type CartProductSettings_cancelUrlMember1
     * @param CartProductSettings_cancelUrlMember1|null $value Value to set for the CartProductSettings_cancelUrlMember1 property.
    */
    public function setCartProductSettingsCancelUrlMember1(?CartProductSettings_cancelUrlMember1 $value): void {
        $this->cartProductSettings_cancelUrlMember1 = $value;
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->string = $value;
    }

}
