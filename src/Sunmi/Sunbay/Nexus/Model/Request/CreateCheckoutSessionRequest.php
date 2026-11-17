<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

use Sunmi\Sunbay\Nexus\Model\Common\CheckoutProductItem;
use Sunmi\Sunbay\Nexus\Model\Common\CheckoutAmount;

/**
 * POST /v1/checkout/create-session — hosted payment page session.
 *
 * @author Andy Li
 * @since 2026-01-28
 */
class CreateCheckoutSessionRequest
{
    public function __construct(
        ?string $appId = null,
        ?string $transactionRequestId = null,
        ?string $referenceOrderId = null,
        ?string $merchantId = null,
        ?CheckoutAmount $amount = null,
        ?string $description = null,
        ?array $productList = null,
        ?bool $collectBillingAddress = null,
        ?bool $collectShippingAddress = null,
        ?string $merchantReturnUrl = null,
        ?string $notifyUrl = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($transactionRequestId !== null) $this->setTransactionRequestId($transactionRequestId);
        if ($referenceOrderId !== null) $this->setReferenceOrderId($referenceOrderId);
        if ($merchantId !== null) $this->setMerchantId($merchantId);
        if ($amount !== null) $this->setAmount($amount);
        if ($description !== null) $this->setDescription($description);
        if ($productList !== null) $this->setProductList($productList);
        if ($collectBillingAddress !== null) $this->setCollectBillingAddress($collectBillingAddress);
        if ($collectShippingAddress !== null) $this->setCollectShippingAddress($collectShippingAddress);
        if ($merchantReturnUrl !== null) $this->setMerchantReturnUrl($merchantReturnUrl);
        if ($notifyUrl !== null) $this->setNotifyUrl($notifyUrl);
    }

    private ?string $appId = null;
    private ?string $transactionRequestId = null;
    private ?string $referenceOrderId = null;
    private ?string $merchantId = null;
    private ?CheckoutAmount $amount = null;
    private ?string $description = null;
    /** @var array<int, CheckoutProductItem>|null */
    private ?array $productList = null;
    private ?bool $collectBillingAddress = null;
    private ?bool $collectShippingAddress = null;
    private ?string $merchantReturnUrl = null;
    private ?string $notifyUrl = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }

    public function getReferenceOrderId(): ?string { return $this->referenceOrderId; }
    public function setReferenceOrderId(?string $referenceOrderId): self { $this->referenceOrderId = $referenceOrderId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getAmount(): ?CheckoutAmount { return $this->amount; }
    public function setAmount(?CheckoutAmount $amount): self { $this->amount = $amount; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    /** @return array<int, CheckoutProductItem>|null */
    public function getProductList(): ?array { return $this->productList; }

    /** @param array<int, CheckoutProductItem>|null $productList */
    public function setProductList(?array $productList): self { $this->productList = $productList; return $this; }

    public function getCollectBillingAddress(): ?bool { return $this->collectBillingAddress; }
    public function setCollectBillingAddress(?bool $collectBillingAddress): self { $this->collectBillingAddress = $collectBillingAddress; return $this; }

    public function getCollectShippingAddress(): ?bool { return $this->collectShippingAddress; }
    public function setCollectShippingAddress(?bool $collectShippingAddress): self { $this->collectShippingAddress = $collectShippingAddress; return $this; }

    public function getMerchantReturnUrl(): ?string { return $this->merchantReturnUrl; }
    public function setMerchantReturnUrl(?string $merchantReturnUrl): self { $this->merchantReturnUrl = $merchantReturnUrl; return $this; }

    public function getNotifyUrl(): ?string { return $this->notifyUrl; }
    public function setNotifyUrl(?string $notifyUrl): self { $this->notifyUrl = $notifyUrl; return $this; }

    public static function builder(): CreateCheckoutSessionRequestBuilder
    {
        return new CreateCheckoutSessionRequestBuilder();
    }
}

class CreateCheckoutSessionRequestBuilder
{
    private CreateCheckoutSessionRequest $request;

    public function __construct()
    {
        $this->request = new CreateCheckoutSessionRequest();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function transactionRequestId(?string $transactionRequestId): self { $this->request->setTransactionRequestId($transactionRequestId); return $this; }
    public function referenceOrderId(?string $referenceOrderId): self { $this->request->setReferenceOrderId($referenceOrderId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function amount(?CheckoutAmount $amount): self { $this->request->setAmount($amount); return $this; }
    public function description(?string $description): self { $this->request->setDescription($description); return $this; }

    /** @param array<int, CheckoutProductItem>|null $productList */
    public function productList(?array $productList): self { $this->request->setProductList($productList); return $this; }

    public function collectBillingAddress(?bool $collectBillingAddress): self { $this->request->setCollectBillingAddress($collectBillingAddress); return $this; }
    public function collectShippingAddress(?bool $collectShippingAddress): self { $this->request->setCollectShippingAddress($collectShippingAddress); return $this; }
    public function merchantReturnUrl(?string $merchantReturnUrl): self { $this->request->setMerchantReturnUrl($merchantReturnUrl); return $this; }
    public function notifyUrl(?string $notifyUrl): self { $this->request->setNotifyUrl($notifyUrl); return $this; }

    public function build(): CreateCheckoutSessionRequest
    {
        return $this->request;
    }
}
