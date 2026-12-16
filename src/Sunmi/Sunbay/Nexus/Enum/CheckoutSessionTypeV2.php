<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Enum;

/**
 * Checkout session type for POST /v2/checkout/session/create
 *
 * @author andy.li, kiro
 * @since 2026-12-01
 */
enum CheckoutSessionTypeV2: string
{
    /**
     * Hosted payment page
     */
    case HOSTED_PAGE = 'hosted_page';

    /**
     * Element payment component
     */
    case ELEMENT = 'element';

    /**
     * Native SDK
     */
    case SDK = 'sdk';
}
