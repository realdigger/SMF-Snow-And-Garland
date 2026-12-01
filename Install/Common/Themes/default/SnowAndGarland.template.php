<?php
/**
 * Snow and Garland вЂ” garland template.
 *
 * @package SMF Snow and Garland
 * @version 1.4.2
 * @copyright Copyright (c) 2011-2026, digger
 * @link https://github.com/realdigger/SMF-Snow-And-Garland
 * @license BSD-3-Clause
 */

function template_snow_and_garland_above()
{
    global $context;

    $garland = $context['snow_and_garland'];
    echo '
<div id="lights" data-size="', $garland['size'], '" data-url="', $garland['url'], '"></div>
<script>
    (function () {
        var lights = document.getElementById("lights");
        var sound = ', $garland['sound'] ? 'true' : 'false', ';
        var start = function () {
            snowAndGarlandInit(lights, sound);
        };
        if (!sound) {
            start();
            return;
        }
        soundManager.setup({
            flashVersion: 9,
            preferFlash: false,
            url: lights.getAttribute("data-url"),
            onready: start,
            ontimeout: start
        });
    })();
</script>';
}

function template_snow_and_garland_below()
{
}
