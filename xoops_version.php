<?php

$modversion['name']        = _MI_TOOLSHED_NAME;
$modversion['description'] = _MI_TOOLSHED_DESC;
$modversion['version']     = '1.0.0';
$modversion['author']      = 'XOOPS Project';
$modversion['license']     = 'GPL-2.0-or-later';
$modversion['module_website_url']  = 'https://xoops.org';
$modversion['module_website_name'] = 'XOOPS';
$modversion['dirname']     = 'toolshed';
$modversion['image']       = 'assets/images/logoModule.png';
$modversion['min_php']     = '8.4';
$modversion['min_xoops']   = '4.0.0';

$modversion['hasMain']    = 1;
$modversion['hasAdmin']   = 1;
$modversion['adminindex'] = 'admin/index.php';
$modversion['adminmenu']  = 'admin/menu.php';
$modversion['help']       = 'page=help';

$modversion['templates'] = [
    ['file' => 'toolshed_index.tpl', 'description' => ''],
];

$modversion['sqlfile']['mysql'] = 'sql/mysql.sql';
$modversion['tables']           = ['toolshed_tools'];
