<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Online checkout request amount (POST /v1/checkout/create-session, POST /v1/checkout/sale).
 * Supports: orderAmount, tipAmount, taxAmount, surchargeAmount, totalAmount, priceCurrency.
 * Dedicated class because the checkout contract has totalAmount and no cashbackAmount,
 * which is the opposite of the semi-integration SaleAmount.
 * All amount fields are in cents (e.g., 10000 = $100.00)
 *
 * @author andy.li, kiro
 * @since 2026-11-17
 */
class CheckoutAmount
{
    public function __construct(
        ?int $orderAmount = null,
        ?int $tipAmount = null,
        ?int $taxAmount = null,
        ?int $surchargeAmount = null,
        ?int $totalAmount = null,
        ?string $priceCurrency = null
    ) {
        if ($orderAmount !== null) $this->setOrderAmount($orderAmount);
        if ($tipAmount !== null) $this->setTipAmount($tipAmount);
        if ($taxAmount !== null) $this->setTaxAmount($taxAmount);
        if ($surchargeAmount !== null) $this->setSurchargeAmount($surchargeAmount);
        if ($totalAmount !== null) $this->setTotalAmount($totalAmount);
        if ($priceCurrency !== null) $this->setPriceCurrency($priceCurrency);
    }

    /** Order amount in cents (required, e.g., 10000 = $100.00) */
    private ?int $orderAmount = null;

    /** Tip amount in cents (optional) */
    private ?int $tipAmount = null;

    /** Tax amount in cents (optional) */
    private ?int $taxAmount = null;

    /** Surcharge amount in cents (optional) */
    private ?int $surchargeAmount = null;

    /** Total amount in cents (optional) */
    private ?int $totalAmount = null;

    /** Currency code, e.g. USD (required) */
    private ?string $priceCurrency = null;

    public function getOrderAmount(): ?int
    {
        return $this->orderAmount;
    }

    public function setOrderAmount(?int $orderAmount): self
    {
        $this->orderAmount = $orderAmount;
        return $this;
    }

    public function getTipAmount(): ?int
    {
        return $this->tipAmount;
    }

    public function setTipAmount(?int $tipAmount): self
    {
        $this->tipAmount = $tipAmount;
        return $this;
    }

    public function getTaxAmount(): ?int
    {
        return $this->taxAmount;
    }

    public function setTaxAmount(?int $taxAmount): self
    {
        $this->taxAmount = $taxAmount;
        return $this;
    }

    public function getSurchargeAmount(): ?int
    {
        return $this->surchargeAmount;
    }

    public function setSurchargeAmount(?int $surchargeAmount): self
    {
        $this->surchargeAmount = $surchargeAmount;
        return $this;
    }

    public function getTotalAmount(): ?int
    {
        return $this->totalAmount;
    }

    public function setTotalAmount(?int $totalAmount): self
    {
        $this->totalAmount = $totalAmount;
        return $this;
    }

    public function getPriceCurrency(): ?string
    {
        return $this->priceCurrency;
    }

    public function setPriceCurrency(?string $priceCurrency): self
    {
        $this->priceCurrency = $priceCurrency;
        return $this;
    }

    public static function builder(): CheckoutAmountBuilder
    {
        return new CheckoutAmountBuilder();
    }
}

class CheckoutAmountBuilder
{
    private CheckoutAmount $checkoutAmount;

    public function __construct()
    {
        $this->checkoutAmount = new CheckoutAmount();
    }

    public function orderAmount(?int $orderAmount): self
    {
        $this->checkoutAmount->setOrderAmount($orderAmount);
        return $this;
    }

    public function tipAmount(?int $tipAmount): self
    {
        $this->checkoutAmount->setTipAmount($tipAmount);
        return $this;
    }

    public function taxAmount(?int $taxAmount): self
    {
        $this->checkoutAmount->setTaxAmount($taxAmount);
        return $this;
    }

    public function surchargeAmount(?int $surchargeAmount): self
    {
        $this->checkoutAmount->setSurchargeAmount($surchargeAmount);
        return $this;
    }

    public function totalAmount(?int $totalAmount): self
    {
        $this->checkoutAmount->setTotalAmount($totalAmount);
        return $this;
    }

    public function priceCurrency(?string $priceCurrency): self
    {
        $this->checkoutAmount->setPriceCurrency($priceCurrency);
        return $this;
    }

    public function build(): CheckoutAmount
    {
        return $this->checkoutAmount;
    }
}
