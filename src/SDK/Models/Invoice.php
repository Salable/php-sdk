<?php

namespace Salable\SDK\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class Invoice implements AdditionalDataHolder, Parsable 
{
    /**
     * @var string|null $account_country The account_country property
    */
    private ?string $account_country = null;
    
    /**
     * @var string|null $account_name The account_name property
    */
    private ?string $account_name = null;
    
    /**
     * @var array<string>|null $account_tax_ids The account_tax_ids property
    */
    private ?array $account_tax_ids = null;
    
    /**
     * @var array<string, mixed>|null $additionalData Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
    */
    private ?array $additionalData = null;
    
    /**
     * @var int|null $amount_due The amount_due property
    */
    private ?int $amount_due = null;
    
    /**
     * @var int|null $amount_overpaid The amount_overpaid property
    */
    private ?int $amount_overpaid = null;
    
    /**
     * @var int|null $amount_paid The amount_paid property
    */
    private ?int $amount_paid = null;
    
    /**
     * @var int|null $amount_remaining The amount_remaining property
    */
    private ?int $amount_remaining = null;
    
    /**
     * @var int|null $amount_shipping The amount_shipping property
    */
    private ?int $amount_shipping = null;
    
    /**
     * @var string|null $application The application property
    */
    private ?string $application = null;
    
    /**
     * @var int|null $attempt_count The attempt_count property
    */
    private ?int $attempt_count = null;
    
    /**
     * @var bool|null $attempted The attempted property
    */
    private ?bool $attempted = null;
    
    /**
     * @var bool|null $auto_advance The auto_advance property
    */
    private ?bool $auto_advance = null;
    
    /**
     * @var InvoiceAutomaticTax|null $automatic_tax The automatic_tax property
    */
    private ?InvoiceAutomaticTax $automatic_tax = null;
    
    /**
     * @var int|null $automatically_finalizes_at The automatically_finalizes_at property
    */
    private ?int $automatically_finalizes_at = null;
    
    /**
     * @var string|null $billing_reason The billing_reason property
    */
    private ?string $billing_reason = null;
    
    /**
     * @var string|null $collection_method The collection_method property
    */
    private ?string $collection_method = null;
    
    /**
     * @var InvoiceConfirmationSecret|null $confirmation_secret The confirmation_secret property
    */
    private ?InvoiceConfirmationSecret $confirmation_secret = null;
    
    /**
     * @var int|null $created The created property
    */
    private ?int $created = null;
    
    /**
     * @var string|null $currency The currency property
    */
    private ?string $currency = null;
    
    /**
     * @var array<InvoiceCustomField>|null $custom_fields The custom_fields property
    */
    private ?array $custom_fields = null;
    
    /**
     * @var string|null $customer The customer property
    */
    private ?string $customer = null;
    
    /**
     * @var InvoiceAddress|null $customer_address The customer_address property
    */
    private ?InvoiceAddress $customer_address = null;
    
    /**
     * @var string|null $customer_email The customer_email property
    */
    private ?string $customer_email = null;
    
    /**
     * @var string|null $customer_name The customer_name property
    */
    private ?string $customer_name = null;
    
    /**
     * @var string|null $customer_phone The customer_phone property
    */
    private ?string $customer_phone = null;
    
    /**
     * @var InvoiceCustomerShipping|null $customer_shipping The customer_shipping property
    */
    private ?InvoiceCustomerShipping $customer_shipping = null;
    
    /**
     * @var string|null $customer_tax_exempt The customer_tax_exempt property
    */
    private ?string $customer_tax_exempt = null;
    
    /**
     * @var array<InvoiceCustomerTaxId>|null $customer_tax_ids The customer_tax_ids property
    */
    private ?array $customer_tax_ids = null;
    
    /**
     * @var string|null $default_payment_method The default_payment_method property
    */
    private ?string $default_payment_method = null;
    
    /**
     * @var string|null $default_source The default_source property
    */
    private ?string $default_source = null;
    
    /**
     * @var array<InvoiceTaxRate>|null $default_tax_rates The default_tax_rates property
    */
    private ?array $default_tax_rates = null;
    
    /**
     * @var string|null $description The description property
    */
    private ?string $description = null;
    
    /**
     * @var int|null $due_date The due_date property
    */
    private ?int $due_date = null;
    
    /**
     * @var int|null $effective_at The effective_at property
    */
    private ?int $effective_at = null;
    
    /**
     * @var int|null $ending_balance The ending_balance property
    */
    private ?int $ending_balance = null;
    
    /**
     * @var string|null $escapedObject The object property
    */
    private ?string $escapedObject = null;
    
    /**
     * @var string|null $footer The footer property
    */
    private ?string $footer = null;
    
    /**
     * @var InvoiceFromInvoice|null $from_invoice The from_invoice property
    */
    private ?InvoiceFromInvoice $from_invoice = null;
    
    /**
     * @var string|null $hosted_invoice_url The hosted_invoice_url property
    */
    private ?string $hosted_invoice_url = null;
    
    /**
     * @var string|null $id The id property
    */
    private ?string $id = null;
    
    /**
     * @var string|null $invoice_pdf The invoice_pdf property
    */
    private ?string $invoice_pdf = null;
    
    /**
     * @var InvoiceIssuer|null $issuer The issuer property
    */
    private ?InvoiceIssuer $issuer = null;
    
    /**
     * @var string|null $latest_revision The latest_revision property
    */
    private ?string $latest_revision = null;
    
    /**
     * @var InvoiceLineList|null $lines The lines property
    */
    private ?InvoiceLineList $lines = null;
    
    /**
     * @var bool|null $livemode The livemode property
    */
    private ?bool $livemode = null;
    
    /**
     * @var int|null $next_payment_attempt The next_payment_attempt property
    */
    private ?int $next_payment_attempt = null;
    
    /**
     * @var string|null $number The number property
    */
    private ?string $number = null;
    
    /**
     * @var string|null $on_behalf_of The on_behalf_of property
    */
    private ?string $on_behalf_of = null;
    
    /**
     * @var InvoiceParent|null $parent The parent property
    */
    private ?InvoiceParent $parent = null;
    
    /**
     * @var InvoicePaymentSettings|null $payment_settings The payment_settings property
    */
    private ?InvoicePaymentSettings $payment_settings = null;
    
    /**
     * @var InvoicePaymentList|null $payments The payments property
    */
    private ?InvoicePaymentList $payments = null;
    
    /**
     * @var int|null $period_end The period_end property
    */
    private ?int $period_end = null;
    
    /**
     * @var int|null $period_start The period_start property
    */
    private ?int $period_start = null;
    
    /**
     * @var int|null $post_payment_credit_notes_amount The post_payment_credit_notes_amount property
    */
    private ?int $post_payment_credit_notes_amount = null;
    
    /**
     * @var int|null $pre_payment_credit_notes_amount The pre_payment_credit_notes_amount property
    */
    private ?int $pre_payment_credit_notes_amount = null;
    
