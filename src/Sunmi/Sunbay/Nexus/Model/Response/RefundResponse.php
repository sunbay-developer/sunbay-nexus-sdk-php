<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Refund response
 *
 * @author Andy Li
 * @since 2025-12-19
 */
class RefundResponse extends BaseResponse
{
    private ?string $originalTransactionId = null;
    private ?string $originalTransactionRequestId = null;
    private ?string $referenceOrderId = null;
    private ?string $transactionId = null;
    private ?string $transactionRequestId = null;
    private ?string $transactionStatus = null;

    public function getOriginalTransactionId(): ?string { return $this->originalTransactionId; }
    public function setOriginalTransactionId(?string $originalTransactionId): self { $this->originalTransactionId = $originalTransactionId; return $this; }

    public function getOriginalTransactionRequestId(): ?string { return $this->originalTransactionRequestId; }
    public function setOriginalTransactionRequestId(?string $originalTransactionRequestId): self { $this->originalTransactionRequestId = $originalTransactionRequestId; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getTransactionId(): ?string { return $this->transactionId; }
    public function setTransactionId(?string $transactionId): self { $this->transactionId = $transactionId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }

    public function getTransactionStatus(): ?string { return $this->transactionStatus; }
    public function setTransactionStatus(?string $transactionStatus): self { $this->transactionStatus = $transactionStatus; return $this; }
}
