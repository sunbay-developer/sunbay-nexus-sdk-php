<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutSessionAmount;
use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Response for POST /v1/checkout/create-session.
 *
 * @author Andy Li
 * @since 2026-01-28
 */
class CreateCheckoutSessionResponse extends BaseResponse
{
    private ?string $checkoutUrl = null;
    private ?string $expiresAt = null;
    private ?string $sessionId = null;
    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $transactionRequestId = null;
    private ?string $transactionId = null;
    private ?string $referenceOrderId = null;
    private ?CheckoutSessionAmount $amount = null;
    private ?string $description = null;
    /** @var \Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItem[]|null */
    private ?array $productList = null;
    private ?bool $collectBillingAddress = null;
    private ?bool $collectShippingAddress = null;
    private ?string $merchantReturnUrl = null;
    private ?string $notifyUrl = null;

    public function getCheckoutUrl(): ?string
    {
        return $this->checkoutUrl;
    }

    public function setCheckoutUrl(?string $checkoutUrl): self
    {
        $this->checkoutUrl = $checkoutUrl;
        return $this;
    }

    public function getExpiresAt(): ?string
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(?string $expiresAt): self
    {
        $this->expiresAt = $expiresAt;
        return $this;
    }

    public function getSessionId(): ?string
    {
        return $this->sessionId;
    }

    public function setSessionId(?string $sessionId): self
    {
        $this->sessionId = $sessionId;
        return $this;
    }

    public function getAppId(): ?string
    {
        return $this->appId;
    }

    public function setAppId(?string $appId): self
    {
        $this->appId = $appId;
        return $this;
    }

    public function getMerchantId(): ?string
    {
        return $this->merchantId;
    }

    public function setMerchantId(?string $merchantId): self
    {
        $this->merchantId = $merchantId;
        return $this;
    }

    public function getTransactionRequestId(): ?string
    {
        return $this->transactionRequestId;
    }

    public function setTransactionRequestId(?string $transactionRequestId): self
    {
        $this->transactionRequestId = $transactionRequestId;
        return $this;
    }

    public function getTransactionId(): ?string
    {
        return $this->transactionId;
    }

    public function setTransactionId(?string $transactionId): self
    {
        $this->transactionId = $transactionId;
        return $this;
    }

    public function getReferenceOrderId(): ?string
    {
        return $this->referenceOrderId;
    }

    public function setReferenceOrderId(?string $referenceOrderId): self
    {
        $this->referenceOrderId = $referenceOrderId;
        return $this;
    }

    public function getAmount(): ?CheckoutSessionAmount
    {
        return $this->amount;
    }

    public function setAmount(?CheckoutSessionAmount $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }

    /** @return \Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItem[]|null */
    public function getProductList(): ?array
    {
        return $this->productList;
    }

    public function setProductList(?array $productList): self
    {
        $this->productList = $productList;
        return $this;
    }

    public function getCollectBillingAddress(): ?bool
    {
        return $this->collectBillingAddress;
    }

    public function setCollectBillingAddress(?bool $collectBillingAddress): self
    {
        $this->collectBillingAddress = $collectBillingAddress;
        return $this;
    }

    public function getCollectShippingAddress(): ?bool
    {
        return $this->collectShippingAddress;
    }

    public function setCollectShippingAddress(?bool $collectShippingAddress): self
    {
        $this->collectShippingAddress = $collectShippingAddress;
        return $this;
    }

    public function getMerchantReturnUrl(): ?string
    {
        return $this->merchantReturnUrl;
    }

    public function setMerchantReturnUrl(?string $merchantReturnUrl): self
    {
        $this->merchantReturnUrl = $merchantReturnUrl;
        return $this;
    }

    public function getNotifyUrl(): ?string
    {
        return $this->notifyUrl;
    }

    public function setNotifyUrl(?string $notifyUrl): self
    {
        $this->notifyUrl = $notifyUrl;
        return $this;
    }
}
