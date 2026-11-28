<?php

if (! function_exists('peso')) {
    /** Format an amount as Philippine pesos, e.g. ₱3,500 or ₱3,500.50. */
    function peso(float|int|string|null $amount): string
    {
        $amount = (float) $amount;
        $decimals = fmod($amount, 1.0) == 0.0 ? 0 : 2;
        $sign = $amount < 0 ? '−' : '';

        return $sign.'₱'.number_format(abs($amount), $decimals);
    }
}

if (! function_exists('ordinal_suffix')) {
    /** 1 → "st", 2 → "nd", 11 → "th", 23 → "rd". */
    function ordinal_suffix(int $n): string
    {
        if (in_array($n % 100, [11, 12, 13], true)) {
            return 'th';
        }

        return match ($n % 10) {
            1 => 'st',
            2 => 'nd',
            3 => 'rd',
            default => 'th',
        };
    }
}
