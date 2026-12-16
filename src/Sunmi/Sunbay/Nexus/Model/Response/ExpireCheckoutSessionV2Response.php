<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Response for POST /v2/checkout/session/expire.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class ExpireCheckoutSessionV2Response extends BaseResponse
{
    private ?string $sessionId = null;
    private ?string $sessionStatus = null;
    private ?string $timeExpire = null;
    private ?string $transactionId = null;

    public function getSessionId(): ?string { return $this->sessionId; }
    public function setSessionId(?string $sessionId): self { $this->sessionId = $sessionId; return $this; }

    public function getSessionStatus(): ?string { return $this->sessionStatus; }
    public function setSessionStatus(?string $sessionStatus): self { $this->sessionStatus = $sessionStatus; return $this; }

    public function getTimeExpire(): ?string { return $this->timeExpire; }
    public function setTimeExpire(?string $timeExpire): self { $this->timeExpire = $timeExpire; return $this; }

    public function getTransactionId(): ?string { return $this->transactionId; }
    public function setTransactionId(?string $transactionId): self { $this->transactionId = $transactionId; return $this; }
}
