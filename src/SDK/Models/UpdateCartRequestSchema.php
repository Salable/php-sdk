<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class UpdateCartRequestSchema implements Parsable 
{
    /**
     * @var array<CartItemUpdate>|null $cartItems The cartItems property
    */
    private ?array $cartItems = null;
    
    /**
     * @var Currency|null $currency The case-insensitive three-letter ISO 4217 currency code for the cart. Input is normalized to canonical uppercase. Omit this property to leave the currency unchanged, or set it to `null` to clear the cart currency.
    */
    private ?Currency $currency = null;
    
    /**
     * @var string|null $owner An owner is the tenant a subscription, cart, receipt, or usage record belongs to. Usually a team, organization, or workspace ID, or the user ID for single-user products.
    */
    private ?string $owner = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateCartRequestSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateCartRequestSchema {
        return new UpdateCartRequestSchema();
    }

    /**
     * Gets the cartItems property value. The cartItems property
     * @return array<CartItemUpdate>|null
    */
    public function getCartItems(): ?array {
        return $this->cartItems;
    }

    /**
     * Gets the currency property value. The case-insensitive three-letter ISO 4217 currency code for the cart. Input is normalized to canonical uppercase. Omit this property to leave the currency unchanged, or set it to `null` to clear the cart currency.
     * @return Currency|null
    */
    public function getCurrency(): ?Currency {
        return $this->currency;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cartItems' => fn(ParseNode $n) => $o->setCartItems($n->getCollectionOfObjectValues([CartItemUpdate::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getEnumValue(Currency::class)),
            'owner' => fn(ParseNode $n) => $o->setOwner($n->getStringValue()),
        ];
    }

    /**
     * Gets the owner property value. An owner is the tenant a subscription, cart, receipt, or usage record belongs to. Usually a team, organization, or workspace ID, or the user ID for single-user products.
     * @return string|null
    */
    public function getOwner(): ?string {
        return $this->owner;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('cartItems', $this->getCartItems());
        $writer->writeEnumValue('currency', $this->getCurrency());
        $writer->writeStringValue('owner', $this->getOwner());
    }

    /**
     * Sets the cartItems property value. The cartItems property
     * @param array<CartItemUpdate>|null $value Value to set for the cartItems property.
    */
    public function setCartItems(?array $value): void {
        $this->cartItems = $value;
    }

    /**
     * Sets the currency property value. The case-insensitive three-letter ISO 4217 currency code for the cart. Input is normalized to canonical uppercase. Omit this property to leave the currency unchanged, or set it to `null` to clear the cart currency.
     * @param Currency|null $value Value to set for the currency property.
    */
    public function setCurrency(?Currency $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the owner property value. An owner is the tenant a subscription, cart, receipt, or usage record belongs to. Usually a team, organization, or workspace ID, or the user ID for single-user products.
     * @param string|null $value Value to set for the owner property.
    */
    public function setOwner(?string $value): void {
        $this->owner = $value;
    }

}
