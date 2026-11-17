<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Request;

use Sunmi\Sunbay\Nexus\Enum\PrintReceiptOption;
use Sunmi\Sunbay\Nexus\Model\Common\PostAuthAmount;
use Sunmi\Sunbay\Nexus\Model\Common\PostAuthTipConfig;

/**
 * Post authorization request
 *
 * @author Andy Li
 * @since 2025-12-19
 */
class PostAuthRequest
{
    public function __construct(
        ?string $appId = null,
        ?string $merchantId = null,
        ?string $originalTransactionId = null,
        ?string $originalTransactionRequestId = null,
        ?string $transactionRequestId = null,
        ?PostAuthAmount $amount = null,
        ?string $description = null,
        ?string $terminalSn = null,
        ?string $attach = null,
        ?string $notifyUrl = null,
        ?PrintReceiptOption $printReceipt = null,
        ?bool $pushToTerminal = null,
        ?PostAuthTipConfig $tipConfig = null,
        ?string $terminalEventNotifyUrl = null
    ) {
        if ($appId !== null) $this->setAppId($appId);
        if ($merchantId !== null) $this->setMerchantId($merchantId);
        if ($originalTransactionId !== null) $this->setOriginalTransactionId($originalTransactionId);
        if ($originalTransactionRequestId !== null) $this->setOriginalTransactionRequestId($originalTransactionRequestId);
        if ($transactionRequestId !== null) $this->setTransactionRequestId($transactionRequestId);
        if ($amount !== null) $this->setAmount($amount);
        if ($description !== null) $this->setDescription($description);
        if ($terminalSn !== null) $this->setTerminalSn($terminalSn);
        if ($attach !== null) $this->setAttach($attach);
        if ($notifyUrl !== null) $this->setNotifyUrl($notifyUrl);
        if ($printReceipt !== null) $this->setPrintReceipt($printReceipt);
        if ($pushToTerminal !== null) $this->setPushToTerminal($pushToTerminal);
        if ($tipConfig !== null) $this->setTipConfig($tipConfig);
        if ($terminalEventNotifyUrl !== null) $this->setTerminalEventNotifyUrl($terminalEventNotifyUrl);
    }

    private ?string $appId = null;
    private ?string $merchantId = null;
    private ?string $originalTransactionId = null;
    private ?string $originalTransactionRequestId = null;
    private ?string $transactionRequestId = null;
    private ?PostAuthAmount $amount = null;
    private ?string $description = null;
    /** Terminal serial number. Required only when pushToTerminal = true; omit when pushToTerminal = false. */
    private ?string $terminalSn = null;
    private ?string $attach = null;
    private ?string $notifyUrl = null;
    /** Receipt print option. NONE/MERCHANT/CUSTOMER/BOTH. Default: NONE */
    private ?PrintReceiptOption $printReceipt = null;
    /** Whether to push the transaction to the terminal. Default: true */
    private ?bool $pushToTerminal = null;
    /** Tip configuration */
    private ?PostAuthTipConfig $tipConfig = null;
    /** Terminal event async notify URL. Receive real-time terminal status events (card swipe, signature, print, etc.) during a transaction */
    private ?string $terminalEventNotifyUrl = null;

    // Getters and setters
    public function getAppId(): ?string { return $this->appId; }
    public function setAppId(?string $appId): self { $this->appId = $appId; return $this; }

    public function getMerchantId(): ?string { return $this->merchantId; }
    public function setMerchantId(?string $merchantId): self { $this->merchantId = $merchantId; return $this; }

    public function getOriginalTransactionId(): ?string { return $this->originalTransactionId; }
    public function setOriginalTransactionId(?string $originalTransactionId): self { $this->originalTransactionId = $originalTransactionId; return $this; }

    public function getOriginalTransactionRequestId(): ?string { return $this->originalTransactionRequestId; }
    public function setOriginalTransactionRequestId(?string $originalTransactionRequestId): self { $this->originalTransactionRequestId = $originalTransactionRequestId; return $this; }

