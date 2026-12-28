<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

/**
 * Transaction report request (GET /v1/transaction/reports)
 *
 * Gets the daily transaction report of an application.
 *
 * @author andy.li, kiro
 * @since 2026-12-21
 */
class TransactionReportRequest
{
    public function __construct(
        ?string $appId = null,
        ?string $reportDate = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($reportDate !== null) $this->setReportDate($reportDate);
    }

    /** Application ID, max 32 characters. Required */
    private ?string $appId = null;
    /** Report date in your time zone, format yyyyMMdd, must be a past date. Required */
    private ?string $reportDate = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getReportDate(): ?string { return $this->reportDate; }
    public function setReportDate(?string $reportDate): self { $this->reportDate = $reportDate; return $this; }

    public static function builder(): TransactionReportRequestBuilder
    {
        return new TransactionReportRequestBuilder();
    }
}

class TransactionReportRequestBuilder
{
    private TransactionReportRequest $request;

    public function __construct()
    {
        $this->request = new TransactionReportRequest();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function reportDate(?string $reportDate): self { $this->request->setReportDate($reportDate); return $this; }

    public function build(): TransactionReportRequest
    {
        return $this->request;
    }
}
