<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Terminal record returned by the v2 merchant terminals query (GET /v2/merchant/terminal/query).
 * Unlike TerminalItem (v1), the serial number field is `terminalSn` instead of `sn`.
 *
 * @author andy.li, kiro
 * @since 2026-11-17
 */
class TerminalRecordV2
{
    public function __construct(
        ?string $terminalId = null,
        ?string $terminalSn = null,
        ?string $vendor = null,
        ?string $model = null,
        ?string $createTime = null,
        ?array $tidList = null
    ) {
        if ($terminalId !== null) $this->setTerminalId($terminalId);
        if ($terminalSn !== null) $this->setTerminalSn($terminalSn);
        if ($vendor !== null) $this->setVendor($vendor);
        if ($model !== null) $this->setModel($model);
        if ($createTime !== null) $this->setCreateTime($createTime);
        if ($tidList !== null) $this->setTidList($tidList);
    }

    /** Terminal ID */
    private ?string $terminalId = null;
    /** Terminal serial number */
    private ?string $terminalSn = null;
    /** Device vendor / manufacturer */
    private ?string $vendor = null;
    /** Device model */
    private ?string $model = null;
    /** Time the terminal was bound to the merchant (ISO 8601) */
    private ?string $createTime = null;
    /**
     * TIDs assigned to this terminal by each payment channel (Processor).
     * @var TerminalTidItem[]|null
     */
    private ?array $tidList = null;

    public function getTerminalId(): ?string { return $this->terminalId; }
    public function setTerminalId(?string $terminalId): self { $this->terminalId = $terminalId; return $this; }

    public function getTerminalSn(): ?string { return $this->terminalSn; }
    public function setTerminalSn(?string $terminalSn): self { $this->terminalSn = $terminalSn; return $this; }

    public function getVendor(): ?string { return $this->vendor; }
    public function setVendor(?string $vendor): self { $this->vendor = $vendor; return $this; }

    public function getModel(): ?string { return $this->model; }
    public function setModel(?string $model): self { $this->model = $model; return $this; }

    public function getCreateTime(): ?string { return $this->createTime; }
    public function setCreateTime(?string $createTime): self { $this->createTime = $createTime; return $this; }

    /** @return TerminalTidItem[]|null */
    public function getTidList(): ?array { return $this->tidList; }
    /** @param TerminalTidItem[]|null $tidList */
    public function setTidList(?array $tidList): self { $this->tidList = $tidList; return $this; }
}
