<?php
/**
 * Snow and Garland — installation and removal hooks.
 *
 * @package SMF Snow and Garland
 * @version 1.4.3
 * @copyright Copyright (c) 2011-2026, digger
 * @link https://github.com/realdigger/SMF-Snow-And-Garland
 * @license BSD-3-Clause
 */

if (!defined('SMF')) {
    die;
}

global $context;

$hooks = array(
    'integrate_pre_include' => '$sourcedir/Mod-SnowAndGarland.php',
    'integrate_pre_load' => 'loadSnowAndGarlandHooks',
);

$call = empty($context['uninstalling']) ? 'add_integration_function' : 'remove_integration_function';
foreach ($hooks as $hook => $function) {
    $call($hook, $function);
}
