<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * A single transaction record returned in the list transactions response.
 *
 * @since 2026-10-14
 */
class TransactionRecord
{
    /** SUNBAY Nexus transaction ID */
    private ?string $transactionId = null;
    /** Transaction request ID */
    private ?string $transactionRequestId = null;
    /** Merchant business order number. Only present for sale / auth / forced auth etc. */
    private ?string $referenceOrderId = null;
    /** Transaction status: INITIAL / PROCESSING / SUCCESS / FAIL / CLOSED */
    private ?string $transactionStatus = null;
    /**
     * Related transaction status, indicates lifecycle changes caused by subsequent transactions.
     * Possible values: VOIDED / INCREMENTAL / REFUNDED / CAPTURE / PART_REFUNDED
     */
    private ?string $relatedTransactionStatus = null;
    /** Transaction type: SALE / AUTH / FORCED_AUTH / INCREMENTAL / POST_AUTH / VOID / REFUND */
    private ?string $transactionType = null;
    /** Amount details */
    private ?Amount $amount = null;
    /** Transaction creation time, ISO 8601 with timezone */
    private ?string $createTime = null;
    /** Transaction completion time, ISO 8601 with timezone */
    private ?string $completeTime = null;
    /** Masked card number (first 6 digits + ****** + last 4 digits) */
    private ?string $maskedPan = null;
    /** Card network type: CREDIT / DEBIT / EBT / EGC / UNKNOWN */
    private ?string $cardNetworkType = null;
    /** Payment method ID */
    private ?string $paymentMethodId = null;
    /** Sub payment method ID */
    private ?string $subPaymentMethodId = null;
    /** Batch number */
    private ?string $batchNo = null;
    /** Batch settlement status: N (no batch needed) / U (waiting for batch close) / C (batch closed) */
    private ?string $transactionBatchStatus = null;
    /** Voucher number */
    private ?string $voucherNo = null;
    /** System trace audit number */
    private ?string $stan = null;
    /** Retrieval reference number */
    private ?string $rrn = null;
    /** Authorization code */
    private ?string $authCode = null;
    /** Entry mode: MANUAL / SWIPE / FALLBACK_SWIPE / CONTACT / CONTACTLESS */
    private ?string $entryMode = null;
    /** Authentication method: NOT_AUTHENTICATED / PIN / OFFLINE_PIN / BY_PASS / SIGNATURE */
    private ?string $authenticationMethod = null;
    /** Transaction result code */
    private ?string $transactionResultCode = null;
    /** Transaction result message */
    private ?string $transactionResultMsg = null;
    /** Terminal serial number */
    private ?string $terminalSn = null;
    /** Payment description */
    private ?string $description = null;
    /** Additional data, returned as-is */
    private ?string $attach = null;

    public function getTransactionId(): ?string { return $this->transactionId; }
    public function setTransactionId(?string $transactionId): self { $this->transactionId = $transactionId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getTransactionStatus(): ?string { return $this->transactionStatus; }
    public function setTransactionStatus(?string $transactionStatus): self { $this->transactionStatus = $transactionStatus; return $this; }

    public function getRelatedTransactionStatus(): ?string { return $this->relatedTransactionStatus; }
    public function setRelatedTransactionStatus(?string $relatedTransactionStatus): self { $this->relatedTransactionStatus = $relatedTransactionStatus; return $this; }

    public function getTransactionType(): ?string { return $this->transactionType; }
    public function setTransactionType(?string $transactionType): self { $this->transactionType = $transactionType; return $this; }

    public function getAmount(): ?Amount { return $this->amount; }
    public function setAmount(?Amount $amount): self { $this->amount = $amount; return $this; }

    public function getCreateTime(): ?string { return $this->createTime; }
    public function setCreateTime(?string $createTime): self { $this->createTime = $createTime; return $this; }

    public function getCompleteTime(): ?string { return $this->completeTime; }
    public function setCompleteTime(?string $completeTime): self { $this->completeTime = $completeTime; return $this; }

    public function getMaskedPan(): ?string { return $this->maskedPan; }
    public function setMaskedPan(?string $maskedPan): self { $this->maskedPan = $maskedPan; return $this; }

    public function getCardNetworkType(): ?string { return $this->cardNetworkType; }
    public function setCardNetworkType(?string $cardNetworkType): self { $this->cardNetworkType = $cardNetworkType; return $this; }

    public function getPaymentMethodId(): ?string { return $this->paymentMethodId; }
    public function setPaymentMethodId(?string $paymentMethodId): self { $this->paymentMethodId = $paymentMethodId; return $this; }

    public function getSubPaymentMethodId(): ?string { return $this->subPaymentMethodId; }
    public function setSubPaymentMethodId(?string $subPaymentMethodId): self { $this->subPaymentMethodId = $subPaymentMethodId; return $this; }

    public function getBatchNo(): ?string { return $this->batchNo; }
    public function setBatchNo(?string $batchNo): self { $this->batchNo = $batchNo; return $this; }

    public function getTransactionBatchStatus(): ?string { return $this->transactionBatchStatus; }
    public function setTransactionBatchStatus(?string $transactionBatchStatus): self { $this->transactionBatchStatus = $transactionBatchStatus; return $this; }

    public function getVoucherNo(): ?string { return $this->voucherNo; }
    public function setVoucherNo(?string $voucherNo): self { $this->voucherNo = $voucherNo; return $this; }

    public function getStan(): ?string { return $this->stan; }
    public function setStan(?string $stan): self { $this->stan = $stan; return $this; }

    public function getRrn(): ?string { return $this->rrn; }
    public function setRrn(?string $rrn): self { $this->rrn = $rrn; return $this; }

    public function getAuthCode(): ?string { return $this->authCode; }
    public function setAuthCode(?string $authCode): self { $this->authCode = $authCode; return $this; }

    public function getEntryMode(): ?string { return $this->entryMode; }
    public function setEntryMode(?string $entryMode): self { $this->entryMode = $entryMode; return $this; }

    public function getAuthenticationMethod(): ?string { return $this->authenticationMethod; }
    public function setAuthenticationMethod(?string $authenticationMethod): self { $this->authenticationMethod = $authenticationMethod; return $this; }

    public function getTransactionResultCode(): ?string { return $this->transactionResultCode; }
    public function setTransactionResultCode(?string $transactionResultCode): self { $this->transactionResultCode = $transactionResultCode; return $this; }

    public function getTransactionResultMsg(): ?string { return $this->transactionResultMsg; }
    public function setTransactionResultMsg(?string $transactionResultMsg): self { $this->transactionResultMsg = $transactionResultMsg; return $this; }

    public function getTerminalSn(): ?string { return $this->terminalSn; }
    public function setTerminalSn(?string $terminalSn): self { $this->terminalSn = $terminalSn; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    public function getAttach(): ?string { return $this->attach; }
    public function setAttach(?string $attach): self { $this->attach = $attach; return $this; }
}
