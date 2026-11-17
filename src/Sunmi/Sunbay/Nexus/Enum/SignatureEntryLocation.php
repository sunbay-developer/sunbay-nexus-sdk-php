<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Enum;

/**
 * Top-level signatureEntryLocation enum (ON_SCREEN, ON_RECEIPT).
 * For signatureConfig.entryLocation use SignatureConfigEntryLocation
 *
 * @author Andy Li
 * @since 2026-07-07
 */
enum SignatureEntryLocation: string
{
    /**
     * Terminal screen signature
     */
    case ON_SCREEN = 'ON_SCREEN';

    /**
     * Receipt signature
     */
    case ON_RECEIPT = 'ON_RECEIPT';
}
