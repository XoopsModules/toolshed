<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed\Api;

use Xmf\Api\ApiResponse;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Message\HttpResponse;
use Xmf\Http\Middleware\MiddlewareInterface;

/** A change has to be JSON. A form on another website cannot send that. */
final readonly class JsonOnly implements MiddlewareInterface
{
    public function process(HttpRequest $request, \Closure $next): HttpResponse
    {
        if ($request->isMethod('GET')) {
            return $next($request);
        }

        $type = strtolower(trim(explode(';', $request->header('content-type', ''))[0]));
        if ($type !== 'application/json') {
            return (new ApiResponse(false, null, 'Please send application/json.', 415))->toHttpResponse();
        }
        if ($request->attribute(HttpRequest::INVALID_BODY) === true) {
            return (new ApiResponse(false, null, 'This is no valid JSON.', 400))->toHttpResponse();
        }

        return $next($request);
    }
}
