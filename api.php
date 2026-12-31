<?php

declare(strict_types=1);

use Xmf\Event\EventBus;
use Xmf\Event\ListenerProvider;
use Xmf\Http\Message\HttpRequest;
use Xmf\Http\Middleware\ExceptionToResponse;
use Xmf\Http\Middleware\Pipeline;
use Xmf\Http\Middleware\SilenceDebugLogger;
use Xmf\Repository\EntityRepository;
use XoopsModules\Toolshed\Api\JsonOnly;
use XoopsModules\Toolshed\Api\MembersOnly;
use XoopsModules\Toolshed\Api\RefusalToResponse;
use XoopsModules\Toolshed\Api\ToolApi;
use XoopsModules\Toolshed\TellOtherModules;
use XoopsModules\Toolshed\TellTheOwner;
use XoopsModules\Toolshed\Tool;
use XoopsModules\Toolshed\ToolBorrowed;

require dirname(__DIR__, 2) . '/mainfile.php';
require __DIR__ . '/autoload.php';

$listeners = new ListenerProvider();
$listeners->addListener(ToolBorrowed::class, new TellTheOwner());
$listeners->addListener(ToolBorrowed::class, new TellOtherModules());

$tools    = new EntityRepository($xoops->db(), Tool::class, new EventBus($listeners));
$memberId = $xoops->user()->id();

$pipeline = new Pipeline([
    new SilenceDebugLogger(),
    new ExceptionToResponse(static fn(string $id, Throwable $error) => error_log("Tool Shed, error $id: $error")),
    new MembersOnly($memberId),
    new JsonOnly(),
    new RefusalToResponse(),
]);

$pipeline->handle(HttpRequest::fromGlobals(), new ToolApi($tools, $memberId)->answer(...))->emit();
