<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

/**
 * Composed type wrapper for classes SubscriptionItemAdd, SubscriptionItemRemove, SubscriptionItemReplace
*/
class UpdateSubscriptionItemsRequestSchema_items implements ComposedTypeWrapper, Parsable 
{
    /**
     * @var SubscriptionItemAdd|null $subscriptionItemAdd Composed type representation for type SubscriptionItemAdd
    */
    private ?SubscriptionItemAdd $subscriptionItemAdd = null;
    
    /**
     * @var SubscriptionItemRemove|null $subscriptionItemRemove Composed type representation for type SubscriptionItemRemove
    */
    private ?SubscriptionItemRemove $subscriptionItemRemove = null;
    
    /**
     * @var SubscriptionItemReplace|null $subscriptionItemReplace Composed type representation for type SubscriptionItemReplace
    */
    private ?SubscriptionItemReplace $subscriptionItemReplace = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateSubscriptionItemsRequestSchema_items
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateSubscriptionItemsRequestSchema_items {
        $result = new UpdateSubscriptionItemsRequestSchema_items();
        $result->setSubscriptionItemAdd(new SubscriptionItemAdd());
        $result->setSubscriptionItemRemove(new SubscriptionItemRemove());
        $result->setSubscriptionItemReplace(new SubscriptionItemReplace());
        return $result;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getSubscriptionItemAdd() !== null || $this->getSubscriptionItemRemove() !== null || $this->getSubscriptionItemReplace() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getSubscriptionItemAdd(), $this->getSubscriptionItemRemove(), $this->getSubscriptionItemReplace());
        }
        return [];
    }

    /**
     * Gets the SubscriptionItemAdd property value. Composed type representation for type SubscriptionItemAdd
     * @return SubscriptionItemAdd|null
    */
    public function getSubscriptionItemAdd(): ?SubscriptionItemAdd {
        return $this->subscriptionItemAdd;
    }

    /**
     * Gets the SubscriptionItemRemove property value. Composed type representation for type SubscriptionItemRemove
     * @return SubscriptionItemRemove|null
    */
    public function getSubscriptionItemRemove(): ?SubscriptionItemRemove {
        return $this->subscriptionItemRemove;
    }

    /**
     * Gets the SubscriptionItemReplace property value. Composed type representation for type SubscriptionItemReplace
     * @return SubscriptionItemReplace|null
    */
    public function getSubscriptionItemReplace(): ?SubscriptionItemReplace {
        return $this->subscriptionItemReplace;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue(null, $this->getSubscriptionItemAdd(), $this->getSubscriptionItemRemove(), $this->getSubscriptionItemReplace());
    }

    /**
     * Sets the SubscriptionItemAdd property value. Composed type representation for type SubscriptionItemAdd
     * @param SubscriptionItemAdd|null $value Value to set for the SubscriptionItemAdd property.
    */
    public function setSubscriptionItemAdd(?SubscriptionItemAdd $value): void {
        $this->subscriptionItemAdd = $value;
    }

    /**
     * Sets the SubscriptionItemRemove property value. Composed type representation for type SubscriptionItemRemove
     * @param SubscriptionItemRemove|null $value Value to set for the SubscriptionItemRemove property.
    */
    public function setSubscriptionItemRemove(?SubscriptionItemRemove $value): void {
        $this->subscriptionItemRemove = $value;
    }

    /**
     * Sets the SubscriptionItemReplace property value. Composed type representation for type SubscriptionItemReplace
     * @param SubscriptionItemReplace|null $value Value to set for the SubscriptionItemReplace property.
    */
    public function setSubscriptionItemReplace(?SubscriptionItemReplace $value): void {
        $this->subscriptionItemReplace = $value;
    }

}
