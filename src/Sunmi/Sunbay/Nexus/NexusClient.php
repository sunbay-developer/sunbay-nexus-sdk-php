<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus;

use Sunmi\Sunbay\Nexus\Constant\ApiConstants;
use Sunmi\Sunbay\Nexus\Exception\SunbayBusinessException;
use Sunmi\Sunbay\Nexus\Http\HttpClient;
use Sunmi\Sunbay\Nexus\Model\Request\AbortRequest;
use Sunmi\Sunbay\Nexus\Model\Request\AuthRequest;
use Sunmi\Sunbay\Nexus\Model\Request\BatchCloseRequest;
use Sunmi\Sunbay\Nexus\Model\Request\BatchQueryRequest;
use Sunmi\Sunbay\Nexus\Model\Request\CheckoutSaleRequest;
use Sunmi\Sunbay\Nexus\Model\Request\CreateCheckoutSessionRequest;
use Sunmi\Sunbay\Nexus\Model\Request\ExpireCheckoutSessionRequest;
use Sunmi\Sunbay\Nexus\Model\Request\ForcedAuthRequest;
use Sunmi\Sunbay\Nexus\Model\Request\IncrementalAuthRequest;
use Sunmi\Sunbay\Nexus\Model\Request\PostAuthRequest;
use Sunmi\Sunbay\Nexus\Model\Request\QueryRequest;
use Sunmi\Sunbay\Nexus\Model\Request\RefundRequest;
use Sunmi\Sunbay\Nexus\Model\Request\SaleRequest;
use Sunmi\Sunbay\Nexus\Model\Request\TipAdjustRequest;
use Sunmi\Sunbay\Nexus\Model\Request\OnlineRefundRequest;
use Sunmi\Sunbay\Nexus\Model\Request\VoidRequest;
use Sunmi\Sunbay\Nexus\Model\Request\CreateCheckoutSessionV2Request;
use Sunmi\Sunbay\Nexus\Model\Request\QueryCheckoutSessionV2Request;
use Sunmi\Sunbay\Nexus\Model\Request\ExpireCheckoutSessionV2Request;
use Sunmi\Sunbay\Nexus\Model\Request\OnlineRefundV2Request;
use Sunmi\Sunbay\Nexus\Model\Request\BatchCloseListRequest;
use Sunmi\Sunbay\Nexus\Model\Request\MerchantQueryRequest;
use Sunmi\Sunbay\Nexus\Model\Request\MerchantTerminalsQueryRequest;
use Sunmi\Sunbay\Nexus\Model\Request\ListTransactionsRequest;
use Sunmi\Sunbay\Nexus\Model\Request\TransactionReportRequest;
use Sunmi\Sunbay\Nexus\Model\Request\MerchantTerminalsV2QueryRequest;
use Sunmi\Sunbay\Nexus\Model\Response\AbortResponse;
use Sunmi\Sunbay\Nexus\Model\Response\AuthResponse;
use Sunmi\Sunbay\Nexus\Model\Response\BatchCloseResponse;
use Sunmi\Sunbay\Nexus\Model\Response\BatchQueryResponse;
use Sunmi\Sunbay\Nexus\Model\Response\CheckoutSaleResponse;
use Sunmi\Sunbay\Nexus\Model\Response\CreateCheckoutSessionResponse;
use Sunmi\Sunbay\Nexus\Model\Response\ExpireCheckoutSessionResponse;
use Sunmi\Sunbay\Nexus\Model\Response\ForcedAuthResponse;
use Sunmi\Sunbay\Nexus\Model\Response\OnlineRefundResponse;
use Sunmi\Sunbay\Nexus\Model\Response\IncrementalAuthResponse;
use Sunmi\Sunbay\Nexus\Model\Response\PostAuthResponse;
use Sunmi\Sunbay\Nexus\Model\Response\QueryResponse;
use Sunmi\Sunbay\Nexus\Model\Response\RefundResponse;
use Sunmi\Sunbay\Nexus\Model\Response\SaleResponse;
use Sunmi\Sunbay\Nexus\Model\Response\TipAdjustResponse;
use Sunmi\Sunbay\Nexus\Model\Response\VoidResponse;
use Sunmi\Sunbay\Nexus\Model\Response\CreateCheckoutSessionV2Response;
use Sunmi\Sunbay\Nexus\Model\Response\QueryCheckoutSessionV2Response;
use Sunmi\Sunbay\Nexus\Model\Response\ExpireCheckoutSessionV2Response;
use Sunmi\Sunbay\Nexus\Model\Response\OnlineRefundV2Response;
use Sunmi\Sunbay\Nexus\Model\Response\BatchCloseListResponse;
use Sunmi\Sunbay\Nexus\Model\Response\MerchantQueryResponse;
use Sunmi\Sunbay\Nexus\Model\Response\MerchantTerminalsQueryResponse;
use Sunmi\Sunbay\Nexus\Model\Response\ListTransactionsResponse;
use Sunmi\Sunbay\Nexus\Model\Response\TransactionReportResponse;
use Sunmi\Sunbay\Nexus\Model\Response\MerchantTerminalsV2QueryResponse;

