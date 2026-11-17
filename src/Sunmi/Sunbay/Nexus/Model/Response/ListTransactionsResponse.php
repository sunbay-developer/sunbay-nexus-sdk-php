<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Response;

use Sunmi\Sunbay\Nexus\Model\Common\BaseResponse;

/**
 * List transactions response
 *
 * @since 2026-10-14
 */
class ListTransactionsResponse extends BaseResponse
{
    /**
     * Transaction records on the current page
     * @var \Sunmi\Sunbay\Nexus\Model\Common\TransactionRecord[]|null
     */
    private ?array $records = null;

    /**
     * Opaque pagination token for retrieving the next page.
     * Only present when more records are available; absence indicates the end of the list.
     */
    private ?string $nextToken = null;

    /** @return \Sunmi\Sunbay\Nexus\Model\Common\TransactionRecord[]|null */
    public function getRecords(): ?array { return $this->records; }
    /** @param \Sunmi\Sunbay\Nexus\Model\Common\TransactionRecord[]|null $records */
    public function setRecords(?array $records): self { $this->records = $records; return $this; }

    public function getNextToken(): ?string { return $this->nextToken; }
    public function setNextToken(?string $nextToken): self { $this->nextToken = $nextToken; return $this; }
}