    public function getTransactionRequestId(): ?string { return $this->transactionRequestId; }
    public function setTransactionRequestId(?string $transactionRequestId): self { $this->transactionRequestId = $transactionRequestId; return $this; }

    public function getAmount(): ?PostAuthAmount { return $this->amount; }
    public function setAmount(?PostAuthAmount $amount): self { $this->amount = $amount; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description; return $this; }

    public function getTerminalSn(): ?string { return $this->terminalSn; }
    public function setTerminalSn(?string $terminalSn): self { $this->terminalSn = $terminalSn; return $this; }

    public function getAttach(): ?string { return $this->attach; }
    public function setAttach(?string $attach): self { $this->attach = $attach; return $this; }

    public function getNotifyUrl(): ?string { return $this->notifyUrl; }
    public function setNotifyUrl(?string $notifyUrl): self { $this->notifyUrl = $notifyUrl; return $this; }

    public function getPrintReceipt(): ?PrintReceiptOption { return $this->printReceipt; }
    public function setPrintReceipt(?PrintReceiptOption $printReceipt): self { $this->printReceipt = $printReceipt; return $this; }

    public function getPushToTerminal(): ?bool { return $this->pushToTerminal; }
    public function setPushToTerminal(?bool $pushToTerminal): self { $this->pushToTerminal = $pushToTerminal; return $this; }

    public function getTipConfig(): ?PostAuthTipConfig { return $this->tipConfig; }
    public function setTipConfig(?PostAuthTipConfig $tipConfig): self { $this->tipConfig = $tipConfig; return $this; }

    public function getTerminalEventNotifyUrl(): ?string { return $this->terminalEventNotifyUrl; }
    public function setTerminalEventNotifyUrl(?string $terminalEventNotifyUrl): self { $this->terminalEventNotifyUrl = $terminalEventNotifyUrl; return $this; }

    public static function builder(): PostAuthRequestBuilder
    {
        return new PostAuthRequestBuilder();
    }
}

class PostAuthRequestBuilder
{
    private PostAuthRequest $postAuthRequest;

    public function __construct()
    {
        $this->postAuthRequest = new PostAuthRequest();
    }

    public function appId(?string $appId): self { $this->postAuthRequest->setAppId($appId); return $this; }
    public function merchantId(?string $merchantId): self { $this->postAuthRequest->setMerchantId($merchantId); return $this; }
    public function originalTransactionId(?string $originalTransactionId): self { $this->postAuthRequest->setOriginalTransactionId($originalTransactionId); return $this; }
    public function originalTransactionRequestId(?string $originalTransactionRequestId): self { $this->postAuthRequest->setOriginalTransactionRequestId($originalTransactionRequestId); return $this; }
    public function transactionRequestId(?string $transactionRequestId): self { $this->postAuthRequest->setTransactionRequestId($transactionRequestId); return $this; }
    public function amount(?PostAuthAmount $amount): self { $this->postAuthRequest->setAmount($amount); return $this; }
    public function description(?string $description): self { $this->postAuthRequest->setDescription($description); return $this; }
    public function terminalSn(?string $terminalSn): self { $this->postAuthRequest->setTerminalSn($terminalSn); return $this; }
    public function attach(?string $attach): self { $this->postAuthRequest->setAttach($attach); return $this; }
    public function notifyUrl(?string $notifyUrl): self { $this->postAuthRequest->setNotifyUrl($notifyUrl); return $this; }
    public function printReceipt(?PrintReceiptOption $printReceipt): self { $this->postAuthRequest->setPrintReceipt($printReceipt); return $this; }
    public function pushToTerminal(?bool $pushToTerminal): self { $this->postAuthRequest->setPushToTerminal($pushToTerminal); return $this; }
    public function tipConfig(?PostAuthTipConfig $tipConfig): self { $this->postAuthRequest->setTipConfig($tipConfig); return $this; }
    public function terminalEventNotifyUrl(?string $terminalEventNotifyUrl): self { $this->postAuthRequest->setTerminalEventNotifyUrl($terminalEventNotifyUrl); return $this; }

    public function build(): PostAuthRequest
    {
        return $this->postAuthRequest;
    }
}

