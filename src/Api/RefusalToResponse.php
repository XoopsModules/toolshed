<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed\Api;

use Xmf\Api\ApiResponse;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Message\HttpResponse;
use Xmf\Http\Middleware\MiddlewareInterface;
use Xmf\Repository\OptimisticLockException;
use XoopsModules\Toolshed\LoanRefused;
use XoopsModules\Toolshed\Refusal;

/** The shed says no: tell the program why. */
final readonly class RefusalToResponse implements MiddlewareInterface
{
    public function process(HttpRequest $request, \Closure $next): HttpResponse
    {
        try {
            return $next($request);
        } catch (LoanRefused $refused) {
            $reason = $refused->reason->value;
            $status = $refused->reason === Refusal::BadName ? 422 : 409;

            return $this->no($reason, constant('_MD_TOOLSHED_REFUSED_' . $reason), $status);
        } catch (OptimisticLockException) {
            return $this->no('CHANGED', _MD_TOOLSHED_CHANGED, 409);
        }
    }

    private function no(string $reason, string $message, int $status): HttpResponse
    {
        return (new ApiResponse(false, ['reason' => $reason], $message, $status))->toHttpResponse();
    }
}
