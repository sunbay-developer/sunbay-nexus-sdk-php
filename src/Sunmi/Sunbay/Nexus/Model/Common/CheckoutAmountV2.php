<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Online checkout amount for the v2 APIs (create session, refund). All amounts are in cents.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CheckoutAmountV2
{
    public function __construct(
        ?int $orderAmount = null,
        ?string $priceCurrency = null,
        ?int $surchargeAmount = null,
        ?int $taxAmount = null,
        ?int $tipAmount = null,
        ?int $transAmount = null
    ) {
        if ($orderAmount !== null) $this->setOrderAmount($orderAmount);
        if ($priceCurrency !== null) $this->setPriceCurrency($priceCurrency);
        if ($surchargeAmount !== null) $this->setSurchargeAmount($surchargeAmount);
        if ($taxAmount !== null) $this->setTaxAmount($taxAmount);
        if ($tipAmount !== null) $this->setTipAmount($tipAmount);
        if ($transAmount !== null) $this->setTransAmount($transAmount);
    }

    /** Order amount in cents */
    private ?int $orderAmount = null;
    /** Currency code, e.g. USD */
    private ?string $priceCurrency = null;
    /** Surcharge amount in cents */
    private ?int $surchargeAmount = null;
    /** Tax amount in cents */
    private ?int $taxAmount = null;
    /** Tip amount in cents */
    private ?int $tipAmount = null;
    /** Total transaction amount in cents */
    private ?int $transAmount = null;

    public function getOrderAmount(): ?int { return $this->orderAmount; }
    public function setOrderAmount(?int $orderAmount): self { $this->orderAmount = $orderAmount; return $this; }

    public function getPriceCurrency(): ?string { return $this->priceCurrency; }
    public function setPriceCurrency(?string $priceCurrency): self { $this->priceCurrency = $priceCurrency; return $this; }

    public function getSurchargeAmount(): ?int { return $this->surchargeAmount; }
    public function setSurchargeAmount(?int $surchargeAmount): self { $this->surchargeAmount = $surchargeAmount; return $this; }

    public function getTaxAmount(): ?int { return $this->taxAmount; }
    public function setTaxAmount(?int $taxAmount): self { $this->taxAmount = $taxAmount; return $this; }

    public function getTipAmount(): ?int { return $this->tipAmount; }
    public function setTipAmount(?int $tipAmount): self { $this->tipAmount = $tipAmount; return $this; }

    public function getTransAmount(): ?int { return $this->transAmount; }
    public function setTransAmount(?int $transAmount): self { $this->transAmount = $transAmount; return $this; }
}
