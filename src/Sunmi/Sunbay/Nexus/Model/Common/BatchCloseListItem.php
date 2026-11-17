<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Batch close list item information
 *
 * Represents a single closed (settled) batch record.
 *
 * @since 2026-09-01
 */
class BatchCloseListItem
{
    public function __construct(
        ?string $batchNo = null,
        ?string $batchStatus = null,
        ?string $batchTime = null,
        ?int $totalCount = null,
        ?int $netAmount = null,
        ?string $priceCurrency = null,
        ?string $channelCode = null,
        ?string $terminalSn = null,
        ?string $mid = null,
        ?string $tid = null
    ) {
        if ($batchNo !== null) $this->setBatchNo($batchNo);
        if ($batchStatus !== null) $this->setBatchStatus($batchStatus);
        if ($batchTime !== null) $this->setBatchTime($batchTime);
        if ($totalCount !== null) $this->setTotalCount($totalCount);
        if ($netAmount !== null) $this->setNetAmount($netAmount);
        if ($priceCurrency !== null) $this->setPriceCurrency($priceCurrency);
        if ($channelCode !== null) $this->setChannelCode($channelCode);
        if ($terminalSn !== null) $this->setTerminalSn($terminalSn);
        if ($mid !== null) $this->setMid($mid);
        if ($tid !== null) $this->setTid($tid);
    }

    /** Batch number */
    private ?string $batchNo = null;
    /** Batch status: S - Success */
    private ?string $batchStatus = null;
    /** Batch close time, ISO 8601 format */
    private ?string $batchTime = null;
    /** Total number of transactions in the batch */
    private ?int $totalCount = null;
    /** Total net amount, using minor units (ISO 4217 decimal places) */
    private ?int $netAmount = null;
    /** Transaction currency (ISO 4217, e.g. USD, CNY) */
    private ?string $priceCurrency = null;
    /** Payment channel code */
    private ?string $channelCode = null;
    /** Terminal serial number */
    private ?string $terminalSn = null;
    /** Merchant Identification number (MID) assigned by the payment processor */
    private ?string $mid = null;
    /** Terminal Identification number (TID) assigned by the payment processor */
    private ?string $tid = null;
    /** Number of SALE transactions */
    private ?int $saleCount = null;
    /** Total amount of SALE transactions, using smallest currency unit (minor units) */
    private ?int $saleAmount = null;
    /** Number of FORCED_AUTH transactions */
    private ?int $forceAuthCount = null;
    /** Total amount of FORCED_AUTH transactions, using smallest currency unit (minor units) */
    private ?int $forceAuthAmount = null;
    /** Number of POST_AUTH transactions */
    private ?int $postAuthCount = null;
    /** Total amount of POST_AUTH transactions, using smallest currency unit (minor units) */
    private ?int $postAuthAmount = null;
    /** Number of REFUND transactions */
    private ?int $refundCount = null;
    /** Total amount of REFUND transactions, using smallest currency unit (minor units) */
    private ?int $refundAmount = null;
    /** Number of VOID transactions */
    private ?int $voidCount = null;
    /** Total amount of VOID transactions, using smallest currency unit (minor units) */
    private ?int $voidAmount = null;

    public function getBatchNo(): ?string { return $this->batchNo; }
    public function setBatchNo(?string $batchNo): self { $this->batchNo = $batchNo; return $this; }

    public function getBatchStatus(): ?string { return $this->batchStatus; }
    public function setBatchStatus(?string $batchStatus): self { $this->batchStatus = $batchStatus; return $this; }

    public function getBatchTime(): ?string { return $this->batchTime; }
    public function setBatchTime(?string $batchTime): self { $this->batchTime = $batchTime; return $this; }

    public function getTotalCount(): ?int { return $this->totalCount; }
    public function setTotalCount(?int $totalCount): self { $this->totalCount = $totalCount; return $this; }

    public function getNetAmount(): ?int { return $this->netAmount; }
    public function setNetAmount(?int $netAmount): self { $this->netAmount = $netAmount; return $this; }

    public function getPriceCurrency(): ?string { return $this->priceCurrency; }
    public function setPriceCurrency(?string $priceCurrency): self { $this->priceCurrency = $priceCurrency; return $this; }

    public function getChannelCode(): ?string { return $this->channelCode; }
    public function setChannelCode(?string $channelCode): self { $this->channelCode = $channelCode; return $this; }

    public function getTerminalSn(): ?string { return $this->terminalSn; }
    public function setTerminalSn(?string $terminalSn): self { $this->terminalSn = $terminalSn; return $this; }

    public function getMid(): ?string { return $this->mid; }
    public function setMid(?string $mid): self { $this->mid = $mid; return $this; }

    public function getTid(): ?string { return $this->tid; }
    public function setTid(?string $tid): self { $this->tid = $tid; return $this; }

    public function getSaleCount(): ?int { return $this->saleCount; }
    public function setSaleCount(?int $saleCount): self { $this->saleCount = $saleCount; return $this; }

    public function getSaleAmount(): ?int { return $this->saleAmount; }
    public function setSaleAmount(?int $saleAmount): self { $this->saleAmount = $saleAmount; return $this; }

    public function getForceAuthCount(): ?int { return $this->forceAuthCount; }
    public function setForceAuthCount(?int $forceAuthCount): self { $this->forceAuthCount = $forceAuthCount; return $this; }

    public function getForceAuthAmount(): ?int { return $this->forceAuthAmount; }
    public function setForceAuthAmount(?int $forceAuthAmount): self { $this->forceAuthAmount = $forceAuthAmount; return $this; }

    public function getPostAuthCount(): ?int { return $this->postAuthCount; }
    public function setPostAuthCount(?int $postAuthCount): self { $this->postAuthCount = $postAuthCount; return $this; }

    public function getPostAuthAmount(): ?int { return $this->postAuthAmount; }
    public function setPostAuthAmount(?int $postAuthAmount): self { $this->postAuthAmount = $postAuthAmount; return $this; }

    public function getRefundCount(): ?int { return $this->refundCount; }
    public function setRefundCount(?int $refundCount): self { $this->refundCount = $refundCount; return $this; }

    public function getRefundAmount(): ?int { return $this->refundAmount; }
    public function setRefundAmount(?int $refundAmount): self { $this->refundAmount = $refundAmount; return $this; }

    public function getVoidCount(): ?int { return $this->voidCount; }
    public function setVoidCount(?int $voidCount): self { $this->voidCount = $voidCount; return $this; }

    public function getVoidAmount(): ?int { return $this->voidAmount; }
    public function setVoidAmount(?int $voidAmount): self { $this->voidAmount = $voidAmount; return $this; }
}
