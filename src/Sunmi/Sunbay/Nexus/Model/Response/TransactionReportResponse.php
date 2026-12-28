<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Transaction report response (GET /v1/transaction/reports)
 *
 * The file is a gzip-compressed CSV encrypted with your PGP public key.
 *
 * @author andy.li, kiro
 * @since 2026-12-21
 */
class TransactionReportResponse extends BaseResponse
{
    /** Report date, format yyyy-MM-dd */
    private ?string $reportDate = null;
    /** Time zone the report date refers to */
    private ?string $timeZone = null;
    /** Pre-signed download URL, valid for 30 minutes (see expiresAt) */
    private ?string $fileUrl = null;
    /** File name */
    private ?string $fileName = null;
    /** Size of the encrypted file in bytes */
    private ?int $fileSize = null;
    /** Lowercase hex SHA-256 of the encrypted file */
    private ?string $sha256 = null;
    /** Number of records in the report */
    private ?int $recordCount = null;
    /** Fingerprint of the PGP public key used to encrypt the file */
    private ?string $keyFingerprint = null;
    /** Generation time, ISO 8601 UTC */
    private ?string $generatedAt = null;
    /** Expiry time of fileUrl, ISO 8601 UTC */
    private ?string $expiresAt = null;

    public function getReportDate(): ?string { return $this->reportDate; }
    public function setReportDate(?string $reportDate): self { $this->reportDate = $reportDate; return $this; }

    public function getTimeZone(): ?string { return $this->timeZone; }
    public function setTimeZone(?string $timeZone): self { $this->timeZone = $timeZone; return $this; }

    public function getFileUrl(): ?string { return $this->fileUrl; }
    public function setFileUrl(?string $fileUrl): self { $this->fileUrl = $fileUrl; return $this; }

    public function getFileName(): ?string { return $this->fileName; }
    public function setFileName(?string $fileName): self { $this->fileName = $fileName; return $this; }

    public function getFileSize(): ?int { return $this->fileSize; }
    public function setFileSize(?int $fileSize): self { $this->fileSize = $fileSize; return $this; }

    public function getSha256(): ?string { return $this->sha256; }
    public function setSha256(?string $sha256): self { $this->sha256 = $sha256; return $this; }

    public function getRecordCount(): ?int { return $this->recordCount; }
    public function setRecordCount(?int $recordCount): self { $this->recordCount = $recordCount; return $this; }

    public function getKeyFingerprint(): ?string { return $this->keyFingerprint; }
    public function setKeyFingerprint(?string $keyFingerprint): self { $this->keyFingerprint = $keyFingerprint; return $this; }

    public function getGeneratedAt(): ?string { return $this->generatedAt; }
    public function setGeneratedAt(?string $generatedAt): self { $this->generatedAt = $generatedAt; return $this; }

    public function getExpiresAt(): ?string { return $this->expiresAt; }
    public function setExpiresAt(?string $expiresAt): self { $this->expiresAt = $expiresAt; return $this; }
}
