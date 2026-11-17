<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Next step the customer must take for online direct payment (POST /v1/checkout/sale),
 * e.g. a 3DS redirect. Returned only when an action is required.
 *
 * @author andy.li, kiro
 * @since 2026-11-17
 */
class CheckoutAction
{
    /** Action type: REDIRECT / QR_CODE */
    private ?string $type = null;
    /** URL to redirect the customer to (for type REDIRECT) */
    private ?string $redirectUrl = null;

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getRedirectUrl(): ?string
    {
        return $this->redirectUrl;
    }

    public function setRedirectUrl(?string $redirectUrl): self
    {
        $this->redirectUrl = $redirectUrl;
        return $this;
    }
}