/**
 * Sunbay Nexus SDK main client
 *
 * Thread-safe. Create once and reuse across your application.
 *
 * @author Andy Li
 * @since 2025-12-19
 */
class NexusClient
{
    public const DEFAULT_BASE_URL = 'https://open.sunbay.us';
    public const DEFAULT_CONNECT_TIMEOUT = 10000;
    public const DEFAULT_READ_TIMEOUT = 30000;
    public const DEFAULT_MAX_RETRIES = 3;
    public const DEFAULT_MAX_TOTAL = 200;
    public const DEFAULT_MAX_PER_ROUTE = 200;

    private HttpClient $httpClient;

    public function __construct(Builder $builder)
    {
        $this->httpClient = new HttpClient(
            $builder->apiKey,
            $builder->baseUrl,
            $builder->connectTimeout,
            $builder->readTimeout,
            $builder->maxRetries,
            $builder->maxTotal,
            $builder->maxPerRoute,
            $builder->logger
        );
    }

    /**
     * Sale transaction
     *
     * @param SaleRequest $request sale request
     * @return SaleResponse sale response
     */
    public function sale(SaleRequest $request): SaleResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_SALE, $request, SaleResponse::class);
    }

    /**
     * Authorization (pre-auth)
     *
     * @param AuthRequest $request auth request
     * @return AuthResponse auth response
     */
    public function auth(AuthRequest $request): AuthResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_AUTH, $request, AuthResponse::class);
    }

    /**
     * Query transaction
     *
     * @param QueryRequest $request query request
     * @return QueryResponse query response
     */
    public function query(QueryRequest $request): QueryResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_QUERY, $request, QueryResponse::class);
    }

    /**
     * List transactions (GET /v1/transaction/list)
     *
     * Returns a paginated list of transactions for the specified merchant.
     * Two query modes are supported (mutually exclusive):
     * - By time range: pass startTime and endTime (span cannot exceed 7 days)
     * - By batch: pass batchNo
     *
     * Uses token-based pagination: if the response contains a nextToken, pass it back
     * in the next request to fetch the following page.
     *
     * @param ListTransactionsRequest $request list transactions request
     * @return ListTransactionsResponse list transactions response containing a page of transaction records
     */
    public function listTransactions(ListTransactionsRequest $request): ListTransactionsResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_LIST_TRANSACTIONS, $request, ListTransactionsResponse::class);
    }

    /**
     * Get transaction report (GET /v1/transaction/reports)
     *
     * Returns the file information and a download URL valid for 30 minutes for the daily
     * transaction report. The file is a gzip-compressed CSV encrypted with your PGP public key.
     * A business error with code C32 means the report is not available yet.
     *
     * @param TransactionReportRequest $request transaction report request
     * @return TransactionReportResponse transaction report response
     */
    public function getTransactionReport(TransactionReportRequest $request): TransactionReportResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_TRANSACTION_REPORTS, $request, TransactionReportResponse::class);
    }

    /**
     * Refund
     *
     * @param RefundRequest $request refund request
     * @return RefundResponse refund response
     */
    public function refund(RefundRequest $request): RefundResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_REFUND, $request, RefundResponse::class);
    }

    /**
     * Void transaction
     *
     * @param VoidRequest $request void request
     * @return VoidResponse void response
     */
    public function voidTransaction(VoidRequest $request): VoidResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_VOID, $request, VoidResponse::class);
    }

    /**
     * Forced authorization
     *
     * @param ForcedAuthRequest $request forced auth request
     * @return ForcedAuthResponse forced auth response
     */
    public function forcedAuth(ForcedAuthRequest $request): ForcedAuthResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_FORCED_AUTH, $request, ForcedAuthResponse::class);
    }

    /**
     * Incremental authorization
     *
     * @param IncrementalAuthRequest $request incremental auth request
     * @return IncrementalAuthResponse incremental auth response
     */
    public function incrementalAuth(IncrementalAuthRequest $request): IncrementalAuthResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_INCREMENTAL_AUTH, $request, IncrementalAuthResponse::class);
    }

    /**
     * Post authorization (pre-auth completion)
     *
     * @param PostAuthRequest $request post auth request
     * @return PostAuthResponse post auth response
     */
    public function postAuth(PostAuthRequest $request): PostAuthResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_POST_AUTH, $request, PostAuthResponse::class);
    }

    /**
     * Abort transaction
     *
     * @param AbortRequest $request abort request
     * @return AbortResponse abort response
     */
    public function abort(AbortRequest $request): AbortResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_ABORT, $request, AbortResponse::class);
    }

    /**
     * Tip adjust
     *
     * @param TipAdjustRequest $request tip adjust request
     * @return TipAdjustResponse tip adjust response
     */
    public function tipAdjust(TipAdjustRequest $request): TipAdjustResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_TIP_ADJUST, $request, TipAdjustResponse::class);
    }

    /**
     * Batch query
     * <p>
     * Query batch summary data, returns statistics grouped by channel code and
     * price currency.
     * </p>
     *
     * @param BatchQueryRequest $request batch query request
     * @return BatchQueryResponse batch query response
     */
    public function batchQuery(BatchQueryRequest $request): BatchQueryResponse
    {
        if ($request === null) {
            throw new SunbayBusinessException(
                ApiConstants::ERROR_CODE_PARAMETER_ERROR,
                'BatchQueryRequest cannot be null',
                null
            );
        }
        return $this->httpClient->get(ApiConstants::PATH_BATCH_QUERY, $request, BatchQueryResponse::class);
    }

    /**
     * Batch close
     * <p>
     * Close the current transaction batch and trigger settlement process. After
     * batch close,
     * all transactions in the batch will enter the settlement process.
     * </p>
     *
     * @param BatchCloseRequest $request batch close request
     * @return BatchCloseResponse batch close response
     */
    public function batchClose(BatchCloseRequest $request): BatchCloseResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_BATCH_CLOSE, $request, BatchCloseResponse::class);
    }

    /**
     * Create hosted payment page checkout session (POST /v1/checkout/create-session).
     *
     * @param CreateCheckoutSessionRequest $request create session request
     * @return CreateCheckoutSessionResponse create session response
     */
    public function createCheckoutSession(CreateCheckoutSessionRequest $request): CreateCheckoutSessionResponse
    {
        return $this->httpClient->post(
            ApiConstants::PATH_CHECKOUT_CREATE_SESSION,
            $request,
            CreateCheckoutSessionResponse::class
        );
    }

    /**
     * Expire/close a checkout session (POST /v1/checkout/expire-session).
     *
     * @param ExpireCheckoutSessionRequest $request expire session request
     * @return ExpireCheckoutSessionResponse expire session response
     */
    public function expireCheckoutSession(ExpireCheckoutSessionRequest $request): ExpireCheckoutSessionResponse
    {
        return $this->httpClient->post(
            ApiConstants::PATH_CHECKOUT_EXPIRE_SESSION,
            $request,
            ExpireCheckoutSessionResponse::class
        );
    }

    /**
     * Direct online checkout sale (POST /v1/checkout/sale), e.g. Google Pay / Apple Pay.
     *
     * @param CheckoutSaleRequest $request checkout sale request
     * @return CheckoutSaleResponse checkout sale response
     */
    public function checkoutSale(CheckoutSaleRequest $request): CheckoutSaleResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_SALE, $request, CheckoutSaleResponse::class);
    }

    /**
     * Online refund (POST /v1/checkout/refund).
     *
     * @param OnlineRefundRequest $request online refund request
     * @return OnlineRefundResponse online refund response
     */
    public function onlineRefund(OnlineRefundRequest $request): OnlineRefundResponse
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_REFUND, $request, OnlineRefundResponse::class);
    }

    /**
     * Create checkout session, v2 (POST /v2/checkout/session/create).
     *
     * @param CreateCheckoutSessionV2Request $request request
     * @return CreateCheckoutSessionV2Response response
     */
    public function createCheckoutSessionV2(CreateCheckoutSessionV2Request $request): CreateCheckoutSessionV2Response
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_CREATE_SESSION_V2, $request, CreateCheckoutSessionV2Response::class);
    }

    /**
     * Query checkout session, v2 (POST /v2/checkout/session/query).
     *
     * @param QueryCheckoutSessionV2Request $request request
     * @return QueryCheckoutSessionV2Response response
     */
    public function queryCheckoutSessionV2(QueryCheckoutSessionV2Request $request): QueryCheckoutSessionV2Response
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_QUERY_SESSION_V2, $request, QueryCheckoutSessionV2Response::class);
    }

    /**
     * Expire/close a checkout session, v2 (POST /v2/checkout/session/expire).
     *
     * @param ExpireCheckoutSessionV2Request $request request
     * @return ExpireCheckoutSessionV2Response response
     */
    public function expireCheckoutSessionV2(ExpireCheckoutSessionV2Request $request): ExpireCheckoutSessionV2Response
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_EXPIRE_SESSION_V2, $request, ExpireCheckoutSessionV2Response::class);
    }

    /**
     * Online refund, v2 (POST /v2/checkout/payment/refund).
     *
     * @param OnlineRefundV2Request $request request
     * @return OnlineRefundV2Response response
     */
    public function onlineRefundV2(OnlineRefundV2Request $request): OnlineRefundV2Response
    {
        return $this->httpClient->post(ApiConstants::PATH_CHECKOUT_REFUND_V2, $request, OnlineRefundV2Response::class);
    }

    /**
     * Query settled batch list (GET /v1/settlement/batch-close-list).
     *
     * @param BatchCloseListRequest $request batch close list request
     * @return BatchCloseListResponse batch close list response
     */
    public function batchCloseList(BatchCloseListRequest $request): BatchCloseListResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_BATCH_CLOSE_LIST, $request, BatchCloseListResponse::class);
    }

    /**
     * Query merchant info (GET /v1/merchant/query).
     *
     * @param MerchantQueryRequest $request merchant query request
     * @return MerchantQueryResponse merchant query response
     */
    public function merchantQuery(MerchantQueryRequest $request): MerchantQueryResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_MERCHANT_QUERY, $request, MerchantQueryResponse::class);
    }

    /**
     * Query merchant terminals (GET /v1/merchant/terminals/query).
     *
     * @param MerchantTerminalsQueryRequest $request merchant terminals query request
     * @return MerchantTerminalsQueryResponse merchant terminals query response
     * @deprecated Use merchantTerminalsQueryV2() instead, which supports configurable page size.
     */
    public function merchantTerminalsQuery(MerchantTerminalsQueryRequest $request): MerchantTerminalsQueryResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_MERCHANT_TERMINALS_QUERY, $request, MerchantTerminalsQueryResponse::class);
    }

    /**
     * Query merchant terminals v2 (GET /v2/merchant/terminal/query).
     *
     * Page size is controlled via the size parameter (default 100, max 200).
     * Uses token-based pagination: if the response contains a nextToken, pass it back
     * in the next request to fetch the following page.
     *
     * Note: Unlike v1, the response does NOT echo merchantId back, and the terminal list
     * field is named records (v1 uses terminals).
     *
     * @param MerchantTerminalsV2QueryRequest $request merchant terminals v2 query request
     * @return MerchantTerminalsV2QueryResponse merchant terminals v2 query response
     */
    public function merchantTerminalsQueryV2(MerchantTerminalsV2QueryRequest $request): MerchantTerminalsV2QueryResponse
    {
        return $this->httpClient->get(ApiConstants::PATH_MERCHANT_TERMINALS_QUERY_V2, $request, MerchantTerminalsV2QueryResponse::class);
    }

    /**
     * Builder for NexusClient
     */
    public static function builder(): Builder
    {
        return new Builder();
    }
}

