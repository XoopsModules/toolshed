<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

/** Lets other modules know about a borrowed tool. */
final readonly class TellOtherModules
{
    public function __invoke(ToolBorrowed $event): void
    {
        \XoopsPreload::getInstance()->triggerEvent('toolshed.tool.borrowed', $event);
    }
}
