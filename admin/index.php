<?php

declare(strict_types=1);

use Xmf\Repository\EntityRepository;
use XoopsModules\Toolshed\Tool;

require dirname(__DIR__, 3) . '/include/cp_header.php';
require dirname(__DIR__) . '/autoload.php';

$tools = new EntityRepository($xoops->db(), Tool::class);
$all   = $tools->count();
$lent  = $tools->count($tools->query()->where('borrower_id', '>', 0));
$late  = $tools->count($tools->query()->where('borrower_id', '>', 0)->where('due_at', '<', time()));

$xoops->header();
$xoops->admin()->home(
    numbers: [
        _AM_TOOLSHED_TOOLS => $all,
        _AM_TOOLSHED_FREE  => $all - $lent,
        _AM_TOOLSHED_LENT  => $lent,
    ],
    attention: $late === 0 ? [] : [
        ['label' => _AM_TOOLSHED_LATE, 'url' => '../index.php', 'count' => $late],
    ],
);
$xoops->footer();
