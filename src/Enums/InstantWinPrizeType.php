<?php

declare(strict_types=1);

namespace Digitonic\DrawHouse\Enums;

/**
 * `prizeType` of an `instant_win.revealed` event.
 */
enum InstantWinPrizeType: string
{
    case INSTANT_CASH = 'INSTANT_CASH';
    case INSTANT_SITE_CREDIT = 'INSTANT_SITE_CREDIT';
    case INSTANT_PHYSICAL = 'INSTANT_PHYSICAL';
    case INSTANT_PHYSICAL_NO_VAT = 'INSTANT_PHYSICAL_NO_VAT';
    case INSTANT_VOUCHER = 'INSTANT_VOUCHER';
    case INSTANT_VOUCHER_VAT = 'INSTANT_VOUCHER_VAT';
}
