<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * Merchant terminals query response (v2)
 *
 * Note: Unlike v1, this response does NOT echo merchantId back.
 * The terminal list field is named `records` (v1 uses `terminals`).
 *
 * @since 2026-10-14
 */
class MerchantTerminalsV2QueryResponse extends BaseResponse
{
    /**
     * Opaque pagination token for retrieving the next page.
     * Only present when more terminals are available; absence indicates the end of the list.
     */
    private ?string $nextToken = null;

    /**
     * Terminals on the current page
     * @var \Sunmi\Sunbay\Nexus\Model\Common\TerminalRecordV2[]|null
     */
    private ?array $records = null;

    public function getNextToken(): ?string { return $this->nextToken; }
    public function setNextToken(?string $nextToken): self { $this->nextToken = $nextToken; return $this; }

    /** @return \Sunmi\Sunbay\Nexus\Model\Common\TerminalRecordV2[]|null */
    public function getRecords(): ?array { return $this->records; }
    /** @param \Sunmi\Sunbay\Nexus\Model\Common\TerminalRecordV2[]|null $records */
    public function setRecords(?array $records): self { $this->records = $records; return $this; }
}
