# Sunbay Nexus PHP SDK

Official PHP SDK for Sunbay Nexus Payment Platform

**Current Version:** 1.1.3

## Features

- ✅ Simple and intuitive API
- ✅ PHP 8.1+ named arguments for clean, readable construction
- ✅ Fluent setter & Builder pattern also supported
- ✅ Automatic authentication
- ✅ Automatic retry for GET requests
- ✅ HTTP connection pool with configurable limits
- ✅ Comprehensive exception handling
- ✅ Minimal dependencies

## Installation

Please visit [https://packagist.org/packages/sunmi/sunbay-nexus-sdk-php](https://packagist.org/packages/sunmi/sunbay-nexus-sdk-php) to get the latest version.

Add the following to your `composer.json`:

```json
{
    "require": {
        "sunmi/sunbay-nexus-sdk-php": "^1.0"
    }
}
```

Then run:

```bash
composer install
```

## Quick Start

### 1. Initialize Client

The `NexusClient` is thread-safe and **should be instantiated once** and reused throughout
your application's lifecycle. Each instance holds its own HTTP connection pool; creating a
new client per request wastes connections and defeats connection reuse.

**Builder pattern:**

```php
<?php
use Sunmi\Sunbay\Nexus\NexusClient;

$client = NexusClient::builder()
    ->apiKey('your_api_key_here')
    ->baseUrl('https://open.sunbay.us')      // optional, defaults to https://open.sunbay.us
    ->connectTimeout(10000)                   // optional, default 10000ms
    ->readTimeout(30000)                      // optional, default 30000ms
    ->maxRetries(3)                           // optional, GET retry count, default 3
    ->maxTotal(200)                           // optional, max pool connections, default 200
    ->maxPerRoute(200)                        // optional, max connections per host, default 200
    ->build();
```

### 2. Sale Transaction

> **Important:** All amount fields use the smallest currency unit (integer).  
> For example: 100.00 USD = 10000 cents.

```php
<?php
use Sunmi\Sunbay\Nexus\Model\Common\SaleAmount;
use Sunmi\Sunbay\Nexus\Model\Request\SaleRequest;
use Sunmi\Sunbay\Nexus\Exception\SunbayBusinessException;
use Sunmi\Sunbay\Nexus\Exception\SunbayNetworkException;

// Build amount (smallest currency unit)
$amount = new SaleAmount(
    orderAmount: 10000,       // 100.00 USD = 10000 cents
    priceCurrency: 'USD'
);

// Build sale request
$request = new SaleRequest(
    appId: 'app_123456',
    merchantId: 'mch_789012',
    referenceOrderId: 'ORDER20231119001',
    transactionRequestId: 'PAY_REQ_' . time(),
    amount: $amount,
    description: 'Product purchase',
    terminalSn: 'T1234567890'
);

try {
    // Execute transaction
    // SDK automatically throws SunbayBusinessException when code != "0"
    // If we reach here, the response is guaranteed successful
    $response = $client->sale($request);

    echo "Transaction ID: " . $response->getTransactionId() . "\n";
    echo "Reference Order ID: " . $response->getReferenceOrderId() . "\n";
} catch (SunbayNetworkException $e) {
    // Network error
    echo "Network Error: " . $e->getMessage() . "\n";
    if ($e->isRetryable()) {
        echo "This error is retryable\n";
    }
} catch (SunbayBusinessException $e) {
    // Business error
    echo "API Error: " . $e->getErrorCode() . " - " . $e->getMessage() . "\n";
    if ($e->getTraceId()) {
        echo "Trace ID: " . $e->getTraceId() . "\n";
    }
}
```

## API Methods

All request classes support **named arguments** (recommended), fluent setters, and Builder pattern.

### Transaction APIs

- `sale(SaleRequest)` - Sale transaction
- `auth(AuthRequest)` - Authorization (pre-auth)
- `forcedAuth(ForcedAuthRequest)` - Forced authorization
- `incrementalAuth(IncrementalAuthRequest)` - Incremental authorization
- `postAuth(PostAuthRequest)` - Post authorization (pre-auth completion)
- `refund(RefundRequest)` - Refund
- `voidTransaction(VoidRequest)` - Void transaction
- `abort(AbortRequest)` - Abort transaction
- `tipAdjust(TipAdjustRequest)` - Tip adjust

### Query APIs

- `query(QueryRequest)` - Query transaction
- `getTransactionReport(TransactionReportRequest)` - Get daily transaction report (GET /v1/transaction/reports)

### Transaction report

`getTransactionReport` returns a pre-signed `fileUrl` (valid for 30 minutes). Download it with a plain
HTTP GET without extra headers, then compare the SHA-256 of the downloaded file with `sha256`. The file is a
gzip-compressed CSV (`.csv.gz.pgp`) encrypted with your PGP public key. `PgpUtil` is a reference helper that
calls the `gpg` executable (GnuPG 2.x) with key file paths and adds no dependency to the SDK.

```php
$report = $client->getTransactionReport(
    TransactionReportRequest::builder()
        ->appId('your_app_id')
        ->reportDate('20261221')
        ->build()
);

// Download $report->getFileUrl() to report.csv.gz.pgp, then verify and decrypt it.
if (hash_file('sha256', 'report.csv.gz.pgp') !== $report->getSha256()) {
    throw new RuntimeException('SHA-256 mismatch');
}
PgpUtil::decrypt('report.csv.gz.pgp', 'private.asc', 'report.csv.gz');
// Then gunzip report.csv.gz, for example with gzdecode() or the gunzip command.
```

The business error code `C32` means the report is not ready yet. Try again later.

### Settlement APIs

- `batchQuery(BatchQueryRequest)` - Batch query
- `batchClose(BatchCloseRequest)` - Batch close
- `batchCloseList(BatchCloseListRequest)` - Query settled batch list

### Merchant APIs

- `merchantQuery(MerchantQueryRequest)` - Query merchant information
- `merchantTerminalsQuery(MerchantTerminalsQueryRequest)` - Query merchant terminals (token-based pagination, max 100 per page)

### Online Checkout APIs

- `createCheckoutSession(CreateCheckoutSessionRequest)` - Create hosted payment page session
- `expireCheckoutSession(ExpireCheckoutSessionRequest)` - Expire checkout session
- `checkoutSale(CheckoutSaleRequest)` - Direct online checkout sale (Google Pay / Apple Pay)
- `onlineRefund(OnlineRefundRequest)` - Online refund

### Online Checkout V2 APIs

V2 methods coexist with the v1 methods above.

- `createCheckoutSessionV2(CreateCheckoutSessionV2Request)` - Create checkout session (POST /v2/checkout/session/create)
- `queryCheckoutSessionV2(QueryCheckoutSessionV2Request)` - Query checkout session (POST /v2/checkout/session/query)
- `expireCheckoutSessionV2(ExpireCheckoutSessionV2Request)` - Expire checkout session (POST /v2/checkout/session/expire)
- `onlineRefundV2(OnlineRefundV2Request)` - Online refund (POST /v2/checkout/payment/refund)

```php
$created = $client->createCheckoutSessionV2(
    CreateCheckoutSessionV2Request::builder()
        ->appId('your_app_id')
        ->merchantId('your_merchant_id')
        ->referenceOrderId('ORDER-001')
        ->amount(new CheckoutAmountV2(orderAmount: 1000, priceCurrency: 'USD'))
        ->description('Order description')
        ->sessionType(CheckoutSessionTypeV2::HOSTED_PAGE)
        ->build()
);

$session = $client->queryCheckoutSessionV2(
    QueryCheckoutSessionV2Request::builder()
        ->appId('your_app_id')
        ->merchantId('your_merchant_id')
        ->sessionId($created->getSessionId())
        ->build()
);

$client->expireCheckoutSessionV2(
    ExpireCheckoutSessionV2Request::builder()
        ->appId('your_app_id')
        ->merchantId('your_merchant_id')
        ->sessionId($created->getSessionId())
        ->build()
);

$refund = $client->onlineRefundV2(
    OnlineRefundV2Request::builder()
        ->appId('your_app_id')
        ->merchantId('your_merchant_id')
        ->transactionRequestId('REFUND-001')
        ->originalTransactionId('original_transaction_id')
        ->amount(new CheckoutAmountV2(orderAmount: 1000, priceCurrency: 'USD'))
        ->description('Refund description')
        ->build()
);
```

## Response Objects

All response objects extend `BaseResponse` and provide the following common methods:

- `isSuccess()` - Check if the response is successful (code is "0"). Note: If code is not "0", a `SunbayBusinessException` will be thrown automatically, so you typically don't need to check this manually.
- `getCode()` - Get response code
- `getMsg()` - Get response message
- `getTraceId()` - Get trace ID for troubleshooting

**Important:** The SDK automatically throws `SunbayBusinessException` when the API returns a non-zero code. If your code reaches the response handling without catching an exception, the response is guaranteed to be successful (code = "0").

Transaction responses follow the production contract, so fields differ per endpoint. For example, `SaleResponse`, `AuthResponse` and `ForcedAuthResponse` provide:
- `getTransactionId()` - Get transaction ID
- `getReferenceOrderId()` - Get reference order ID
- `getTransactionRequestId()` - Get transaction request ID

`VoidResponse`, `PostAuthResponse`, `IncrementalAuthResponse` and `AbortResponse` return `getOriginalTransactionId()` / `getOriginalTransactionRequestId()` instead of a reference order ID, and `TipAdjustResponse` returns the original transaction IDs plus `getTipAmount()`.

## Exception Handling

The SDK throws two types of exceptions:

- **SunbayNetworkException**: Network-related errors (connection timeout, network error, etc.)
- **SunbayBusinessException**: Business logic errors (parameter validation, API business errors, etc.)

Always catch `SunbayNetworkException` before `SunbayBusinessException`:

```php
try {
    $response = $client->sale($request);
    // Handle success
} catch (SunbayNetworkException $e) {
    // Network exception (e.g., connection timeout, network error)
    echo "Network Error: " . $e->getMessage() . "\n";
    if ($e->isRetryable()) {
        // Can retry
    }
} catch (SunbayBusinessException $e) {
    // Business exception (e.g., insufficient funds, parameter error)
    echo "API Error: " . $e->getErrorCode() . " - " . $e->getMessage() . "\n";
    if ($e->getTraceId() !== null) {
        echo "Trace ID: " . $e->getTraceId() . "\n";
    }
}
```

## Configuration

```php
use Psr\Log\LoggerInterface;

$client = NexusClient::builder()
    ->apiKey('sk_test_xxx')
    ->baseUrl('https://open.sunbay.us')  // Default: https://open.sunbay.us
    ->connectTimeout(10000)               // Default: 10000ms (10 seconds)
    ->readTimeout(30000)                  // Default: 30000ms (30 seconds)
    ->maxRetries(3)                       // Default: 3 retries for GET requests
    ->maxTotal(200)                       // Default: 200 (max total connections in pool)
    ->maxPerRoute(200)                    // Default: 200 (max connections per host)
    ->logger($logger)                     // Optional: PSR-3 logger for request/response logging
    ->build();
```

## Logging

The SDK supports PSR-3 compatible loggers for recording HTTP requests and responses. You can use any PSR-3 compatible logging library:

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$logger = new Logger('sunbay-sdk');
$logger->pushHandler(new StreamHandler('path/to/your.log', Logger::INFO));

$client = NexusClient::builder()
    ->apiKey('sk_test_xxx')
    ->logger($logger)  // Optional: omit to disable logging
    ->build();
```

## Enums

The SDK provides type-safe enums for common payment-related values. These enums help prevent invalid values and provide better IDE support:

### Available Enums

- **`SignatureEntryLocation`** - Top-level `signatureEntryLocation` (ON_SCREEN, ON_RECEIPT)
- **`SignatureConfigEntryLocation`** - `signatureConfig.entryLocation` (ON_SCREEN, ON_RECEIPT, NONE)
- **`PrintReceiptOption`** - `printReceipt` (NONE, MERCHANT, CUSTOMER, BOTH, AUTO)

### Usage Example

```php
use Sunmi\Sunbay\Nexus\Enum\PrintReceiptOption;
use Sunmi\Sunbay\Nexus\Model\Common\PaymentMethodInfo;

// Use enums only for fields whose value set is defined by the contract
$printReceipt = PrintReceiptOption::AUTO;

// Fields without a contract value set (paymentMethod.category, transactionStatus,
// transactionType, entryMode, cardNetworkType, authenticationMethod, ...) are plain
// nullable strings; the SDK does not validate their values, so unknown values from
// the API are passed through.
$paymentMethod = new PaymentMethodInfo(category: 'CARD');
```

**Note:** Fields that have no fixed value set in the contract (transaction status/type, card network type, entry mode, authentication method, payment method category/subId) use `?string` in request/response models and have no enum classes.

## Requirements

- PHP 8.1 or higher
- Guzzle HTTP 7.5+
- PSR-3 Logger (optional)

## License

MIT License
