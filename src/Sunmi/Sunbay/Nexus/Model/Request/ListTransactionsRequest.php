<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

/**
 * List transactions request (GET /v1/transaction/list)
 *
 * Two query modes are supported (mutually exclusive):
 * - By time range: pass startTime and endTime (span cannot exceed 7 days)
 * - By batch: pass batchNo
 *
 * @since 2026-10-14
 */
class ListTransactionsRequest
{
    /** Application ID */
    private ?string $appId = null;
    /**
     * SUNBAY platform merchant unique identifier.
     * Format: 11-character alphanumeric string starting with M.
     * Note: This is not the MID assigned by a payment processor.
     * Querying by merchantId returns both in-person and online transactions for that merchant.
     */
    private ?string $merchantId = null;
    /**
     * Start of the query time range (inclusive), ISO 8601 with timezone.
     * Use together with endTime; mutually exclusive with batchNo.
     * Format: yyyy-MM-DDTHH:mm:ss+TIMEZONE
     */
    private ?string $startTime = null;
    /**
     * End of the query time range (inclusive), ISO 8601 with timezone.
     * Use together with startTime; mutually exclusive with batchNo.
     * The span between startTime and endTime cannot exceed 7 days.
     * Format: yyyy-MM-DDTHH:mm:ss+TIMEZONE
     */
    private ?string $endTime = null;
    /**
     * Batch number to query by.
     * Mutually exclusive with startTime / endTime.
     */
    private ?string $batchNo = null;
    /**
     * Filter by transaction status. Omit to disable this filter.
     * See TransactionStatus for valid values.
     */
    private ?string $txnStatus = null;
    /**
     * Filter by transaction type; supports multiple values.
     * Uses form style with explode in the query string (e.g. txnTypeArray=SALE&txnTypeArray=REFUND).
     * Omit to disable this filter.
     * See TransactionType for valid values.
     * @var string[]|null
     */
    private ?array $txnTypeArray = null;
    /** Filter by terminal serial number. Omit to disable this filter. */
    private ?string $terminalSn = null;
    /**
     * Number of records returned per page. Range 1-200, default 100.
     * Values outside this range cause a parameter-error response.
     */
    private ?int $size = null;
    /**
     * Pagination token returned by the previous response.
     * Pass it back to fetch the next page. Omit on the first request.
     * The token is an opaque string — do not parse or modify its contents.
     */
    private ?string $nextToken = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getStartTime(): ?string { return $this->startTime; }
    public function setStartTime(?string $startTime): self { $this->startTime = $startTime; return $this; }

    public function getEndTime(): ?string { return $this->endTime; }
    public function setEndTime(?string $endTime): self { $this->endTime = $endTime; return $this; }

    public function getBatchNo(): ?string { return $this->batchNo; }
    public function setBatchNo(?string $batchNo): self { $this->batchNo = $batchNo; return $this; }

    public function getTxnStatus(): ?string { return $this->txnStatus; }
    public function setTxnStatus(?string $txnStatus): self { $this->txnStatus = $txnStatus; return $this; }

    /** @return string[]|null */
    public function getTxnTypeArray(): ?array { return $this->txnTypeArray; }
    /** @param string[]|null $txnTypeArray */
    public function setTxnTypeArray(?array $txnTypeArray): self { $this->txnTypeArray = $txnTypeArray; return $this; }

    public function getTerminalSn(): ?string { return $this->terminalSn; }
    public function setTerminalSn(?string $terminalSn): self { $this->terminalSn = $terminalSn; return $this; }

    public function getSize(): ?int { return $this->size; }
    public function setSize(?int $size): self { $this->size = $size; return $this; }

    public function getNextToken(): ?string { return $this->nextToken; }
    public function setNextToken(?string $nextToken): self { $this->nextToken = $nextToken; return $this; }

    public static function builder(): ListTransactionsRequestBuilder
    {
        return new ListTransactionsRequestBuilder();
    }
}

class ListTransactionsRequestBuilder
{
    private ListTransactionsRequest $request;

    public function __construct()
    {
        $this->request = new ListTransactionsRequest();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function startTime(?string $startTime): self { $this->request->setStartTime($startTime); return $this; }
    public function endTime(?string $endTime): self { $this->request->setEndTime($endTime); return $this; }
    public function batchNo(?string $batchNo): self { $this->request->setBatchNo($batchNo); return $this; }
    public function txnStatus(?string $txnStatus): self { $this->request->setTxnStatus($txnStatus); return $this; }
    /** @param string[]|null $txnTypeArray */
    public function txnTypeArray(?array $txnTypeArray): self { $this->request->setTxnTypeArray($txnTypeArray); return $this; }
    public function terminalSn(?string $terminalSn): self { $this->request->setTerminalSn($terminalSn); return $this; }
    public function size(?int $size): self { $this->request->setSize($size); return $this; }
    public function nextToken(?string $nextToken): self { $this->request->setNextToken($nextToken); return $this; }

    public function build(): ListTransactionsRequest
    {
        return $this->request;
    }
}
