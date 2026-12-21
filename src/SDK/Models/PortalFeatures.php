<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PortalFeatures implements Parsable 
{
    /**
     * @var PortalCustomerUpdate|null $customerUpdate Enables a customer to update their personal information.
    */
    private ?PortalCustomerUpdate $customerUpdate = null;
    
    /**
     * @var PortalInvoiceHistory|null $invoiceHistory Enables a customer to view their invoice history.
    */
    private ?PortalInvoiceHistory $invoiceHistory = null;
    
    /**
     * @var PortalPaymentMethodUpdate|null $paymentMethodUpdate Enables a customer to update their payment card details.
    */
    private ?PortalPaymentMethodUpdate $paymentMethodUpdate = null;
    
    /**
     * @var PortalSubscriptionCancel|null $subscriptionCancel Enables a customer to cancel their subscription.
    */
    private ?PortalSubscriptionCancel $subscriptionCancel = null;
    
    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PortalFeatures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PortalFeatures {
        return new PortalFeatures();
    }

    /**
     * Gets the customerUpdate property value. Enables a customer to update their personal information.
     * @return PortalCustomerUpdate|null
    */
    public function getCustomerUpdate(): ?PortalCustomerUpdate {
        return $this->customerUpdate;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'customerUpdate' => fn(ParseNode $n) => $o->setCustomerUpdate($n->getObjectValue([PortalCustomerUpdate::class, 'createFromDiscriminatorValue'])),
            'invoiceHistory' => fn(ParseNode $n) => $o->setInvoiceHistory($n->getObjectValue([PortalInvoiceHistory::class, 'createFromDiscriminatorValue'])),
            'paymentMethodUpdate' => fn(ParseNode $n) => $o->setPaymentMethodUpdate($n->getObjectValue([PortalPaymentMethodUpdate::class, 'createFromDiscriminatorValue'])),
            'subscriptionCancel' => fn(ParseNode $n) => $o->setSubscriptionCancel($n->getObjectValue([PortalSubscriptionCancel::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @return PortalInvoiceHistory|null
    */
    public function getInvoiceHistory(): ?PortalInvoiceHistory {
        return $this->invoiceHistory;
    }

    /**
     * Gets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @return PortalPaymentMethodUpdate|null
    */
    public function getPaymentMethodUpdate(): ?PortalPaymentMethodUpdate {
        return $this->paymentMethodUpdate;
    }

    /**
     * Gets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @return PortalSubscriptionCancel|null
    */
    public function getSubscriptionCancel(): ?PortalSubscriptionCancel {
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
     * @param PortalCustomerUpdate|null $value Value to set for the customerUpdate property.
    */
    public function setCustomerUpdate(?PortalCustomerUpdate $value): void {
        $this->customerUpdate = $value;
    }

    /**
     * Sets the invoiceHistory property value. Enables a customer to view their invoice history.
     * @param PortalInvoiceHistory|null $value Value to set for the invoiceHistory property.
    */
    public function setInvoiceHistory(?PortalInvoiceHistory $value): void {
        $this->invoiceHistory = $value;
    }

    /**
     * Sets the paymentMethodUpdate property value. Enables a customer to update their payment card details.
     * @param PortalPaymentMethodUpdate|null $value Value to set for the paymentMethodUpdate property.
    */
    public function setPaymentMethodUpdate(?PortalPaymentMethodUpdate $value): void {
        $this->paymentMethodUpdate = $value;
    }

    /**
     * Sets the subscriptionCancel property value. Enables a customer to cancel their subscription.
     * @param PortalSubscriptionCancel|null $value Value to set for the subscriptionCancel property.
    */
    public function setSubscriptionCancel(?PortalSubscriptionCancel $value): void {
        $this->subscriptionCancel = $value;
    }

}
