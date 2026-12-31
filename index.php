<?php

declare(strict_types=1);

use Xmf\Event\EventBus;
use Xmf\Event\ListenerProvider;
use Xmf\Repository\EntityRepository;
use Xmf\Repository\OptimisticLockException;
use Xmf\Request;
use XoopsModules\Toolshed\LoanRefused;
use XoopsModules\Toolshed\TellOtherModules;
use XoopsModules\Toolshed\TellTheOwner;
use XoopsModules\Toolshed\Tool;
use XoopsModules\Toolshed\ToolBorrowed;

require dirname(__DIR__, 2) . '/mainfile.php';
require __DIR__ . '/autoload.php';

$listeners = new ListenerProvider();
$listeners->addListener(ToolBorrowed::class, new TellTheOwner());
$listeners->addListener(ToolBorrowed::class, new TellOtherModules());

$tools   = new EntityRepository($xoops->db(), Tool::class, new EventBus($listeners));
$visitor = $xoops->user();

// Somebody pressed a button.
if ($xoops->received(message: _MD_TOOLSHED_TRY_AGAIN)) {
    if (!$visitor->isMember()) {
        $xoops->redirect(XOOPS_URL . '/user.php', _MD_TOOLSHED_SIGN_IN);
    }

    $action = Request::getCmd('action', '', 'POST');
    try {
        $tool = $action === 'offer'
            ? new Tool(Request::getString('name', '', 'POST'), $visitor->id())
            : $tools->find(Request::getInt('id', 0, 'POST'));
        if ($tool === null) {
            $xoops->redirect('index.php', _MD_TOOLSHED_UNKNOWN);
        }
        match ($action) {
            'borrow'   => $tool->lendTo($visitor->id(), time()),
            'giveback' => $tool->giveBack($visitor->id()),
            default    => null,
        };
        $tools->saveIfUnchanged($tool);
        $message = _MD_TOOLSHED_SAVED;
    } catch (LoanRefused $refused) {
        $message = constant('_MD_TOOLSHED_REFUSED_' . $refused->reason->value);
    } catch (OptimisticLockException) {
        $message = _MD_TOOLSHED_CHANGED; // Two members pressed the button in the same second.
    }
    $xoops->redirect('index.php', $message);
}

// Everybody sees the list.
$page = $xoops->header('toolshed_index.tpl');
$page->assign([
    'tools' => $tools->findAll($tools->query()->orderBy('name')->limit(200)),
    'me'    => $visitor->id(),
]);
$xoops->footer();
