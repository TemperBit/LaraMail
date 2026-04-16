<?php

namespace TemperBit\LaraMail\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \TemperBit\LaraMail\LaraMail
 */
class LaraMail extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \TemperBit\LaraMail\LaraMail::class;
    }
}
