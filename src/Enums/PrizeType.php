<?php

declare(strict_types=1);

namespace Digitonic\DrawHouse\Enums;

/**
 * `Prize.type` on charity-raffle games and live draws.
 *
 * DRAW for a prize won in the draw; otherwise INSTANT_ followed by the
 * prize's category (DrawHouse, December 2026). The API reference once listed
 * a plain INSTANT instead; it is kept so it still parses, but the live API
 * was not sending it when checked on 8 December 2026.
 */
enum PrizeType: string
{
    case DRAW = 'DRAW';
    case INSTANT = 'INSTANT';
    case INSTANT_CASH = 'INSTANT_CASH';
    case INSTANT_SITE_CREDIT = 'INSTANT_SITE_CREDIT';
    case INSTANT_PHYSICAL = 'INSTANT_PHYSICAL';

    /** As INSTANT_PHYSICAL; only the tax treatment at settlement differs. */
    case INSTANT_PHYSICAL_NO_VAT = 'INSTANT_PHYSICAL_NO_VAT';

    case INSTANT_VOUCHER = 'INSTANT_VOUCHER';

    /** As INSTANT_VOUCHER; only the tax treatment at settlement differs. */
    case INSTANT_VOUCHER_VAT = 'INSTANT_VOUCHER_VAT';

    public function isInstant(): bool
    {
        return $this !== self::DRAW;
    }

    public function isDraw(): bool
    {
        return $this === self::DRAW;
    }

    /**
     * True for every INSTANT_* value.
     *
     * @deprecated The INSTANT_* values are current, not legacy. Use isInstant().
     */
    public function isLegacy(): bool
    {
        return $this !== self::DRAW && $this !== self::INSTANT;
    }
}
