<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class CancelSubscriptionRequestSchema implements Parsable 
{
    /**
     * @var bool|null $prorate Whether Stripe should create a prorated refund when the subscription is canceled. Defaults to true when omitted. Not applicable for Salable Only and Perpetual Subscriptions.
    */
    private ?bool $prorate = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CancelSubscriptionRequestSchema
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CancelSubscriptionRequestSchema {
        return new CancelSubscriptionRequestSchema();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'prorate' => fn(ParseNode $n) => $o->setProrate($n->getBooleanValue()),
        ];
    }

    /**
     * Gets the prorate property value. Whether Stripe should create a prorated refund when the subscription is canceled. Defaults to true when omitted. Not applicable for Salable Only and Perpetual Subscriptions.
     * @return bool|null
    */
    public function getProrate(): ?bool {
        return $this->prorate;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('prorate', $this->getProrate());
    }

    /**
     * Sets the prorate property value. Whether Stripe should create a prorated refund when the subscription is canceled. Defaults to true when omitted. Not applicable for Salable Only and Perpetual Subscriptions.
     * @param bool|null $value Value to set for the prorate property.
    */
    public function setProrate(?bool $value): void {
        $this->prorate = $value;
    }

}
