<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutAmountV2;
use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Response for POST /v2/checkout/session/create.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CreateCheckoutSessionV2Response extends BaseResponse
{
    private ?string $sessionId = null;
    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $timeExpire = null;
    private ?CheckoutAmountV2 $amount = null;
    private ?string $checkoutUrl = null;
    private ?string $checkoutClientSecret = null;
    private ?string $customerAccessSecret = null;
    private ?string $referenceOrderId = null;
    private ?string $description = null;
    /** @var \Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItemV2[]|null */
    private ?array $productList = null;
    private ?bool $collectBillingAddress = null;
    private ?bool $collectShippingAddress = null;
    private ?string $merchantReturnUrl = null;
    private ?string $notifyUrl = null;
    private ?bool $allowSaveCard = null;

    public function getSessionId(): ?string { return $this->sessionId; }
    public function setSessionId(?string $sessionId): self { $this->sessionId = $sessionId; return $this; }

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getTimeExpire(): ?string { return $this->timeExpire; }
    public function setTimeExpire(?string $timeExpire): self { $this->timeExpire = $timeExpire; return $this; }

    public function getAmount(): ?CheckoutAmountV2 { return $this->amount; }
    public function setAmount(?CheckoutAmountV2 $amount): self { $this->amount = $amount; return $this; }

    public function getCheckoutUrl(): ?string { return $this->checkoutUrl; }
    public function setCheckoutUrl(?string $checkoutUrl): self { $this->checkoutUrl = $checkoutUrl; return $this; }

    public function getCheckoutClientSecret(): ?string { return $this->checkoutClientSecret; }
    public function setCheckoutClientSecret(?string $checkoutClientSecret): self { $this->checkoutClientSecret = $checkoutClientSecret; return $this; }

    public function getCustomerAccessSecret(): ?string { return $this->customerAccessSecret; }
    public function setCustomerAccessSecret(?string $customerAccessSecret): self { $this->customerAccessSecret = $customerAccessSecret; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    /** @return \Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItemV2[]|null */
    public function getProductList(): ?array { return $this->productList; }

    /** @param \Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItemV2[]|null $productList */
    public function setProductList(?array $productList): self { $this->productList = $productList; return $this; }

    public function getCollectBillingAddress(): ?bool { return $this->collectBillingAddress; }
    public function setCollectBillingAddress(?bool $collectBillingAddress): self { $this->collectBillingAddress = $collectBillingAddress; return $this; }

    public function getCollectShippingAddress(): ?bool { return $this->collectShippingAddress; }
    public function setCollectShippingAddress(?bool $collectShippingAddress): self { $this->collectShippingAddress = $collectShippingAddress; return $this; }

    public function getMerchantReturnUrl(): ?string { return $this->merchantReturnUrl; }
    public function setMerchantReturnUrl(?string $merchantReturnUrl): self { $this->merchantReturnUrl = $merchantReturnUrl; return $this; }

    public function getNotifyUrl(): ?string { return $this->notifyUrl; }
    public function setNotifyUrl(?string $notifyUrl): self { $this->notifyUrl = $notifyUrl; return $this; }

    public function getAllowSaveCard(): ?bool { return $this->allowSaveCard; }
    public function setAllowSaveCard(?bool $allowSaveCard): self { $this->allowSaveCard = $allowSaveCard; return $this; }
}
