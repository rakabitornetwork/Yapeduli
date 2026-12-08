<?php

namespace App\Support;

use Illuminate\Http\Request;

/**
 * The visitor's address for statistics and display.
 *
 * Behind Cloudflare and NAT the connecting address is only the router's, while Cloudflare passes
 * the real one in a header. Anyone reaching the server directly can forge that header, so this
 * must never be used for security decisions such as rate limiting.
 */
class VisitorIp
{
    public static function from(Request $request): ?string
    {
        $forwarded = (string) $request->header('CF-Connecting-IP');

        return filter_var($forwarded, FILTER_VALIDATE_IP) !== false ? $forwarded : $request->ip();
    }
}
