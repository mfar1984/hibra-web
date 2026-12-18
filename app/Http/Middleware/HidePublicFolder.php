<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * On hosting where an outer .htaccess maps the site into public/, an address such as
 * /public/ would otherwise open the same page again. The folder is not part of the
 * site, so it answers as a page that does not exist.
 */
class HidePublicFolder
{
    public function handle(Request $request, Closure $next): Response
    {
        $asked = parse_url((string) $request->server('REQUEST_URI'), PHP_URL_PATH) ?? '';

        if (preg_match('#^/public(/|$)#i', $asked)) {
            abort(404);
        }

        return $next($request);
    }
}
