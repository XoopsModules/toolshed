<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed\Api;

use Xmf\Api\ApiResponse;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Message\HttpResponse;
use Xmf\Http\Middleware\MiddlewareInterface;

/** Everybody may look. Only members may change something. */
final readonly class MembersOnly implements MiddlewareInterface
{
    public function __construct(private int $memberId)
    {
    }

    public function process(HttpRequest $request, \Closure $next): HttpResponse
    {
        if ($this->memberId === 0 && !$request->isMethod('GET')) {
            return (new ApiResponse(false, null, _MD_TOOLSHED_SIGN_IN, 401))->toHttpResponse();
        }

        return $next($request);
    }
}
