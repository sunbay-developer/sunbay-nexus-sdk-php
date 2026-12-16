<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutAmountV2;
use Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItemV2;
use Sunmi\Sunbay\Nexus\Enum\CheckoutSessionTypeV2;

/**
 * POST /v2/checkout/session/create - create a checkout session.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class CreateCheckoutSessionV2Request
{
    public function __construct(
        ?string $appId = null,
        ?string $merchantId = null,
        ?string $referenceOrderId = null,
        ?CheckoutAmountV2 $amount = null,
        ?string $description = null,
        ?array $productList = null,
        ?bool $collectBillingAddress = null,
        ?bool $collectShippingAddress = null,
        ?string $merchantReturnUrl = null,
        ?string $notifyUrl = null,
        ?CheckoutSessionTypeV2 $sessionType = null,
        ?string $customerId = null,
        ?bool $allowSaveCard = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($merchantId !== null) $this->setMerchantId($merchantId);
        if ($referenceOrderId !== null) $this->setReferenceOrderId($referenceOrderId);
        if ($amount !== null) $this->setAmount($amount);
        if ($description !== null) $this->setDescription($description);
        if ($productList !== null) $this->setProductList($productList);
        if ($collectBillingAddress !== null) $this->setCollectBillingAddress($collectBillingAddress);
        if ($collectShippingAddress !== null) $this->setCollectShippingAddress($collectShippingAddress);
        if ($merchantReturnUrl !== null) $this->setMerchantReturnUrl($merchantReturnUrl);
        if ($notifyUrl !== null) $this->setNotifyUrl($notifyUrl);
        if ($sessionType !== null) $this->setSessionType($sessionType);
        if ($customerId !== null) $this->setCustomerId($customerId);
        if ($allowSaveCard !== null) $this->setAllowSaveCard($allowSaveCard);
    }

    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $referenceOrderId = null;
    private ?CheckoutAmountV2 $amount = null;
    private ?string $description = null;
    /** @var array<int, CheckoutProductItemV2>|null */
    private ?array $productList = null;
    private ?bool $collectBillingAddress = null;
    private ?bool $collectShippingAddress = null;
    private ?string $merchantReturnUrl = null;
    private ?string $notifyUrl = null;
    /** hosted_page, element or sdk */
    private ?CheckoutSessionTypeV2 $sessionType = null;
    private ?string $customerId = null;
    private ?bool $allowSaveCard = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getAmount(): ?CheckoutAmountV2 { return $this->amount; }
    public function setAmount(?CheckoutAmountV2 $amount): self { $this->amount = $amount; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    /** @return array<int, CheckoutProductItemV2>|null */
    public function getProductList(): ?array { return $this->productList; }

    /** @param array<int, CheckoutProductItemV2>|null $productList */
    public function setProductList(?array $productList): self { $this->productList = $productList; return $this; }

    public function getCollectBillingAddress(): ?bool { return $this->collectBillingAddress; }
    public function setCollectBillingAddress(?bool $collectBillingAddress): self { $this->collectBillingAddress = $collectBillingAddress; return $this; }

    public function getCollectShippingAddress(): ?bool { return $this->collectShippingAddress; }
    public function setCollectShippingAddress(?bool $collectShippingAddress): self { $this->collectShippingAddress = $collectShippingAddress; return $this; }

    public function getMerchantReturnUrl(): ?string { return $this->merchantReturnUrl; }
    public function setMerchantReturnUrl(?string $merchantReturnUrl): self { $this->merchantReturnUrl = $merchantReturnUrl; return $this; }

    public function getNotifyUrl(): ?string { return $this->notifyUrl; }
    public function setNotifyUrl(?string $notifyUrl): self { $this->notifyUrl = $notifyUrl; return $this; }

    public function getSessionType(): ?CheckoutSessionTypeV2 { return $this->sessionType; }
    public function setSessionType(?CheckoutSessionTypeV2 $sessionType): self { $this->sessionType = $sessionType; return $this; }

    public function getCustomerId(): ?string { return $this->customerId; }
    public function setCustomerId(?string $customerId): self { $this->customerId = $customerId; return $this; }

    public function getAllowSaveCard(): ?bool { return $this->allowSaveCard; }
    public function setAllowSaveCard(?bool $allowSaveCard): self { $this->allowSaveCard = $allowSaveCard; return $this; }

    public static function builder(): CreateCheckoutSessionV2RequestBuilder
    {
        return new CreateCheckoutSessionV2RequestBuilder();
    }
}

class CreateCheckoutSessionV2RequestBuilder
{
    private CreateCheckoutSessionV2Request $request;

    public function __construct()
    {
        $this->request = new CreateCheckoutSessionV2Request();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function referenceOrderId(?string $referenceOrderId): self { $this->request->setReferenceOrderId($referenceOrderId); return $this; }
    public function amount(?CheckoutAmountV2 $amount): self { $this->request->setAmount($amount); return $this; }
    public function description(?string $description): self { $this->request->setDescription($description); return $this; }
    /** @param array<int, CheckoutProductItemV2>|null $productList */
    public function productList(?array $productList): self { $this->request->setProductList($productList); return $this; }
    public function collectBillingAddress(?bool $collectBillingAddress): self { $this->request->setCollectBillingAddress($collectBillingAddress); return $this; }
    public function collectShippingAddress(?bool $collectShippingAddress): self { $this->request->setCollectShippingAddress($collectShippingAddress); return $this; }
    public function merchantReturnUrl(?string $merchantReturnUrl): self { $this->request->setMerchantReturnUrl($merchantReturnUrl); return $this; }
    public function notifyUrl(?string $notifyUrl): self { $this->request->setNotifyUrl($notifyUrl); return $this; }
    public function sessionType(?CheckoutSessionTypeV2 $sessionType): self { $this->request->setSessionType($sessionType); return $this; }
    public function customerId(?string $customerId): self { $this->request->setCustomerId($customerId); return $this; }
    public function allowSaveCard(?bool $allowSaveCard): self { $this->request->setAllowSaveCard($allowSaveCard); return $this; }

    public function build(): CreateCheckoutSessionV2Request
    {
        return $this->request;
    }
}
