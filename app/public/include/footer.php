<?php

declare(strict_types=1);

use Smarty\Smarty;

/** @var Smarty $smarty */
$smarty = $data['smarty'];

$smarty->display('footer.tpl');
