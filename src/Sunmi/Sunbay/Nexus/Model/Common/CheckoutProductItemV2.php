<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Line item for the v2 checkout productList.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CheckoutProductItemV2
{
    public function __construct(
        ?string $name = null,
        ?int $quantity = null,
        ?int $unitPrice = null
    ) {
        if ($name !== null) $this->setName($name);
        if ($quantity !== null) $this->setQuantity($quantity);
        if ($unitPrice !== null) $this->setUnitPrice($unitPrice);
    }

    private ?string $name = null;
    private ?int $quantity = null;
    /** Unit price in cents */
    private ?int $unitPrice = null;

    public function getName(): ?string { return $this->name; }
    public function setName(?string $name): self { $this->name = $name; return $this; }

    public function getQuantity(): ?int { return $this->quantity; }
    public function setQuantity(?int $quantity): self { $this->quantity = $quantity; return $this; }

    public function getUnitPrice(): ?int { return $this->unitPrice; }
    public function setUnitPrice(?int $unitPrice): self { $this->unitPrice = $unitPrice; return $this; }
}
