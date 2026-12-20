<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * JSON cannot hold invalid UTF-8, so one such post would break the whole feed.
 * PostgreSQL refuses it too, along with NUL characters.
 */
class CleanStrings extends TransformsRequest
{
    protected function transform($key, $value)
    {
        return is_string($value) ? str_replace("\0", '', mb_scrub($value)) : $value;
    }
}
