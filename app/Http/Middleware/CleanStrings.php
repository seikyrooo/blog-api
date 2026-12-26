<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TransformsRequest;

/**
 * JSON cannot hold invalid UTF-8, so one post saved with it would break the
 * whole list of posts.
 */
class CleanStrings extends TransformsRequest
{
    protected function transform($key, $value)
    {
        return is_string($value) ? mb_scrub($value) : $value;
    }
}
