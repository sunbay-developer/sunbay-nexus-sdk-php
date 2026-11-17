<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

/**
 * Merchant terminals query request (v2, GET /v2/merchant/terminal/query)
 *
 * @since 2026-10-14
 */
class MerchantTerminalsV2QueryRequest
{
    /** Application ID */
    private ?string $appId = null;
    /** SUNBAY platform merchant unique identifier (11-char alphanumeric starting with M) */
    private ?string $merchantId = null;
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

    public function getSize(): ?int { return $this->size; }
    public function setSize(?int $size): self { $this->size = $size; return $this; }

    public function getNextToken(): ?string { return $this->nextToken; }
    public function setNextToken(?string $nextToken): self { $this->nextToken = $nextToken; return $this; }

    public static function builder(): MerchantTerminalsV2QueryRequestBuilder
    {
        return new MerchantTerminalsV2QueryRequestBuilder();
    }
}

class MerchantTerminalsV2QueryRequestBuilder
{
    private MerchantTerminalsV2QueryRequest $request;

    public function __construct()
    {
        $this->request = new MerchantTerminalsV2QueryRequest();
    }

    public function appId(?string $appId): self { $this->request->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->request->setMerchantId($merchantId); return $this; }
    public function size(?int $size): self { $this->request->setSize($size); return $this; }
    public function nextToken(?string $nextToken): self { $this->request->setNextToken($nextToken); return $this; }

    public function build(): MerchantTerminalsV2QueryRequest
    {
        return $this->request;
    }
}
