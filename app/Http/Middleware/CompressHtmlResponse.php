<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Gzips HTML pages when the web server does not, as under `php artisan serve`.
 * A server that compresses itself (Apache mod_deflate) skips responses that already carry Content-Encoding.
 */
class CompressHtmlResponse
{
    private const MIN_BYTES = 1024;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldCompress($request, $response)) {
            return $response;
        }

        $content = $response->getContent();
        if ($content === false || strlen($content) < self::MIN_BYTES) {
            return $response;
        }

        $response->setContent(gzencode($content, 6));
        $response->headers->set('Content-Encoding', 'gzip');
        $response->headers->remove('Content-Length');
        $response->setVary('Accept-Encoding', false);

        return $response;
    }

    private function shouldCompress(Request $request, Response $response): bool
    {
        return function_exists('gzencode')
            && ! $response instanceof BinaryFileResponse
            && ! $response instanceof StreamedResponse
            && ! $response->headers->has('Content-Encoding')
            && str_starts_with((string) $response->headers->get('Content-Type'), 'text/html')
            && str_contains(strtolower((string) $request->header('Accept-Encoding')), 'gzip');
    }
}