    /**
     * @var string|null $receipt_number The receipt_number property
    */
    private ?string $receipt_number = null;
    
    /**
     * @var InvoiceRendering|null $rendering The rendering property
    */
    private ?InvoiceRendering $rendering = null;
    
    /**
     * @var InvoiceShippingCost|null $shipping_cost The shipping_cost property
    */
    private ?InvoiceShippingCost $shipping_cost = null;
    
    /**
     * @var InvoiceShippingDetails|null $shipping_details The shipping_details property
    */
    private ?InvoiceShippingDetails $shipping_details = null;
    
    /**
     * @var int|null $starting_balance The starting_balance property
    */
    private ?int $starting_balance = null;
    
    /**
     * @var string|null $statement_descriptor The statement_descriptor property
    */
    private ?string $statement_descriptor = null;
    
    /**
     * @var string|null $status The status property
    */
    private ?string $status = null;
    
    /**
     * @var InvoiceStatusTransitions|null $status_transitions The status_transitions property
    */
    private ?InvoiceStatusTransitions $status_transitions = null;
    
    /**
     * @var int|null $subtotal The subtotal property
    */
    private ?int $subtotal = null;
    
    /**
     * @var int|null $subtotal_excluding_tax The subtotal_excluding_tax property
    */
    private ?int $subtotal_excluding_tax = null;
    
    /**
     * @var string|null $test_clock The test_clock property
    */
    private ?string $test_clock = null;
    
    /**
     * @var InvoiceThresholdReason|null $threshold_reason The threshold_reason property
    */
    private ?InvoiceThresholdReason $threshold_reason = null;
    
    /**
     * @var int|null $total The total property
    */
    private ?int $total = null;
    
    /**
     * @var array<InvoiceTotalDiscountAmount>|null $total_discount_amounts The total_discount_amounts property
    */
    private ?array $total_discount_amounts = null;
    
    /**
     * @var int|null $total_excluding_tax The total_excluding_tax property
    */
    private ?int $total_excluding_tax = null;
    
    /**
     * @var array<InvoiceTotalPretaxCreditAmount>|null $total_pretax_credit_amounts The total_pretax_credit_amounts property
    */
    private ?array $total_pretax_credit_amounts = null;
    
    /**
     * @var array<InvoiceTotalTax>|null $total_taxes The total_taxes property
    */
    private ?array $total_taxes = null;
    
    /**
     * @var int|null $webhooks_delivered_at The webhooks_delivered_at property
    */
    private ?int $webhooks_delivered_at = null;
    
    /**
     * Instantiates a new Invoice and sets the default values.
    */
    public function __construct() {
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return Invoice
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): Invoice {
        return new Invoice();
    }

    /**
     * Gets the account_country property value. The account_country property
     * @return string|null
    */
    public function getAccountCountry(): ?string {
        return $this->account_country;
    }

    /**
     * Gets the account_name property value. The account_name property
     * @return string|null
    */
    public function getAccountName(): ?string {
        return $this->account_name;
    }

    /**
     * Gets the account_tax_ids property value. The account_tax_ids property
     * @return array<string>|null
    */
    public function getAccountTaxIds(): ?array {
        return $this->account_tax_ids;
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        return $this->additionalData;
    }

    /**
     * Gets the amount_due property value. The amount_due property
     * @return int|null
    */
    public function getAmountDue(): ?int {
        return $this->amount_due;
    }

    /**
     * Gets the amount_overpaid property value. The amount_overpaid property
     * @return int|null
    */
    public function getAmountOverpaid(): ?int {
        return $this->amount_overpaid;
    }

    /**
     * Gets the amount_paid property value. The amount_paid property
     * @return int|null
    */
    public function getAmountPaid(): ?int {
        return $this->amount_paid;
    }

    /**
     * Gets the amount_remaining property value. The amount_remaining property
     * @return int|null
    */
    public function getAmountRemaining(): ?int {
        return $this->amount_remaining;
    }

    /**
     * Gets the amount_shipping property value. The amount_shipping property
     * @return int|null
    */
    public function getAmountShipping(): ?int {
        return $this->amount_shipping;
    }

    /**
     * Gets the application property value. The application property
     * @return string|null
    */
    public function getApplication(): ?string {
        return $this->application;
    }

    /**
     * Gets the attempt_count property value. The attempt_count property
     * @return int|null
    */
    public function getAttemptCount(): ?int {
        return $this->attempt_count;
    }

    /**
     * Gets the attempted property value. The attempted property
     * @return bool|null
    */
    public function getAttempted(): ?bool {
        return $this->attempted;
    }

    /**
     * Gets the auto_advance property value. The auto_advance property
     * @return bool|null
    */
    public function getAutoAdvance(): ?bool {
        return $this->auto_advance;
    }

    /**
     * Gets the automatically_finalizes_at property value. The automatically_finalizes_at property
     * @return int|null
    */
    public function getAutomaticallyFinalizesAt(): ?int {
        return $this->automatically_finalizes_at;
    }

    /**
     * Gets the automatic_tax property value. The automatic_tax property
     * @return InvoiceAutomaticTax|null
    */
    public function getAutomaticTax(): ?InvoiceAutomaticTax {
        return $this->automatic_tax;
    }

    /**
     * Gets the billing_reason property value. The billing_reason property
     * @return string|null
    */
    public function getBillingReason(): ?string {
        return $this->billing_reason;
    }

    /**
     * Gets the collection_method property value. The collection_method property
     * @return string|null
    */
    public function getCollectionMethod(): ?string {
        return $this->collection_method;
    }

    /**
     * Gets the confirmation_secret property value. The confirmation_secret property
     * @return InvoiceConfirmationSecret|null
    */
    public function getConfirmationSecret(): ?InvoiceConfirmationSecret {
        return $this->confirmation_secret;
    }

    /**
     * Gets the created property value. The created property
     * @return int|null
    */
    public function getCreated(): ?int {
        return $this->created;
    }

    /**
     * Gets the currency property value. The currency property
     * @return string|null
    */
    public function getCurrency(): ?string {
        return $this->currency;
    }

    /**
     * Gets the customer property value. The customer property
     * @return string|null
    */
    public function getCustomer(): ?string {
        return $this->customer;
    }

    /**
     * Gets the customer_address property value. The customer_address property
     * @return InvoiceAddress|null
    */
    public function getCustomerAddress(): ?InvoiceAddress {
        return $this->customer_address;
    }

    /**
     * Gets the customer_email property value. The customer_email property
     * @return string|null
    */
    public function getCustomerEmail(): ?string {
        return $this->customer_email;
    }

    /**
     * Gets the customer_name property value. The customer_name property
     * @return string|null
    */
    public function getCustomerName(): ?string {
        return $this->customer_name;
    }

