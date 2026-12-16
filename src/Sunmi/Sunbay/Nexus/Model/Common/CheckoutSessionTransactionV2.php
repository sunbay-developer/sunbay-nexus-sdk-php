<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Transaction information in the v2 query-session response.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CheckoutSessionTransactionV2
{
    public function __construct(
        ?CheckoutAmountBriefV2 $amount = null,
        ?string $completeTime = null,
        ?string $maskedPan = null,
        ?string $paymentMethod = null,
        ?string $tokenId = null,
        ?string $transactionId = null,
        ?string $transactionRequestId = null
    ) {
        if ($amount !== null) $this->setAmount($amount);
        if ($completeTime !== null) $this->setCompleteTime($completeTime);
        if ($maskedPan !== null) $this->setMaskedPan($maskedPan);
        if ($paymentMethod !== null) $this->setPaymentMethod($paymentMethod);
        if ($tokenId !== null) $this->setTokenId($tokenId);
        if ($transactionId !== null) $this->setTransactionId($transactionId);
        if ($transactionRequestId !== null) $this->setTransactionRequestId($transactionRequestId);
    }

    private ?CheckoutAmountBriefV2 $amount = null;
    private ?string $completeTime = null;
    private ?string $maskedPan = null;
    private ?string $paymentMethod = null;
    private ?string $tokenId = null;
    private ?string $transactionId = null;
    private ?string $transactionRequestId = null;

    public function getAmount(): ?CheckoutAmountBriefV2 { return $this->amount; }
    public function setAmount(?CheckoutAmountBriefV2 $amount): self { $this->amount = $amount; return $this; }

    public function getCompleteTime(): ?string { return $this->completeTime; }
    public function setCompleteTime(?string $completeTime): self { $this->completeTime = $completeTime; return $this; }

    public function getMaskedPan(): ?string { return $this->maskedPan; }
    public function setMaskedPan(?string $maskedPan): self { $this->maskedPan = $maskedPan; return $this; }

    public function getPaymentMethod(): ?string { return $this->paymentMethod; }
    public function setPaymentMethod(?string $paymentMethod): self { $this->paymentMethod = $paymentMethod; return $this; }

    public function getTokenId(): ?string { return $this->tokenId; }
    public function setTokenId(?string $tokenId): self { $this->tokenId = $tokenId; return $this; }

    public function getTransactionId(): ?string { return $this->transactionId; }
    public function setTransactionId(?string $transactionId): self { $this->transactionId = $transactionId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }
}
