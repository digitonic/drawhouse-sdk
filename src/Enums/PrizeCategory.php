<?php

declare(strict_types=1);

namespace Digitonic\DrawHouse\Enums;

/**
 * `Prize.category`. DrawHouse set one of these on every prize.
 */
enum PrizeCategory: string
{
    case PHYSICAL = 'PHYSICAL';

    /** As PHYSICAL; only the tax treatment at settlement differs. */
    case PHYSICAL_NO_VAT = 'PHYSICAL_NO_VAT';

    case CASH = 'CASH';
    case SITE_CREDIT = 'SITE_CREDIT';
    case VOUCHER = 'VOUCHER';

    /** As VOUCHER; only the tax treatment at settlement differs. */
    case VOUCHER_VAT = 'VOUCHER_VAT';
}
