<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Currency and transaction amount used by the v2 query-session response (amount in cents).
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CheckoutAmountBriefV2
{
    public function __construct(
        ?string $priceCurrency = null,
        ?int $transAmount = null
    ) {
        if ($priceCurrency !== null) $this->setPriceCurrency($priceCurrency);
        if ($transAmount !== null) $this->setTransAmount($transAmount);
    }

    /** Currency code, e.g. USD */
    private ?string $priceCurrency = null;
    /** Transaction amount in cents */
    private ?int $transAmount = null;

    public function getPriceCurrency(): ?string { return $this->priceCurrency; }
    public function setPriceCurrency(?string $priceCurrency): self { $this->priceCurrency = $priceCurrency; return $this; }

    public function getTransAmount(): ?int { return $this->transAmount; }
    public function setTransAmount(?int $transAmount): self { $this->transAmount = $transAmount; return $this; }
}
