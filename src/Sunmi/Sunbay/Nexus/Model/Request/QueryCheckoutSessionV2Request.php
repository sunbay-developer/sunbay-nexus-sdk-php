<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

/**
 * POST /v2/checkout/session/query - query a checkout session.
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
class QueryCheckoutSessionV2Request
{
    public function __construct(
        ?string $appId = null,
        ?string $merchantId = null,
        ?string $sessionId = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($merchantId !== null) $this->setMerchantId($merchantId);
        if ($sessionId !== null) $this->setSessionId($sessionId);
    }

    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $sessionId = null;

    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getSessionId(): ?string { return $this->sessionId; }
    public function setSessionId(?string $sessionId): self { $this->sessionId = $sessionId; return $this; }

    public static function builder(): QueryCheckoutSessionV2RequestBuilder
    {
        return new QueryCheckoutSessionV2RequestBuilder();
    }
}

class QueryCheckoutSessionV2RequestBuilder
{
    private QueryCheckoutSessionV2Request $request;

    public function __construct()
    {
        $this->request = new QueryCheckoutSessionV2Request();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function sessionId(?string $sessionId): self { $this->request->setSessionId($sessionId); return $this; }

    public function build(): QueryCheckoutSessionV2Request
    {
        return $this->request;
    }
}