/**
 * Builder for NexusClient
 */
class Builder
{
    public string $apiKey;
    public string $baseUrl = NexusClient::DEFAULT_BASE_URL;
    public int $connectTimeout = NexusClient::DEFAULT_CONNECT_TIMEOUT;
    public int $readTimeout = NexusClient::DEFAULT_READ_TIMEOUT;
    public int $maxRetries = NexusClient::DEFAULT_MAX_RETRIES;
    public ?int $maxTotal = NexusClient::DEFAULT_MAX_TOTAL;
    public ?int $maxPerRoute = NexusClient::DEFAULT_MAX_PER_ROUTE;
    public ?\Psr\Log\LoggerInterface $logger = null;

    /**
     * Set API key
     *
     * @param string $apiKey API key
     * @return self
     */
    public function apiKey(string $apiKey): self
    {
        $this->apiKey = $apiKey;
        return $this;
    }

    /**
     * Set base URL
     *
     * @param string $baseUrl base URL
     * @return self
     */
    public function baseUrl(string $baseUrl): self
    {
        $this->baseUrl = $baseUrl;
        return $this;
    }

    /**
     * Set connect timeout
     *
     * @param int $connectTimeout connect timeout in milliseconds
     * @return self
     */
    public function connectTimeout(int $connectTimeout): self
    {
        $this->connectTimeout = $connectTimeout;
        return $this;
    }

