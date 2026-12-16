<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutAmountBriefV2;
use Sunmi\Sunbay\Nexus\Model\Common\CheckoutSessionTransactionV2;
use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Response for POST /v2/checkout/session/query.
 * sessionStatus: ACTIVE, PROCESSING, COMPLETED, EXPIRED, INACTIVE.
 * orderStatus: U, P, S, F, C.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class QueryCheckoutSessionV2Response extends BaseResponse
{
    private ?string $sessionId = null;
    private ?string $sessionStatus = null;
    private ?string $orderStatus = null;
    private ?string $referenceOrderId = null;
    private ?string $timeExpire = null;
    private ?CheckoutAmountBriefV2 $amount = null;
    private ?CheckoutSessionTransactionV2 $transaction = null;

    public function getSessionId(): ?string { return $this->sessionId; }
    public function setSessionId(?string $sessionId): self { $this->sessionId = $sessionId; return $this; }

    public function getSessionStatus(): ?string { return $this->sessionStatus; }
    public function setSessionStatus(?string $sessionStatus): self { $this->sessionStatus = $sessionStatus; return $this; }

    public function getOrderStatus(): ?string { return $this->orderStatus; }
    public function setOrderStatus(?string $orderStatus): self { $this->orderStatus = $orderStatus; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getTimeExpire(): ?string { return $this->timeExpire; }
    public function setTimeExpire(?string $timeExpire): self { $this->timeExpire = $timeExpire; return $this; }

    public function getAmount(): ?CheckoutAmountBriefV2 { return $this->amount; }
    public function setAmount(?CheckoutAmountBriefV2 $amount): self { $this->amount = $amount; return $this; }

    public function getTransaction(): ?CheckoutSessionTransactionV2 { return $this->transaction; }
    public function setTransaction(?CheckoutSessionTransactionV2 $transaction): self { $this->transaction = $transaction; return $this; }
}
