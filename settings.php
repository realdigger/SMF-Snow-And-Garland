<?php
/**
 * Snow and Garland — installation defaults.
 *
 * @package SMF Snow and Garland
 * @version 1.4.2
 * @copyright Copyright (c) 2011-2026, digger
 * @link https://github.com/realdigger/SMF-Snow-And-Garland
 * @license BSD-3-Clause
 */

if (!defined('SMF')) {
    die;
}

global $modSettings;

$mod_settings = array(
    'SnowAndGarland_garland_enabled' => 1,
    'SnowAndGarland_garland_mobile_enabled' => 0,
    'SnowAndGarland_garland_garlandSize' => 'tiny',
    'SnowAndGarland_garland_sound_enabled' => 1,
    'SnowAndGarland_garland_top_offset' => 0,
    'SnowAndGarland_top_offset' => 50,
    'SnowAndGarland_snow_enabled' => 1,
    'SnowAndGarland_snow_mobile_enabled' => 0,
    'SnowAndGarland_snow_flakesMax' => 64,
    'SnowAndGarland_snow_flakesMaxActive' => 32,
    'SnowAndGarland_snow_followMouse' => 0,
    'SnowAndGarland_snow_snowColor' => '#fff',
    'SnowAndGarland_snow_flakeHeight' => 8,
    'SnowAndGarland_snow_useMeltEffect' => 1,
    'SnowAndGarland_snow_useTwinkleEffect' => 1,
    'SnowAndGarland_snow_snowStick' => 1,
    'SnowAndGarland_snow_vMaxX' => 8,
    'SnowAndGarland_snow_vMaxY' => 5,
    'SnowAndGarland_snow_zIndex' => 0,
);

$missing = array_diff_key($mod_settings, $modSettings);
if ($missing) {
    updateSettings($missing);
}
