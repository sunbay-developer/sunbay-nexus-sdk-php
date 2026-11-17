<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Enum;

/**
 * signatureConfig.entryLocation enum (ON_SCREEN, ON_RECEIPT, NONE).
 * The top-level signatureEntryLocation field uses SignatureEntryLocation instead.
 *
 * @author andy.li, kiro
 * @since 2026-11-17
 */
enum SignatureConfigEntryLocation: string
{
    /**
     * Terminal screen signature
     */
    case ON_SCREEN = 'ON_SCREEN';

    /**
     * Receipt signature
     */
    case ON_RECEIPT = 'ON_RECEIPT';

    /**
     * No signature required
     */
    case NONE = 'NONE';
}
