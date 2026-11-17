<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Batch query item information
 * <p>
 * Statistics grouped by channel code and price currency
 * </p>
 *
 * @author Andy Li
 * @since 2025-12-26
 */
class BatchQueryItem
{
    public function __construct(
        ?string $batchNo = null,
        ?string $startTime = null,
        ?string $channelCode = null,
        ?string $priceCurrency = null,
        ?int $totalCount = null,
        ?int $netAmount = null,
        ?int $tipAmount = null,
        ?int $surchargeAmount = null,
        ?int $taxAmount = null
    ) {
        if ($batchNo !== null) $this->setBatchNo($batchNo);
        if ($startTime !== null) $this->setStartTime($startTime);
        if ($channelCode !== null) $this->setChannelCode($channelCode);
        if ($priceCurrency !== null) $this->setPriceCurrency($priceCurrency);
        if ($totalCount !== null) $this->setTotalCount($totalCount);
        if ($netAmount !== null) $this->setNetAmount($netAmount);
        if ($tipAmount !== null) $this->setTipAmount($tipAmount);
        if ($surchargeAmount !== null) $this->setSurchargeAmount($surchargeAmount);
        if ($taxAmount !== null) $this->setTaxAmount($taxAmount);
    }

    private ?string $batchNo = null;
    private ?string $startTime = null;
    private ?string $channelCode = null;
    private ?string $priceCurrency = null;
    private ?int $totalCount = null;
    private ?int $netAmount = null;
    private ?int $tipAmount = null;
    private ?int $surchargeAmount = null;
    private ?int $taxAmount = null;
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

    public function getStartTime(): ?string { return $this->startTime; }
    public function setStartTime(?string $startTime): self { $this->startTime = $startTime; return $this; }

    public function getChannelCode(): ?string { return $this->channelCode; }
    public function setChannelCode(?string $channelCode): self { $this->channelCode = $channelCode; return $this; }

    public function getPriceCurrency(): ?string { return $this->priceCurrency; }
    public function setPriceCurrency(?string $priceCurrency): self { $this->priceCurrency = $priceCurrency; return $this; }

    public function getTotalCount(): ?int { return $this->totalCount; }
    public function setTotalCount(?int $totalCount): self { $this->totalCount = $totalCount; return $this; }

    public function getNetAmount(): ?int { return $this->netAmount; }
    public function setNetAmount(?int $netAmount): self { $this->netAmount = $netAmount; return $this; }

    public function getTipAmount(): ?int { return $this->tipAmount; }
    public function setTipAmount(?int $tipAmount): self { $this->tipAmount = $tipAmount; return $this; }

    public function getSurchargeAmount(): ?int { return $this->surchargeAmount; }
    public function setSurchargeAmount(?int $surchargeAmount): self { $this->surchargeAmount = $surchargeAmount; return $this; }

    public function getTaxAmount(): ?int { return $this->taxAmount; }
    public function setTaxAmount(?int $taxAmount): self { $this->taxAmount = $taxAmount; return $this; }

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

