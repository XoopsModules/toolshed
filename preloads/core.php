<?php

declare(strict_types=1);

use Xmf\Repository\EntityRepository;
use XoopsModules\Toolshed\Tool;

require_once dirname(__DIR__) . '/autoload.php';

/** XOOPS calls these methods when something happens in the core. */
final class ToolshedCorePreload extends XoopsPreloadItem
{
    /** An account was deleted: borrowed tools come back, and the member's own tools leave the shed. */
    public static function eventCoreBehaviorUserDelete(XoopsUser $user): void
    {
        $memberId = (int) $user->getVar('uid');
        $tools    = new EntityRepository($GLOBALS['xoopsDB'], Tool::class);

        foreach ($tools->findAll($tools->query()->where('borrower_id', '=', $memberId)) as $tool) {
            $tool->giveBack($memberId);
            $tools->save($tool);
        }
        foreach ($tools->findAll($tools->query()->where('owner_id', '=', $memberId)) as $tool) {
            $tools->delete($tool);
        }
    }
}
