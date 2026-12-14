<?php

namespace App\Support;


//Format un nombre, entier pour un montant rond, a virgule sinon
class Money
{

    public static function format(int|float|string|null $amount): string{
    $amount = (float)$amount;
    $decimals = floor($amount) == $amount ? 0 : 2;

    return number_format($amount, $decimals, ',',' ')."\u{00A0} CHF";
    }

}