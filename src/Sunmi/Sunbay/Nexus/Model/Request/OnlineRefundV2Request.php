<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutAmountV2;

/**
 * Online refund request (POST /v2/checkout/payment/refund).
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class OnlineRefundV2Request
{
    public function __construct(
        ?string $appId = null,
        ?string $merchantId = null,
        ?string $transactionRequestId = null,
        ?string $originalTransactionId = null,
        ?CheckoutAmountV2 $amount = null,
        ?string $description = null,
        ?string $attach = null,
        ?string $notifyUrl = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($merchantId !== null) $this->setMerchantId($merchantId);
        if ($transactionRequestId !== null) $this->setTransactionRequestId($transactionRequestId);
        if ($originalTransactionId !== null) $this->setOriginalTransactionId($originalTransactionId);
        if ($amount !== null) $this->setAmount($amount);
        if ($description !== null) $this->setDescription($description);
        if ($attach !== null) $this->setAttach($attach);
        if ($notifyUrl !== null) $this->setNotifyUrl($notifyUrl);
    }

    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $transactionRequestId = null;
    private ?string $originalTransactionId = null;
    private ?CheckoutAmountV2 $amount = null;
    private ?string $description = null;
    private ?string $attach = null;
    private ?string $notifyUrl = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }

    public function getOriginalTransactionId(): ?string { return $this->originalTransactionId; }
    public function setOriginalTransactionId(?string $originalTransactionId): self { $this->originalTransactionId = $originalTransactionId; return $this; }

    public function getAmount(): ?CheckoutAmountV2 { return $this->amount; }
    public function setAmount(?CheckoutAmountV2 $amount): self { $this->amount = $amount; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    public function getAttach(): ?string { return $this->attach; }
    public function setAttach(?string $attach): self { $this->attach = $attach; return $this; }

    public function getNotifyUrl(): ?string { return $this->notifyUrl; }
    public function setNotifyUrl(?string $notifyUrl): self { $this->notifyUrl = $notifyUrl; return $this; }

    public static function builder(): OnlineRefundV2RequestBuilder
    {
        return new OnlineRefundV2RequestBuilder();
    }
}

class OnlineRefundV2RequestBuilder
{
    private OnlineRefundV2Request $request;

    public function __construct()
    {
        $this->request = new OnlineRefundV2Request();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function transactionRequestId(?string $transactionRequestId): self { $this->request->setTransactionRequestId($transactionRequestId); return $this; }
    public function originalTransactionId(?string $originalTransactionId): self { $this->request->setOriginalTransactionId($originalTransactionId); return $this; }
    public function amount(?CheckoutAmountV2 $amount): self { $this->request->setAmount($amount); return $this; }
    public function description(?string $description): self { $this->request->setDescription($description); return $this; }
    public function attach(?string $attach): self { $this->request->setAttach($attach); return $this; }
    public function notifyUrl(?string $notifyUrl): self { $this->request->setNotifyUrl($notifyUrl); return $this; }

    public function build(): OnlineRefundV2Request
    {
        return $this->request;
    }
}
