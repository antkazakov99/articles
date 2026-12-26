<?php

declare(strict_types=1);

use Smarty\Smarty;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

$smarty = new Smarty();
$smarty->setTemplateDir($root . '/templates');
$smarty->setCompileDir($root . '/storage/templates_c');

$smarty->assign('title', 'Hello World');
$smarty->display('pages/index.tpl');