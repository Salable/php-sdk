<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class SubscriptionPortalFeatures implements Parsable 
{
    /**
     * @var SubscriptionPortalCustomerUpdate|null $customerUpdate Enables a customer to update their personal information.
    */
    private ?SubscriptionPortalCustomerUpdate $customerUpdate = null;
    
    /**
     * @var SubscriptionPortalInvoiceHistory|null $invoiceHistory Enables a customer to view their invoice history.
    */
    private ?SubscriptionPortalInvoiceHistory $invoiceHistory = null;
    
    /**
     * @var SubscriptionPortalPaymentMethodUpdate|null $paymentMethodUpdate Enables a customer to update their payment card details.
    */
    private ?SubscriptionPortalPaymentMethodUpdate $paymentMethodUpdate = null;
    
    /**
     * @var SubscriptionPortalSubscriptionCancel|null $subscriptionCancel Enables a customer to cancel their subscription.
    */
    private ?SubscriptionPortalSubscriptionCancel $subscriptionCancel = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubscriptionPortalFeatures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubscriptionPortalFeatures {
        return new SubscriptionPortalFeatures();
    }

    /**
     * Gets the customerUpdate property value. Enables a customer to update their personal information.
     * @return SubscriptionPortalCustomerUpdate|null
    */
    public function getCustomerUpdate(): ?SubscriptionPortalCustomerUpdate {
        return $this->customerUpdate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerUpdate' => fn(ParseNode $n) => $o->setCustomerUpdate($n->getObjectValue([SubscriptionPortalCustomerUpdate::class, 'createFromDiscriminatorValue'])),
            'invoiceHistory' => fn(ParseNode $n) => $o->setInvoiceHistory($n->getObjectValue([SubscriptionPortalInvoiceHistory::class, 'createFromDiscriminatorValue'])),
            'paymentMethodUpdate' => fn(ParseNode $n) => $o->setPaymentMethodUpdate($n->getObjectValue([SubscriptionPortalPaymentMethodUpdate::class, 'createFromDiscriminatorValue'])),
            'subscriptionCancel' => fn(ParseNode $n) => $o->setSubscriptionCancel($n->getObjectValue([SubscriptionPortalSubscriptionCancel::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @return SubscriptionPortalInvoiceHistory|null
    */
    public function getInvoiceHistory(): ?SubscriptionPortalInvoiceHistory {
        return $this->invoiceHistory;
    }

    /**
     * Gets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @return SubscriptionPortalPaymentMethodUpdate|null
    */
    public function getPaymentMethodUpdate(): ?SubscriptionPortalPaymentMethodUpdate {
        return $this->paymentMethodUpdate;
    }

    /**
     * Gets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @return SubscriptionPortalSubscriptionCancel|null
    */
    public function getSubscriptionCancel(): ?SubscriptionPortalSubscriptionCancel {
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
     * @param SubscriptionPortalCustomerUpdate|null $value Value to set for the customerUpdate property.
    */
    public function setCustomerUpdate(?SubscriptionPortalCustomerUpdate $value): void {
        $this->customerUpdate = $value;
    }

    /**
     * Sets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @param SubscriptionPortalInvoiceHistory|null $value Value to set for the invoiceHistory property.
    */
    public function setInvoiceHistory(?SubscriptionPortalInvoiceHistory $value): void {
        $this->invoiceHistory = $value;
    }

    /**
     * Sets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @param SubscriptionPortalPaymentMethodUpdate|null $value Value to set for the paymentMethodUpdate property.
    */
    public function setPaymentMethodUpdate(?SubscriptionPortalPaymentMethodUpdate $value): void {
        $this->paymentMethodUpdate = $value;
    }

    /**
     * Sets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @param SubscriptionPortalSubscriptionCancel|null $value Value to set for the subscriptionCancel property.
    */
    public function setSubscriptionCancel(?SubscriptionPortalSubscriptionCancel $value): void {
        $this->subscriptionCancel = $value;
    }

}