    /**
     * Gets the customer_phone property value. The customer_phone property
     * @return string|null
    */
    public function getCustomerPhone(): ?string {
        return $this->customer_phone;
    }

    /**
     * Gets the customer_shipping property value. The customer_shipping property
     * @return InvoiceCustomerShipping|null
    */
    public function getCustomerShipping(): ?InvoiceCustomerShipping {
        return $this->customer_shipping;
    }

    /**
     * Gets the customer_tax_exempt property value. The customer_tax_exempt property
     * @return string|null
    */
    public function getCustomerTaxExempt(): ?string {
        return $this->customer_tax_exempt;
    }

    /**
     * Gets the customer_tax_ids property value. The customer_tax_ids property
     * @return array<InvoiceCustomerTaxId>|null
    */
    public function getCustomerTaxIds(): ?array {
        return $this->customer_tax_ids;
    }

    /**
     * Gets the custom_fields property value. The custom_fields property
     * @return array<InvoiceCustomField>|null
    */
    public function getCustomFields(): ?array {
        return $this->custom_fields;
    }

    /**
     * Gets the default_payment_method property value. The default_payment_method property
     * @return string|null
    */
    public function getDefaultPaymentMethod(): ?string {
        return $this->default_payment_method;
    }

    /**
     * Gets the default_source property value. The default_source property
     * @return string|null
    */
    public function getDefaultSource(): ?string {
        return $this->default_source;
    }

    /**
     * Gets the default_tax_rates property value. The default_tax_rates property
     * @return array<InvoiceTaxRate>|null
    */
    public function getDefaultTaxRates(): ?array {
        return $this->default_tax_rates;
    }

    /**
     * Gets the description property value. The description property
     * @return string|null
    */
    public function getDescription(): ?string {
        return $this->description;
    }

    /**
     * Gets the due_date property value. The due_date property
     * @return int|null
    */
    public function getDueDate(): ?int {
        return $this->due_date;
    }

    /**
     * Gets the effective_at property value. The effective_at property
     * @return int|null
    */
    public function getEffectiveAt(): ?int {
        return $this->effective_at;
    }

    /**
     * Gets the ending_balance property value. The ending_balance property
     * @return int|null
    */
    public function getEndingBalance(): ?int {
        return $this->ending_balance;
    }

