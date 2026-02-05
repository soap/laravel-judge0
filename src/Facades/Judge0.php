<?php

namespace Soap\Judge0\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Soap\Judge0\Judge0
 */
class Judge0 extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Soap\Judge0\Judge0::class;
    }
}
