<?php

namespace ArvinPass\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class ArvinPass extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'arvinpass';
    }
}
