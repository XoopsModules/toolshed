<?php

declare(strict_types=1);

namespace XoopsModules\Toolshed;

/** Lets other modules know about a borrowed tool. The tool is lent already, so a fault in another module must not look like a failed loan. */
final readonly class TellOtherModules
{
    public function __invoke(ToolBorrowed $event): void
    {
        try {
            \XoopsPreload::getInstance()->triggerEvent('toolshed.tool.borrowed', $event);
        } catch (\Throwable $fault) {
            error_log('Tool Shed, another module did not take the news of a loan: ' . $fault);
        }
    }
}