    /**
     * Set read timeout
     *
     * @param int $readTimeout read timeout in milliseconds
     * @return self
     */
    public function readTimeout(int $readTimeout): self
    {
        $this->readTimeout = $readTimeout;
        return $this;
    }

    /**
     * Set max retries
     *
     * @param int $maxRetries max retries for GET requests
     * @return self
     */
    public function maxRetries(int $maxRetries): self
    {
        $this->maxRetries = $maxRetries;
        return $this;
    }

    /**
     * Set maximum total connections in the connection pool
     *
     * @param int $maxTotal maximum total connections (default: 200)
     * @return self
     */
    public function maxTotal(int $maxTotal): self
    {
        $this->maxTotal = $maxTotal;
        return $this;
    }

    /**
     * Set maximum connections per route in the connection pool
     *
     * @param int $maxPerRoute maximum connections per route (default: 20)
     * @return self
     */
    public function maxPerRoute(int $maxPerRoute): self
    {
        $this->maxPerRoute = $maxPerRoute;
        return $this;
    }

    /**
     * Set logger for HTTP requests and responses
     *
     * @param \Psr\Log\LoggerInterface|null $logger PSR-3 logger instance
     * @return self
     */
    public function logger(?\Psr\Log\LoggerInterface $logger): self
    {
        $this->logger = $logger;
        return $this;
    }

    /**
     * Build NexusClient instance
     *
     * @return NexusClient
     */
    public function build(): NexusClient
    {
        if (empty($this->apiKey)) {
            throw new SunbayBusinessException(
                ApiConstants::ERROR_CODE_PARAMETER_ERROR,
                'API key cannot be null or empty',
                null
            );
        }
        return new NexusClient($this);
    }
}