    /**
     * Gets the object property value. The object property
     * @return string|null
    */
    public function getEscapedObject(): ?string {
        return $this->escapedObject;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'account_country' => fn(ParseNode $n) => $o->setAccountCountry($n->getStringValue()),
            'account_name' => fn(ParseNode $n) => $o->setAccountName($n->getStringValue()),
            'account_tax_ids' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setAccountTaxIds($val);
            },
            'amount_due' => fn(ParseNode $n) => $o->setAmountDue($n->getIntegerValue()),
            'amount_overpaid' => fn(ParseNode $n) => $o->setAmountOverpaid($n->getIntegerValue()),
            'amount_paid' => fn(ParseNode $n) => $o->setAmountPaid($n->getIntegerValue()),
            'amount_remaining' => fn(ParseNode $n) => $o->setAmountRemaining($n->getIntegerValue()),
            'amount_shipping' => fn(ParseNode $n) => $o->setAmountShipping($n->getIntegerValue()),
            'application' => fn(ParseNode $n) => $o->setApplication($n->getStringValue()),
            'attempt_count' => fn(ParseNode $n) => $o->setAttemptCount($n->getIntegerValue()),
            'attempted' => fn(ParseNode $n) => $o->setAttempted($n->getBooleanValue()),
            'auto_advance' => fn(ParseNode $n) => $o->setAutoAdvance($n->getBooleanValue()),
            'automatic_tax' => fn(ParseNode $n) => $o->setAutomaticTax($n->getObjectValue([InvoiceAutomaticTax::class, 'createFromDiscriminatorValue'])),
            'automatically_finalizes_at' => fn(ParseNode $n) => $o->setAutomaticallyFinalizesAt($n->getIntegerValue()),
            'billing_reason' => fn(ParseNode $n) => $o->setBillingReason($n->getStringValue()),
            'collection_method' => fn(ParseNode $n) => $o->setCollectionMethod($n->getStringValue()),
            'confirmation_secret' => fn(ParseNode $n) => $o->setConfirmationSecret($n->getObjectValue([InvoiceConfirmationSecret::class, 'createFromDiscriminatorValue'])),
            'created' => fn(ParseNode $n) => $o->setCreated($n->getIntegerValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'custom_fields' => fn(ParseNode $n) => $o->setCustomFields($n->getCollectionOfObjectValues([InvoiceCustomField::class, 'createFromDiscriminatorValue'])),
            'customer' => fn(ParseNode $n) => $o->setCustomer($n->getStringValue()),
            'customer_address' => fn(ParseNode $n) => $o->setCustomerAddress($n->getObjectValue([InvoiceAddress::class, 'createFromDiscriminatorValue'])),
            'customer_email' => fn(ParseNode $n) => $o->setCustomerEmail($n->getStringValue()),
            'customer_name' => fn(ParseNode $n) => $o->setCustomerName($n->getStringValue()),
            'customer_phone' => fn(ParseNode $n) => $o->setCustomerPhone($n->getStringValue()),
            'customer_shipping' => fn(ParseNode $n) => $o->setCustomerShipping($n->getObjectValue([InvoiceCustomerShipping::class, 'createFromDiscriminatorValue'])),
            'customer_tax_exempt' => fn(ParseNode $n) => $o->setCustomerTaxExempt($n->getStringValue()),
            'customer_tax_ids' => fn(ParseNode $n) => $o->setCustomerTaxIds($n->getCollectionOfObjectValues([InvoiceCustomerTaxId::class, 'createFromDiscriminatorValue'])),
            'default_payment_method' => fn(ParseNode $n) => $o->setDefaultPaymentMethod($n->getStringValue()),
            'default_source' => fn(ParseNode $n) => $o->setDefaultSource($n->getStringValue()),
            'default_tax_rates' => fn(ParseNode $n) => $o->setDefaultTaxRates($n->getCollectionOfObjectValues([InvoiceTaxRate::class, 'createFromDiscriminatorValue'])),
            'description' => fn(ParseNode $n) => $o->setDescription($n->getStringValue()),
            'due_date' => fn(ParseNode $n) => $o->setDueDate($n->getIntegerValue()),
            'effective_at' => fn(ParseNode $n) => $o->setEffectiveAt($n->getIntegerValue()),
            'ending_balance' => fn(ParseNode $n) => $o->setEndingBalance($n->getIntegerValue()),
            'object' => fn(ParseNode $n) => $o->setEscapedObject($n->getStringValue()),
            'footer' => fn(ParseNode $n) => $o->setFooter($n->getStringValue()),
            'from_invoice' => fn(ParseNode $n) => $o->setFromInvoice($n->getObjectValue([InvoiceFromInvoice::class, 'createFromDiscriminatorValue'])),
            'hosted_invoice_url' => fn(ParseNode $n) => $o->setHostedInvoiceUrl($n->getStringValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'invoice_pdf' => fn(ParseNode $n) => $o->setInvoicePdf($n->getStringValue()),
            'issuer' => fn(ParseNode $n) => $o->setIssuer($n->getObjectValue([InvoiceIssuer::class, 'createFromDiscriminatorValue'])),
            'latest_revision' => fn(ParseNode $n) => $o->setLatestRevision($n->getStringValue()),
            'lines' => fn(ParseNode $n) => $o->setLines($n->getObjectValue([InvoiceLineList::class, 'createFromDiscriminatorValue'])),
            'livemode' => fn(ParseNode $n) => $o->setLivemode($n->getBooleanValue()),
            'next_payment_attempt' => fn(ParseNode $n) => $o->setNextPaymentAttempt($n->getIntegerValue()),
            'number' => fn(ParseNode $n) => $o->setNumber($n->getStringValue()),
            'on_behalf_of' => fn(ParseNode $n) => $o->setOnBehalfOf($n->getStringValue()),
            'parent' => fn(ParseNode $n) => $o->setParent($n->getObjectValue([InvoiceParent::class, 'createFromDiscriminatorValue'])),
            'payment_settings' => fn(ParseNode $n) => $o->setPaymentSettings($n->getObjectValue([InvoicePaymentSettings::class, 'createFromDiscriminatorValue'])),
            'payments' => fn(ParseNode $n) => $o->setPayments($n->getObjectValue([InvoicePaymentList::class, 'createFromDiscriminatorValue'])),
            'period_end' => fn(ParseNode $n) => $o->setPeriodEnd($n->getIntegerValue()),
            'period_start' => fn(ParseNode $n) => $o->setPeriodStart($n->getIntegerValue()),
            'post_payment_credit_notes_amount' => fn(ParseNode $n) => $o->setPostPaymentCreditNotesAmount($n->getIntegerValue()),
            'pre_payment_credit_notes_amount' => fn(ParseNode $n) => $o->setPrePaymentCreditNotesAmount($n->getIntegerValue()),
            'receipt_number' => fn(ParseNode $n) => $o->setReceiptNumber($n->getStringValue()),
            'rendering' => fn(ParseNode $n) => $o->setRendering($n->getObjectValue([InvoiceRendering::class, 'createFromDiscriminatorValue'])),
            'shipping_cost' => fn(ParseNode $n) => $o->setShippingCost($n->getObjectValue([InvoiceShippingCost::class, 'createFromDiscriminatorValue'])),
            'shipping_details' => fn(ParseNode $n) => $o->setShippingDetails($n->getObjectValue([InvoiceShippingDetails::class, 'createFromDiscriminatorValue'])),
            'starting_balance' => fn(ParseNode $n) => $o->setStartingBalance($n->getIntegerValue()),
            'statement_descriptor' => fn(ParseNode $n) => $o->setStatementDescriptor($n->getStringValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getStringValue()),
            'status_transitions' => fn(ParseNode $n) => $o->setStatusTransitions($n->getObjectValue([InvoiceStatusTransitions::class, 'createFromDiscriminatorValue'])),
            'subtotal' => fn(ParseNode $n) => $o->setSubtotal($n->getIntegerValue()),
            'subtotal_excluding_tax' => fn(ParseNode $n) => $o->setSubtotalExcludingTax($n->getIntegerValue()),
            'test_clock' => fn(ParseNode $n) => $o->setTestClock($n->getStringValue()),
            'threshold_reason' => fn(ParseNode $n) => $o->setThresholdReason($n->getObjectValue([InvoiceThresholdReason::class, 'createFromDiscriminatorValue'])),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getIntegerValue()),
            'total_discount_amounts' => fn(ParseNode $n) => $o->setTotalDiscountAmounts($n->getCollectionOfObjectValues([InvoiceTotalDiscountAmount::class, 'createFromDiscriminatorValue'])),
            'total_excluding_tax' => fn(ParseNode $n) => $o->setTotalExcludingTax($n->getIntegerValue()),
            'total_pretax_credit_amounts' => fn(ParseNode $n) => $o->setTotalPretaxCreditAmounts($n->getCollectionOfObjectValues([InvoiceTotalPretaxCreditAmount::class, 'createFromDiscriminatorValue'])),
            'total_taxes' => fn(ParseNode $n) => $o->setTotalTaxes($n->getCollectionOfObjectValues([InvoiceTotalTax::class, 'createFromDiscriminatorValue'])),
            'webhooks_delivered_at' => fn(ParseNode $n) => $o->setWebhooksDeliveredAt($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the footer property value. The footer property
     * @return string|null
    */
    public function getFooter(): ?string {
        return $this->footer;
    }

    /**
     * Gets the from_invoice property value. The from_invoice property
     * @return InvoiceFromInvoice|null
    */
    public function getFromInvoice(): ?InvoiceFromInvoice {
        return $this->from_invoice;
    }

    /**
     * Gets the hosted_invoice_url property value. The hosted_invoice_url property
     * @return string|null
    */
    public function getHostedInvoiceUrl(): ?string {
        return $this->hosted_invoice_url;
    }

    /**
     * Gets the id property value. The id property
     * @return string|null
    */
    public function getId(): ?string {
        return $this->id;
    }

    /**
     * Gets the invoice_pdf property value. The invoice_pdf property
     * @return string|null
    */
    public function getInvoicePdf(): ?string {
        return $this->invoice_pdf;
    }

    /**
     * Gets the issuer property value. The issuer property
     * @return InvoiceIssuer|null
    */
    public function getIssuer(): ?InvoiceIssuer {
        return $this->issuer;
    }

    /**
     * Gets the latest_revision property value. The latest_revision property
     * @return string|null
    */
    public function getLatestRevision(): ?string {
        return $this->latest_revision;
    }

    /**
     * Gets the lines property value. The lines property
     * @return InvoiceLineList|null
    */
    public function getLines(): ?InvoiceLineList {
        return $this->lines;
    }

    /**
     * Gets the livemode property value. The livemode property
     * @return bool|null
    */
    public function getLivemode(): ?bool {
        return $this->livemode;
    }

    /**
     * Gets the next_payment_attempt property value. The next_payment_attempt property
     * @return int|null
    */
    public function getNextPaymentAttempt(): ?int {
        return $this->next_payment_attempt;
    }

    /**
     * Gets the number property value. The number property
     * @return string|null
    */
    public function getNumber(): ?string {
        return $this->number;
    }

    /**
     * Gets the on_behalf_of property value. The on_behalf_of property
     * @return string|null
    */
    public function getOnBehalfOf(): ?string {
        return $this->on_behalf_of;
    }

    /**
     * Gets the parent property value. The parent property
     * @return InvoiceParent|null
    */
    public function getParent(): ?InvoiceParent {
        return $this->parent;
    }

    /**
     * Gets the payments property value. The payments property
     * @return InvoicePaymentList|null
    */
    public function getPayments(): ?InvoicePaymentList {
        return $this->payments;
    }

    /**
     * Gets the payment_settings property value. The payment_settings property
     * @return InvoicePaymentSettings|null
    */
    public function getPaymentSettings(): ?InvoicePaymentSettings {
        return $this->payment_settings;
    }

    /**
     * Gets the period_end property value. The period_end property
     * @return int|null
    */
    public function getPeriodEnd(): ?int {
        return $this->period_end;
    }

    /**
     * Gets the period_start property value. The period_start property
     * @return int|null
    */
    public function getPeriodStart(): ?int {
        return $this->period_start;
    }

    /**
     * Gets the post_payment_credit_notes_amount property value. The post_payment_credit_notes_amount property
     * @return int|null
    */
    public function getPostPaymentCreditNotesAmount(): ?int {
        return $this->post_payment_credit_notes_amount;
    }

    /**
     * Gets the pre_payment_credit_notes_amount property value. The pre_payment_credit_notes_amount property
     * @return int|null
    */
    public function getPrePaymentCreditNotesAmount(): ?int {
        return $this->pre_payment_credit_notes_amount;
    }

    /**
     * Gets the receipt_number property value. The receipt_number property
     * @return string|null
    */
    public function getReceiptNumber(): ?string {
        return $this->receipt_number;
    }

    /**
     * Gets the rendering property value. The rendering property
     * @return InvoiceRendering|null
    */
    public function getRendering(): ?InvoiceRendering {
        return $this->rendering;
    }

    /**
     * Gets the shipping_cost property value. The shipping_cost property
     * @return InvoiceShippingCost|null
    */
    public function getShippingCost(): ?InvoiceShippingCost {
        return $this->shipping_cost;
    }

    /**
     * Gets the shipping_details property value. The shipping_details property
     * @return InvoiceShippingDetails|null
    */
    public function getShippingDetails(): ?InvoiceShippingDetails {
        return $this->shipping_details;
    }

    /**
     * Gets the starting_balance property value. The starting_balance property
     * @return int|null
    */
    public function getStartingBalance(): ?int {
        return $this->starting_balance;
    }

    /**
     * Gets the statement_descriptor property value. The statement_descriptor property
     * @return string|null
    */
    public function getStatementDescriptor(): ?string {
        return $this->statement_descriptor;
    }

    /**
     * Gets the status property value. The status property
     * @return string|null
    */
    public function getStatus(): ?string {
        return $this->status;
    }

    /**
     * Gets the status_transitions property value. The status_transitions property
     * @return InvoiceStatusTransitions|null
    */
    public function getStatusTransitions(): ?InvoiceStatusTransitions {
        return $this->status_transitions;
    }

    /**
     * Gets the subtotal property value. The subtotal property
     * @return int|null
    */
    public function getSubtotal(): ?int {
        return $this->subtotal;
    }

    /**
     * Gets the subtotal_excluding_tax property value. The subtotal_excluding_tax property
     * @return int|null
    */
    public function getSubtotalExcludingTax(): ?int {
        return $this->subtotal_excluding_tax;
    }

    /**
     * Gets the test_clock property value. The test_clock property
     * @return string|null
    */
    public function getTestClock(): ?string {
        return $this->test_clock;
    }

    /**
     * Gets the threshold_reason property value. The threshold_reason property
     * @return InvoiceThresholdReason|null
    */
    public function getThresholdReason(): ?InvoiceThresholdReason {
        return $this->threshold_reason;
    }

    /**
     * Gets the total property value. The total property
     * @return int|null
    */
    public function getTotal(): ?int {
        return $this->total;
    }

    /**
     * Gets the total_discount_amounts property value. The total_discount_amounts property
     * @return array<InvoiceTotalDiscountAmount>|null
    */
    public function getTotalDiscountAmounts(): ?array {
        return $this->total_discount_amounts;
    }

    /**
     * Gets the total_excluding_tax property value. The total_excluding_tax property
     * @return int|null
    */
    public function getTotalExcludingTax(): ?int {
        return $this->total_excluding_tax;
    }

    /**
     * Gets the total_pretax_credit_amounts property value. The total_pretax_credit_amounts property
     * @return array<InvoiceTotalPretaxCreditAmount>|null
    */
    public function getTotalPretaxCreditAmounts(): ?array {
        return $this->total_pretax_credit_amounts;
    }

    /**
     * Gets the total_taxes property value. The total_taxes property
     * @return array<InvoiceTotalTax>|null
    */
    public function getTotalTaxes(): ?array {
        return $this->total_taxes;
    }

    /**
     * Gets the webhooks_delivered_at property value. The webhooks_delivered_at property
     * @return int|null
    */
    public function getWebhooksDeliveredAt(): ?int {
        return $this->webhooks_delivered_at;
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('account_country', $this->getAccountCountry());
        $writer->writeStringValue('account_name', $this->getAccountName());
        $writer->writeCollectionOfPrimitiveValues('account_tax_ids', $this->getAccountTaxIds());
        $writer->writeIntegerValue('amount_due', $this->getAmountDue());
        $writer->writeIntegerValue('amount_overpaid', $this->getAmountOverpaid());
        $writer->writeIntegerValue('amount_paid', $this->getAmountPaid());
        $writer->writeIntegerValue('amount_remaining', $this->getAmountRemaining());
        $writer->writeIntegerValue('amount_shipping', $this->getAmountShipping());
        $writer->writeStringValue('application', $this->getApplication());
        $writer->writeBooleanValue('attempted', $this->getAttempted());
        $writer->writeIntegerValue('attempt_count', $this->getAttemptCount());
        $writer->writeIntegerValue('automatically_finalizes_at', $this->getAutomaticallyFinalizesAt());
        $writer->writeObjectValue('automatic_tax', $this->getAutomaticTax());
        $writer->writeBooleanValue('auto_advance', $this->getAutoAdvance());
        $writer->writeStringValue('billing_reason', $this->getBillingReason());
        $writer->writeStringValue('collection_method', $this->getCollectionMethod());
        $writer->writeObjectValue('confirmation_secret', $this->getConfirmationSecret());
        $writer->writeIntegerValue('created', $this->getCreated());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeStringValue('customer', $this->getCustomer());
        $writer->writeObjectValue('customer_address', $this->getCustomerAddress());
        $writer->writeStringValue('customer_email', $this->getCustomerEmail());
        $writer->writeStringValue('customer_name', $this->getCustomerName());
        $writer->writeStringValue('customer_phone', $this->getCustomerPhone());
        $writer->writeObjectValue('customer_shipping', $this->getCustomerShipping());
        $writer->writeStringValue('customer_tax_exempt', $this->getCustomerTaxExempt());
        $writer->writeCollectionOfObjectValues('customer_tax_ids', $this->getCustomerTaxIds());
        $writer->writeCollectionOfObjectValues('custom_fields', $this->getCustomFields());
        $writer->writeStringValue('default_payment_method', $this->getDefaultPaymentMethod());
        $writer->writeStringValue('default_source', $this->getDefaultSource());
        $writer->writeCollectionOfObjectValues('default_tax_rates', $this->getDefaultTaxRates());
        $writer->writeStringValue('description', $this->getDescription());
        $writer->writeIntegerValue('due_date', $this->getDueDate());
        $writer->writeIntegerValue('effective_at', $this->getEffectiveAt());
        $writer->writeIntegerValue('ending_balance', $this->getEndingBalance());
        $writer->writeStringValue('object', $this->getEscapedObject());
        $writer->writeStringValue('footer', $this->getFooter());
        $writer->writeObjectValue('from_invoice', $this->getFromInvoice());
        $writer->writeStringValue('hosted_invoice_url', $this->getHostedInvoiceUrl());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('invoice_pdf', $this->getInvoicePdf());
        $writer->writeObjectValue('issuer', $this->getIssuer());
        $writer->writeStringValue('latest_revision', $this->getLatestRevision());
        $writer->writeObjectValue('lines', $this->getLines());
        $writer->writeBooleanValue('livemode', $this->getLivemode());
        $writer->writeIntegerValue('next_payment_attempt', $this->getNextPaymentAttempt());
        $writer->writeStringValue('number', $this->getNumber());
        $writer->writeStringValue('on_behalf_of', $this->getOnBehalfOf());
        $writer->writeObjectValue('parent', $this->getParent());
        $writer->writeObjectValue('payments', $this->getPayments());
        $writer->writeObjectValue('payment_settings', $this->getPaymentSettings());
        $writer->writeIntegerValue('period_end', $this->getPeriodEnd());
        $writer->writeIntegerValue('period_start', $this->getPeriodStart());
        $writer->writeIntegerValue('post_payment_credit_notes_amount', $this->getPostPaymentCreditNotesAmount());
        $writer->writeIntegerValue('pre_payment_credit_notes_amount', $this->getPrePaymentCreditNotesAmount());
        $writer->writeStringValue('receipt_number', $this->getReceiptNumber());
        $writer->writeObjectValue('rendering', $this->getRendering());
        $writer->writeObjectValue('shipping_cost', $this->getShippingCost());
        $writer->writeObjectValue('shipping_details', $this->getShippingDetails());
        $writer->writeIntegerValue('starting_balance', $this->getStartingBalance());
        $writer->writeStringValue('statement_descriptor', $this->getStatementDescriptor());
        $writer->writeStringValue('status', $this->getStatus());
        $writer->writeObjectValue('status_transitions', $this->getStatusTransitions());
        $writer->writeIntegerValue('subtotal', $this->getSubtotal());
        $writer->writeIntegerValue('subtotal_excluding_tax', $this->getSubtotalExcludingTax());
        $writer->writeStringValue('test_clock', $this->getTestClock());
        $writer->writeObjectValue('threshold_reason', $this->getThresholdReason());
        $writer->writeIntegerValue('total', $this->getTotal());
        $writer->writeCollectionOfObjectValues('total_discount_amounts', $this->getTotalDiscountAmounts());
        $writer->writeIntegerValue('total_excluding_tax', $this->getTotalExcludingTax());
        $writer->writeCollectionOfObjectValues('total_pretax_credit_amounts', $this->getTotalPretaxCreditAmounts());
        $writer->writeCollectionOfObjectValues('total_taxes', $this->getTotalTaxes());
        $writer->writeIntegerValue('webhooks_delivered_at', $this->getWebhooksDeliveredAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the account_country property value. The account_country property
     * @param string|null $value Value to set for the account_country property.
    */
    public function setAccountCountry(?string $value): void {
        $this->account_country = $value;
    }

    /**
     * Sets the account_name property value. The account_name property
     * @param string|null $value Value to set for the account_name property.
    */
    public function setAccountName(?string $value): void {
        $this->account_name = $value;
    }

    /**
     * Sets the account_tax_ids property value. The account_tax_ids property
     * @param array<string>|null $value Value to set for the account_tax_ids property.
    */
    public function setAccountTaxIds(?array $value): void {
        $this->account_tax_ids = $value;
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->additionalData = $value;
    }

    /**
     * Sets the amount_due property value. The amount_due property
     * @param int|null $value Value to set for the amount_due property.
    */
    public function setAmountDue(?int $value): void {
        $this->amount_due = $value;
    }

    /**
     * Sets the amount_overpaid property value. The amount_overpaid property
     * @param int|null $value Value to set for the amount_overpaid property.
    */
    public function setAmountOverpaid(?int $value): void {
        $this->amount_overpaid = $value;
    }

    /**
     * Sets the amount_paid property value. The amount_paid property
     * @param int|null $value Value to set for the amount_paid property.
    */
    public function setAmountPaid(?int $value): void {
        $this->amount_paid = $value;
    }

    /**
     * Sets the amount_remaining property value. The amount_remaining property
     * @param int|null $value Value to set for the amount_remaining property.
    */
    public function setAmountRemaining(?int $value): void {
        $this->amount_remaining = $value;
    }

    /**
     * Sets the amount_shipping property value. The amount_shipping property
     * @param int|null $value Value to set for the amount_shipping property.
    */
    public function setAmountShipping(?int $value): void {
        $this->amount_shipping = $value;
    }

    /**
     * Sets the application property value. The application property
     * @param string|null $value Value to set for the application property.
    */
    public function setApplication(?string $value): void {
        $this->application = $value;
    }

    /**
     * Sets the attempt_count property value. The attempt_count property
     * @param int|null $value Value to set for the attempt_count property.
    */
    public function setAttemptCount(?int $value): void {
        $this->attempt_count = $value;
    }

    /**
     * Sets the attempted property value. The attempted property
     * @param bool|null $value Value to set for the attempted property.
    */
    public function setAttempted(?bool $value): void {
        $this->attempted = $value;
    }

    /**
     * Sets the auto_advance property value. The auto_advance property
     * @param bool|null $value Value to set for the auto_advance property.
    */
    public function setAutoAdvance(?bool $value): void {
        $this->auto_advance = $value;
    }

    /**
     * Sets the automatically_finalizes_at property value. The automatically_finalizes_at property
     * @param int|null $value Value to set for the automatically_finalizes_at property.
    */
    public function setAutomaticallyFinalizesAt(?int $value): void {
        $this->automatically_finalizes_at = $value;
    }

    /**
     * Sets the automatic_tax property value. The automatic_tax property
     * @param InvoiceAutomaticTax|null $value Value to set for the automatic_tax property.
    */
    public function setAutomaticTax(?InvoiceAutomaticTax $value): void {
        $this->automatic_tax = $value;
    }

    /**
     * Sets the billing_reason property value. The billing_reason property
     * @param string|null $value Value to set for the billing_reason property.
    */
    public function setBillingReason(?string $value): void {
        $this->billing_reason = $value;
    }

    /**
     * Sets the collection_method property value. The collection_method property
     * @param string|null $value Value to set for the collection_method property.
    */
    public function setCollectionMethod(?string $value): void {
        $this->collection_method = $value;
    }

    /**
     * Sets the confirmation_secret property value. The confirmation_secret property
     * @param InvoiceConfirmationSecret|null $value Value to set for the confirmation_secret property.
    */
    public function setConfirmationSecret(?InvoiceConfirmationSecret $value): void {
        $this->confirmation_secret = $value;
    }

    /**
     * Sets the created property value. The created property
     * @param int|null $value Value to set for the created property.
    */
    public function setCreated(?int $value): void {
        $this->created = $value;
    }

    /**
     * Sets the currency property value. The currency property
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->currency = $value;
    }

    /**
     * Sets the customer property value. The customer property
     * @param string|null $value Value to set for the customer property.
    */
    public function setCustomer(?string $value): void {
        $this->customer = $value;
    }

    /**
     * Sets the customer_address property value. The customer_address property
     * @param InvoiceAddress|null $value Value to set for the customer_address property.
    */
    public function setCustomerAddress(?InvoiceAddress $value): void {
        $this->customer_address = $value;
    }

    /**
     * Sets the customer_email property value. The customer_email property
     * @param string|null $value Value to set for the customer_email property.
    */
    public function setCustomerEmail(?string $value): void {
        $this->customer_email = $value;
    }

    /**
     * Sets the customer_name property value. The customer_name property
     * @param string|null $value Value to set for the customer_name property.
    */
    public function setCustomerName(?string $value): void {
        $this->customer_name = $value;
    }

    /**
     * Sets the customer_phone property value. The customer_phone property
     * @param string|null $value Value to set for the customer_phone property.
    */
    public function setCustomerPhone(?string $value): void {
        $this->customer_phone = $value;
    }

    /**
     * Sets the customer_shipping property value. The customer_shipping property
     * @param InvoiceCustomerShipping|null $value Value to set for the customer_shipping property.
    */
    public function setCustomerShipping(?InvoiceCustomerShipping $value): void {
        $this->customer_shipping = $value;
    }

    /**
     * Sets the customer_tax_exempt property value. The customer_tax_exempt property
     * @param string|null $value Value to set for the customer_tax_exempt property.
    */
    public function setCustomerTaxExempt(?string $value): void {
        $this->customer_tax_exempt = $value;
    }

    /**
     * Sets the customer_tax_ids property value. The customer_tax_ids property
     * @param array<InvoiceCustomerTaxId>|null $value Value to set for the customer_tax_ids property.
    */
    public function setCustomerTaxIds(?array $value): void {
        $this->customer_tax_ids = $value;
    }

    /**
     * Sets the custom_fields property value. The custom_fields property
     * @param array<InvoiceCustomField>|null $value Value to set for the custom_fields property.
    */
    public function setCustomFields(?array $value): void {
        $this->custom_fields = $value;
    }

    /**
     * Sets the default_payment_method property value. The default_payment_method property
     * @param string|null $value Value to set for the default_payment_method property.
    */
    public function setDefaultPaymentMethod(?string $value): void {
        $this->default_payment_method = $value;
    }

    /**
     * Sets the default_source property value. The default_source property
     * @param string|null $value Value to set for the default_source property.
    */
    public function setDefaultSource(?string $value): void {
        $this->default_source = $value;
    }

    /**
     * Sets the default_tax_rates property value. The default_tax_rates property
     * @param array<InvoiceTaxRate>|null $value Value to set for the default_tax_rates property.
    */
    public function setDefaultTaxRates(?array $value): void {
        $this->default_tax_rates = $value;
    }

    /**
     * Sets the description property value. The description property
     * @param string|null $value Value to set for the description property.
    */
    public function setDescription(?string $value): void {
        $this->description = $value;
    }

    /**
     * Sets the due_date property value. The due_date property
     * @param int|null $value Value to set for the due_date property.
    */
    public function setDueDate(?int $value): void {
        $this->due_date = $value;
    }

    /**
     * Sets the effective_at property value. The effective_at property
     * @param int|null $value Value to set for the effective_at property.
    */
    public function setEffectiveAt(?int $value): void {
        $this->effective_at = $value;
    }

    /**
     * Sets the ending_balance property value. The ending_balance property
     * @param int|null $value Value to set for the ending_balance property.
    */
    public function setEndingBalance(?int $value): void {
        $this->ending_balance = $value;
    }

    /**
     * Sets the object property value. The object property
     * @param string|null $value Value to set for the object property.
    */
    public function setEscapedObject(?string $value): void {
        $this->escapedObject = $value;
    }

    /**
     * Sets the footer property value. The footer property
     * @param string|null $value Value to set for the footer property.
    */
    public function setFooter(?string $value): void {
        $this->footer = $value;
    }

    /**
     * Sets the from_invoice property value. The from_invoice property
     * @param InvoiceFromInvoice|null $value Value to set for the from_invoice property.
    */
    public function setFromInvoice(?InvoiceFromInvoice $value): void {
        $this->from_invoice = $value;
    }

    /**
     * Sets the hosted_invoice_url property value. The hosted_invoice_url property
     * @param string|null $value Value to set for the hosted_invoice_url property.
    */
    public function setHostedInvoiceUrl(?string $value): void {
        $this->hosted_invoice_url = $value;
    }

    /**
     * Sets the id property value. The id property
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->id = $value;
    }

    /**
     * Sets the invoice_pdf property value. The invoice_pdf property
     * @param string|null $value Value to set for the invoice_pdf property.
    */
    public function setInvoicePdf(?string $value): void {
        $this->invoice_pdf = $value;
    }

    /**
     * Sets the issuer property value. The issuer property
     * @param InvoiceIssuer|null $value Value to set for the issuer property.
    */
    public function setIssuer(?InvoiceIssuer $value): void {
        $this->issuer = $value;
    }

    /**
     * Sets the latest_revision property value. The latest_revision property
     * @param string|null $value Value to set for the latest_revision property.
    */
    public function setLatestRevision(?string $value): void {
        $this->latest_revision = $value;
    }

    /**
     * Sets the lines property value. The lines property
     * @param InvoiceLineList|null $value Value to set for the lines property.
    */
    public function setLines(?InvoiceLineList $value): void {
        $this->lines = $value;
    }

    /**
     * Sets the livemode property value. The livemode property
     * @param bool|null $value Value to set for the livemode property.
    */
    public function setLivemode(?bool $value): void {
        $this->livemode = $value;
    }

    /**
     * Sets the next_payment_attempt property value. The next_payment_attempt property
     * @param int|null $value Value to set for the next_payment_attempt property.
    */
    public function setNextPaymentAttempt(?int $value): void {
        $this->next_payment_attempt = $value;
    }

    /**
     * Sets the number property value. The number property
     * @param string|null $value Value to set for the number property.
    */
    public function setNumber(?string $value): void {
        $this->number = $value;
    }

    /**
     * Sets the on_behalf_of property value. The on_behalf_of property
     * @param string|null $value Value to set for the on_behalf_of property.
    */
    public function setOnBehalfOf(?string $value): void {
        $this->on_behalf_of = $value;
    }

    /**
     * Sets the parent property value. The parent property
     * @param InvoiceParent|null $value Value to set for the parent property.
    */
    public function setParent(?InvoiceParent $value): void {
        $this->parent = $value;
    }

    /**
     * Sets the payments property value. The payments property
     * @param InvoicePaymentList|null $value Value to set for the payments property.
    */
    public function setPayments(?InvoicePaymentList $value): void {
        $this->payments = $value;
    }

    /**
     * Sets the payment_settings property value. The payment_settings property
     * @param InvoicePaymentSettings|null $value Value to set for the payment_settings property.
    */
    public function setPaymentSettings(?InvoicePaymentSettings $value): void {
        $this->payment_settings = $value;
    }

    /**
     * Sets the period_end property value. The period_end property
     * @param int|null $value Value to set for the period_end property.
    */
    public function setPeriodEnd(?int $value): void {
        $this->period_end = $value;
    }

    /**
     * Sets the period_start property value. The period_start property
     * @param int|null $value Value to set for the period_start property.
    */
    public function setPeriodStart(?int $value): void {
        $this->period_start = $value;
    }

    /**
     * Sets the post_payment_credit_notes_amount property value. The post_payment_credit_notes_amount property
     * @param int|null $value Value to set for the post_payment_credit_notes_amount property.
    */
    public function setPostPaymentCreditNotesAmount(?int $value): void {
        $this->post_payment_credit_notes_amount = $value;
    }

    /**
     * Sets the pre_payment_credit_notes_amount property value. The pre_payment_credit_notes_amount property
     * @param int|null $value Value to set for the pre_payment_credit_notes_amount property.
    */
    public function setPrePaymentCreditNotesAmount(?int $value): void {
        $this->pre_payment_credit_notes_amount = $value;
    }

    /**
     * Sets the receipt_number property value. The receipt_number property
     * @param string|null $value Value to set for the receipt_number property.
    */
    public function setReceiptNumber(?string $value): void {
        $this->receipt_number = $value;
    }

    /**
     * Sets the rendering property value. The rendering property
     * @param InvoiceRendering|null $value Value to set for the rendering property.
    */
    public function setRendering(?InvoiceRendering $value): void {
        $this->rendering = $value;
    }

    /**
     * Sets the shipping_cost property value. The shipping_cost property
     * @param InvoiceShippingCost|null $value Value to set for the shipping_cost property.
    */
    public function setShippingCost(?InvoiceShippingCost $value): void {
        $this->shipping_cost = $value;
    }

    /**
     * Sets the shipping_details property value. The shipping_details property
     * @param InvoiceShippingDetails|null $value Value to set for the shipping_details property.
    */
    public function setShippingDetails(?InvoiceShippingDetails $value): void {
        $this->shipping_details = $value;
    }

    /**
     * Sets the starting_balance property value. The starting_balance property
     * @param int|null $value Value to set for the starting_balance property.
    */
    public function setStartingBalance(?int $value): void {
        $this->starting_balance = $value;
    }

    /**
     * Sets the statement_descriptor property value. The statement_descriptor property
     * @param string|null $value Value to set for the statement_descriptor property.
    */
    public function setStatementDescriptor(?string $value): void {
        $this->statement_descriptor = $value;
    }

    /**
     * Sets the status property value. The status property
     * @param string|null $value Value to set for the status property.
    */
    public function setStatus(?string $value): void {
        $this->status = $value;
    }

    /**
     * Sets the status_transitions property value. The status_transitions property
     * @param InvoiceStatusTransitions|null $value Value to set for the status_transitions property.
    */
    public function setStatusTransitions(?InvoiceStatusTransitions $value): void {
        $this->status_transitions = $value;
    }

    /**
     * Sets the subtotal property value. The subtotal property
     * @param int|null $value Value to set for the subtotal property.
    */
    public function setSubtotal(?int $value): void {
        $this->subtotal = $value;
    }

    /**
     * Sets the subtotal_excluding_tax property value. The subtotal_excluding_tax property
     * @param int|null $value Value to set for the subtotal_excluding_tax property.
    */
    public function setSubtotalExcludingTax(?int $value): void {
        $this->subtotal_excluding_tax = $value;
    }

    /**
     * Sets the test_clock property value. The test_clock property
     * @param string|null $value Value to set for the test_clock property.
    */
    public function setTestClock(?string $value): void {
        $this->test_clock = $value;
    }

    /**
     * Sets the threshold_reason property value. The threshold_reason property
     * @param InvoiceThresholdReason|null $value Value to set for the threshold_reason property.
    */
    public function setThresholdReason(?InvoiceThresholdReason $value): void {
        $this->threshold_reason = $value;
    }

    /**
     * Sets the total property value. The total property
     * @param int|null $value Value to set for the total property.
    */
    public function setTotal(?int $value): void {
        $this->total = $value;
    }

    /**
     * Sets the total_discount_amounts property value. The total_discount_amounts property
     * @param array<InvoiceTotalDiscountAmount>|null $value Value to set for the total_discount_amounts property.
    */
    public function setTotalDiscountAmounts(?array $value): void {
        $this->total_discount_amounts = $value;
    }

    /**
     * Sets the total_excluding_tax property value. The total_excluding_tax property
     * @param int|null $value Value to set for the total_excluding_tax property.
    */
    public function setTotalExcludingTax(?int $value): void {
        $this->total_excluding_tax = $value;
    }

    /**
     * Sets the total_pretax_credit_amounts property value. The total_pretax_credit_amounts property
     * @param array<InvoiceTotalPretaxCreditAmount>|null $value Value to set for the total_pretax_credit_amounts property.
    */
    public function setTotalPretaxCreditAmounts(?array $value): void {
        $this->total_pretax_credit_amounts = $value;
    }

    /**
     * Sets the total_taxes property value. The total_taxes property
     * @param array<InvoiceTotalTax>|null $value Value to set for the total_taxes property.
    */
    public function setTotalTaxes(?array $value): void {
        $this->total_taxes = $value;
    }

    /**
     * Sets the webhooks_delivered_at property value. The webhooks_delivered_at property
     * @param int|null $value Value to set for the webhooks_delivered_at property.
    */
    public function setWebhooksDeliveredAt(?int $value): void {
        $this->webhooks_delivered_at = $value;
    }

}
