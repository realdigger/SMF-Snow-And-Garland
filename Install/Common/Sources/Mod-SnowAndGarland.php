<?php
/**
 * Snow and Garland РІР‚вЂќ forum integration and settings.
 *
 * @package SMF Snow and Garland
 * @version 1.4.3
 * @copyright Copyright (c) 2011-2026, digger
 * @link https://github.com/realdigger/SMF-Snow-And-Garland
 * @license BSD-3-Clause
 */

if (!defined('SMF')) {
    die('Hacking attempt...');
}


/**
 * Load all needed hooks
 */
function loadSnowAndGarlandHooks()
{
    add_integration_function('integrate_admin_areas', 'addSnowAndGarlandAdminArea', false);
    add_integration_function('integrate_modify_modifications', 'addSnowAndGarlandAdminAction', false);
    add_integration_function('integrate_load_theme', 'loadSnowAndGarlandAssets', false);
    add_integration_function('integrate_menu_buttons', 'addSnowAndGarlandCopyright', false);
}

/**
 * Add mod copyright to the forum credits page
 */
function addSnowAndGarlandCopyright()
{
    global $context;

    if (!empty($context['current_action']) && $context['current_action'] === 'credits') {
        $context['copyrights']['mods'][] = '<a href="https://github.com/realdigger/SMF-Snow-And-Garland" target="_blank">Snow and Garland</a> &copy; 2011-2026, digger';
    }
}

/**
 * Add mod admin area
 * @param $admin_areas
 */
function addSnowAndGarlandAdminArea(&$admin_areas)
{
    global $txt;
    loadLanguage('SnowAndGarland/SnowAndGarland', '', false);

    $admin_areas['config']['areas']['modsettings']['subsections']['snow_and_garland'] = array($txt['SnowAndGarland']);
}


/**
 * Add mod admin action
 * @param $subActions
 */
function addSnowAndGarlandAdminAction(&$subActions)
{
    $subActions['snow_and_garland'] = 'addSnowAndGarlandAdminSettings';
}


/**
 * Add mod settings area
 * @param bool $return_config
 * @return array
 */
function addSnowAndGarlandAdminSettings($return_config = false)
{
    global $txt, $scripturl, $context, $modSettings;
    loadLanguage('SnowAndGarland/SnowAndGarland', '', false);

    $context['page_title'] = $context['settings_title'] = $txt['SnowAndGarland'];
    $context['post_url'] = $scripturl . '?action=admin;area=modsettings;save;sa=snow_and_garland';

    $size_labels = array();
    foreach (snowAndGarlandSizes() as $size) {
        $size_labels[$size] = $txt['SnowAndGarland_size_' . $size];
    }

    $config_vars = array(
        array('check', 'SnowAndGarland_garland_enabled'),
        array('check', 'SnowAndGarland_garland_mobile_enabled'),
        array('check', 'SnowAndGarland_garland_sound_enabled'),
        array('int', 'SnowAndGarland_top_offset', 'postinput' => 'px'),
        array('int', 'SnowAndGarland_garland_top_offset', 'min' => -2147483648, 'postinput' => 'px'),
        array(
            'select',
            'SnowAndGarland_garland_garlandSize',
            $size_labels
        ),
        '',
        array('check', 'SnowAndGarland_snow_enabled'),
        array('check', 'SnowAndGarland_snow_mobile_enabled'),
        array('int', 'SnowAndGarland_snow_flakesMax', 'min' => 0, 'max' => 512),
        array('int', 'SnowAndGarland_snow_flakesMaxActive', 'min' => 0, 'max' => 512),
        array('check', 'SnowAndGarland_snow_followMouse'),
        array('text', 'SnowAndGarland_snow_snowColor', 'size' => 8),
        array('int', 'SnowAndGarland_snow_flakeHeight', 'min' => 0, 'max' => 100, 'postinput' => 'px'),
        array('text', 'SnowAndGarland_snow_snowCharacter', 'size' => 8, 'max_bytes' => 256),
        array('check', 'SnowAndGarland_snow_useMeltEffect'),
        array('check', 'SnowAndGarland_snow_useTwinkleEffect'),
        array('check', 'SnowAndGarland_snow_snowStick'),
        array('int', 'SnowAndGarland_snow_vMaxX', 'min' => 0, 'max' => 100),
        array('int', 'SnowAndGarland_snow_vMaxY', 'min' => 0, 'max' => 100),
        array('int', 'SnowAndGarland_snow_zIndex', 'min' => -2147483648, 'max' => 2147483647),
        array('text', 'SnowAndGarland_snow_targetElement', 'max_bytes' => 512),
    );

    if ($return_config) {
        return $config_vars;
    }

    if (isset($_GET['save'])) {
        checkSession();

        foreach ($config_vars as $setting) {
            if (!isset($setting[1]) || !isset($_POST[$setting[1]])) {
                continue;
            }

            $key = $setting[1];
            if (!is_string($_POST[$key])) {
                if ($setting[0] === 'check') {
                    $_POST[$key] = isset($modSettings[$key]) ? $modSettings[$key] : '';
                } else {
                    unset($_POST[$key]);
                }
                continue;
            }

            if ($setting[0] === 'int') {
                $value = (int) $_POST[$key];
                $_POST[$key] = min(isset($setting['max']) ? $setting['max'] : 2147483647, max(isset($setting['min']) ? $setting['min'] : 0, $value));
            } elseif ($setting[0] === 'text' && strlen($_POST[$key]) > (isset($setting['max_bytes']) ? $setting['max_bytes'] : 32)) {
                unset($_POST[$key]);
            }
        }

        $color = 'SnowAndGarland_snow_snowColor';
        if (isset($_POST[$color]) && $_POST[$color] !== '' && !preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/iD', $_POST[$color])) {
            unset($_POST[$color]);
        }

        saveDBSettings($config_vars);
        redirectexit('action=admin;area=modsettings;sa=snow_and_garland');
    }

    prepareDBSettingContext($config_vars);
}


