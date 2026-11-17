<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Tip configuration
 *
 * @author Andy Li
 * @since 2025-05-15
 */
class TipConfig
{
    public function __construct(
        ?bool $useHostConfig = null,
        ?bool $onScreenTip = null,
        ?string $tipMode = null,
        ?bool $tipWithTax = null,
        ?TipSuggestions $suggestions = null
    ) {
        if ($useHostConfig !== null) $this->setUseHostConfig($useHostConfig);
        if ($onScreenTip !== null) $this->setOnScreenTip($onScreenTip);
        if ($tipMode !== null) $this->setTipMode($tipMode);
        if ($tipWithTax !== null) $this->setTipWithTax($tipWithTax);
        if ($suggestions !== null) $this->setSuggestions($suggestions);
    }

    /**
     * Whether to use SUNBAY platform tip configuration.
     * When true, all other tipConfig parameters (onScreenTip, tipMode, tipWithTax, suggestions) are ignored.
     */
    private ?bool $useHostConfig = null;

    /**
     * Whether to show on-screen tip prompt
     */
    private ?bool $onScreenTip = null;

    /**
     * Tip mode: ON_SALE or AFTER_SALE
     */
    private ?string $tipMode = null;

    /**
     * Whether tip includes tax
     */
    private ?bool $tipWithTax = null;

    /**
     * Tip suggestions configuration
     */
    private ?TipSuggestions $suggestions = null;

    /**
     * Whether to allow tip adjustment after the transaction is completed.
     * When true, the tip amount can be adjusted via the Tip Adjust API after the transaction succeeds.
     */
    private ?bool $allowTipAdjustment = null;

    public function getUseHostConfig(): ?bool
    {
        return $this->useHostConfig;
    }

    public function setUseHostConfig(?bool $useHostConfig): self
    {
        $this->useHostConfig = $useHostConfig;
        return $this;
    }

    public function getOnScreenTip(): ?bool
    {
        return $this->onScreenTip;
    }

    public function setOnScreenTip(?bool $onScreenTip): self
    {
        $this->onScreenTip = $onScreenTip;
        return $this;
    }

    public function getTipMode(): ?string
    {
        return $this->tipMode;
    }

    public function setTipMode(?string $tipMode): self
    {
        $this->tipMode = $tipMode;
        return $this;
    }

    public function getTipWithTax(): ?bool
    {
        return $this->tipWithTax;
    }

    public function setTipWithTax(?bool $tipWithTax): self
    {
        $this->tipWithTax = $tipWithTax;
        return $this;
    }

    public function getSuggestions(): ?TipSuggestions
    {
        return $this->suggestions;
    }

    public function setSuggestions(?TipSuggestions $suggestions): self
    {
        $this->suggestions = $suggestions;
        return $this;
    }

    public function getAllowTipAdjustment(): ?bool
    {
        return $this->allowTipAdjustment;
    }

    public function setAllowTipAdjustment(?bool $allowTipAdjustment): self
    {
        $this->allowTipAdjustment = $allowTipAdjustment;
        return $this;
    }

    public static function builder(): TipConfigBuilder
    {
        return new TipConfigBuilder();
    }
}

class TipConfigBuilder
{
    private TipConfig $tipConfig;

    public function __construct()
    {
        $this->tipConfig = new TipConfig();
    }

    public function useHostConfig(?bool $useHostConfig): self
    {
        $this->tipConfig->setUseHostConfig($useHostConfig);
        return $this;
    }

    public function onScreenTip(?bool $onScreenTip): self
    {
        $this->tipConfig->setOnScreenTip($onScreenTip);
        return $this;
    }

    public function tipMode(?string $tipMode): self
    {
        $this->tipConfig->setTipMode($tipMode);
        return $this;
    }

    public function tipWithTax(?bool $tipWithTax): self
    {
        $this->tipConfig->setTipWithTax($tipWithTax);
        return $this;
    }

    public function suggestions(?TipSuggestions $suggestions): self
    {
        $this->tipConfig->setSuggestions($suggestions);
        return $this;
    }

    public function allowTipAdjustment(?bool $allowTipAdjustment): self
    {
        $this->tipConfig->setAllowTipAdjustment($allowTipAdjustment);
        return $this;
    }

    public function build(): TipConfig
    {
        return $this->tipConfig;
    }
}
