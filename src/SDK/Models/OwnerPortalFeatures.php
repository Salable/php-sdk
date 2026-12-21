<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class OwnerPortalFeatures implements Parsable 
{
    /**
     * @var OwnerPortalCustomerUpdate|null $customerUpdate Enables a customer to update their personal information.
    */
    private ?OwnerPortalCustomerUpdate $customerUpdate = null;
    
    /**
     * @var OwnerPortalInvoiceHistory|null $invoiceHistory Enables a customer to view their invoice history.
    */
    private ?OwnerPortalInvoiceHistory $invoiceHistory = null;
    
    /**
     * @var OwnerPortalPaymentMethodUpdate|null $paymentMethodUpdate Enables a customer to update their payment card details.
    */
    private ?OwnerPortalPaymentMethodUpdate $paymentMethodUpdate = null;
    
    /**
     * @var OwnerPortalSubscriptionCancel|null $subscriptionCancel Enables a customer to cancel their subscription.
    */
    private ?OwnerPortalSubscriptionCancel $subscriptionCancel = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return OwnerPortalFeatures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): OwnerPortalFeatures {
        return new OwnerPortalFeatures();
    }

    /**
     * Gets the customerUpdate property value. Enables a customer to update their personal information.
     * @return OwnerPortalCustomerUpdate|null
    */
    public function getCustomerUpdate(): ?OwnerPortalCustomerUpdate {
        return $this->customerUpdate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerUpdate' => fn(ParseNode $n) => $o->setCustomerUpdate($n->getObjectValue([OwnerPortalCustomerUpdate::class, 'createFromDiscriminatorValue'])),
            'invoiceHistory' => fn(ParseNode $n) => $o->setInvoiceHistory($n->getObjectValue([OwnerPortalInvoiceHistory::class, 'createFromDiscriminatorValue'])),
            'paymentMethodUpdate' => fn(ParseNode $n) => $o->setPaymentMethodUpdate($n->getObjectValue([OwnerPortalPaymentMethodUpdate::class, 'createFromDiscriminatorValue'])),
            'subscriptionCancel' => fn(ParseNode $n) => $o->setSubscriptionCancel($n->getObjectValue([OwnerPortalSubscriptionCancel::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @return OwnerPortalInvoiceHistory|null
    */
    public function getInvoiceHistory(): ?OwnerPortalInvoiceHistory {
        return $this->invoiceHistory;
    }

    /**
     * Gets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @return OwnerPortalPaymentMethodUpdate|null
    */
    public function getPaymentMethodUpdate(): ?OwnerPortalPaymentMethodUpdate {
        return $this->paymentMethodUpdate;
    }

    /**
     * Gets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @return OwnerPortalSubscriptionCancel|null
    */
    public function getSubscriptionCancel(): ?OwnerPortalSubscriptionCancel {
        return $this->subscriptionCancel;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('customerUpdate', $this->getCustomerUpdate());
        $writer->writeObjectValue('invoiceHistory', $this->getInvoiceHistory());
        $writer->writeObjectValue('paymentMethodUpdate', $this->getPaymentMethodUpdate());
        $writer->writeObjectValue('subscriptionCancel', $this->getSubscriptionCancel());
    }

    /**
     * Sets the customerUpdate property value. Enables a customer to update their personal information.
     * @param OwnerPortalCustomerUpdate|null $value Value to set for the customerUpdate property.
    */
    public function setCustomerUpdate(?OwnerPortalCustomerUpdate $value): void {
        $this->customerUpdate = $value;
    }

    /**
     * Sets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @param OwnerPortalInvoiceHistory|null $value Value to set for the invoiceHistory property.
    */
    public function setInvoiceHistory(?OwnerPortalInvoiceHistory $value): void {
        $this->invoiceHistory = $value;
    }

    /**
     * Sets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @param OwnerPortalPaymentMethodUpdate|null $value Value to set for the paymentMethodUpdate property.
    */
    public function setPaymentMethodUpdate(?OwnerPortalPaymentMethodUpdate $value): void {
        $this->paymentMethodUpdate = $value;
    }

    /**
     * Sets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @param OwnerPortalSubscriptionCancel|null $value Value to set for the subscriptionCancel property.
    */
    public function setSubscriptionCancel(?OwnerPortalSubscriptionCancel $value): void {
        $this->subscriptionCancel = $value;
    }

}