function snowAndGarlandSizes()
{
    return array('micro', 'pico', 'tiny', 'small', 'medium', 'large');
}

/**
 * Load the enabled effects on themed HTML pages.
 */
function loadSnowAndGarlandAssets()
{
    global $modSettings, $context, $settings;

    if ((defined('WIRELESS') && WIRELESS) || isset($_REQUEST['xml'])) {
        return;
    }

    $mobile = isset($_SERVER['HTTP_USER_AGENT']) && preg_match('/mobile|android|iphone|ipod|ipad|opera m(ob|in)i/i', $_SERVER['HTTP_USER_AGENT']);
    $snow = !empty($modSettings['SnowAndGarland_snow_enabled']) && (!$mobile || !empty($modSettings['SnowAndGarland_snow_mobile_enabled']));
    $garland = !empty($modSettings['SnowAndGarland_garland_enabled']) && (!$mobile || !empty($modSettings['SnowAndGarland_garland_mobile_enabled']));
    if (!$snow && !$garland) {
        return;
    }

    $charset = $context['character_set'];
    $url = htmlspecialchars($settings['default_theme_url'] . '/lights/', ENT_QUOTES, $charset);

    if ($snow) {
        $count = isset($modSettings['SnowAndGarland_snow_flakesMax']) ? max(0, min(512, (int) $modSettings['SnowAndGarland_snow_flakesMax'])) : 64;
        $active = isset($modSettings['SnowAndGarland_snow_flakesMaxActive']) ? max(0, (int) $modSettings['SnowAndGarland_snow_flakesMaxActive']) : 32;
        $height = !empty($modSettings['SnowAndGarland_snow_flakeHeight']) ? max(1, min(100, (int) $modSettings['SnowAndGarland_snow_flakeHeight'])) : 8;
        $color = !empty($modSettings['SnowAndGarland_snow_snowColor']) ? $modSettings['SnowAndGarland_snow_snowColor'] : '#fff';
        $character = isset($modSettings['SnowAndGarland_snow_snowCharacter']) && $modSettings['SnowAndGarland_snow_snowCharacter'] !== '' ? $modSettings['SnowAndGarland_snow_snowCharacter'] : '&bull;';
        $target = isset($modSettings['SnowAndGarland_snow_targetElement']) ? $modSettings['SnowAndGarland_snow_targetElement'] : '';

        // Snowstorm reads the character as HTML. Escape markup while preserving existing character entities.
        $character = htmlspecialchars($character, ENT_QUOTES, $charset, false);
        $options = array(
            'flakesMax' => $count,
            'flakesMaxActive' => min($count, $active),
            'flakeHeight' => $height,
            'flakeWidth' => $height,
            'followMouse' => !empty($modSettings['SnowAndGarland_snow_followMouse']),
            'snowStick' => !empty($modSettings['SnowAndGarland_snow_snowStick']),
            'useMeltEffect' => !empty($modSettings['SnowAndGarland_snow_useMeltEffect']),
            'useTwinkleEffect' => !empty($modSettings['SnowAndGarland_snow_useTwinkleEffect']),
            'vMaxX' => !empty($modSettings['SnowAndGarland_snow_vMaxX']) ? max(1, min(100, (int) $modSettings['SnowAndGarland_snow_vMaxX'])) : 8,
            'vMaxY' => !empty($modSettings['SnowAndGarland_snow_vMaxY']) ? max(1, min(100, (int) $modSettings['SnowAndGarland_snow_vMaxY'])) : 5,
            'zIndex' => isset($modSettings['SnowAndGarland_snow_zIndex']) ? (int) $modSettings['SnowAndGarland_snow_zIndex'] : 0,
            'usePositionFixed' => false,
            'excludeMobile' => !$mobile,
        );

        if ($count && $active) {
            $context['insert_after_template'] .= '
<script id="snow-and-garland-snow" src="' . $url . 'snowstorm-min.js" data-color="' . htmlspecialchars($color, ENT_QUOTES, $charset) . '" data-character="' . htmlspecialchars($character, ENT_QUOTES, $charset) . '" data-target="' . htmlspecialchars($target, ENT_QUOTES, $charset) . '"></script>
<script>
    (function () {
        var script = document.getElementById("snow-and-garland-snow");
        var options = ' . json_encode($options) . ';
        var target = script.getAttribute("data-target");
        for (var option in options) {
            if (Object.prototype.hasOwnProperty.call(options, option))
                snowStorm[option] = options[option];
        }
        snowStorm.snowColor = script.getAttribute("data-color");
        snowStorm.snowCharacter = script.getAttribute("data-character");
        snowStorm.targetElement = document.getElementById(target) || (target === "document.documentElement" ? document.documentElement : document.body);
    })();
</script>';
        }
    }

    if (!$garland || empty($context['template_layers'])) {
        return;
    }

    $position = array_search('html', $context['template_layers'], true);
    if ($position === false || in_array('snow_and_garland', $context['template_layers'], true)) {
        return;
    }

    $sizes = snowAndGarlandSizes();
    $size = isset($modSettings['SnowAndGarland_garland_garlandSize']) ? $modSettings['SnowAndGarland_garland_garlandSize'] : '';
    $context['snow_and_garland'] = array(
        'size' => in_array($size, $sizes, true) ? $size : 'tiny',
        'url' => $url,
        'sound' => !empty($modSettings['SnowAndGarland_garland_sound_enabled']),
    );

    $offset = isset($modSettings['SnowAndGarland_top_offset']) ? (int) $modSettings['SnowAndGarland_top_offset'] : 50;
    $context['html_headers'] .= '
<link rel="stylesheet" media="screen" href="' . $url . 'christmaslights.css" />
<style>
    ' . ($offset > 0 ? 'body.snow-and-garland-lit { padding-top: ' . $offset . 'px !important; }' : '') . '
    #lights { top: ' . (int) (isset($modSettings['SnowAndGarland_garland_top_offset']) ? $modSettings['SnowAndGarland_garland_top_offset'] : 0) . 'px; }
</style>
<script src="' . $url . 'animation-min.js"></script>
<script src="' . $url . 'soundmanager2-nodebug-jsmin.js"></script>
<script src="' . $url . 'christmaslights.js"></script>';

    loadTemplate('SnowAndGarland');
    array_splice($context['template_layers'], $position + 1, 0, 'snow_and_garland');
}
