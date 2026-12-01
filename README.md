[![GitHub release](https://img.shields.io/github/release/realdigger/SMF-Snow-And-Garland.svg)](https://github.com/realdigger/SMF-Snow-And-Garland/releases)
[![GitHub downloads](https://img.shields.io/github/downloads/realdigger/SMF-Snow-And-Garland/total)](https://github.com/realdigger/SMF-Snow-And-Garland/releases)
[![SMF](https://img.shields.io/badge/SMF-2.0-blue.svg?style==flat)](https://simplemachines.org)
[![SMF](https://img.shields.io/badge/SMF-2.1-blue.svg?style==flat)](https://simplemachines.org)
[![Hooks](https://img.shields.io/badge/hooks%20only-✓-blue.svg?style==flat)]()
[![License: BSD 3-Clause](https://img.shields.io/badge/license-BSD%203--Clause-blue)](LICENSE)

# Snow and Garland for SMF
* **Author:** digger
* **Package version:** 1.4.3
* **License:** [BSD 3-Clause](LICENSE)
* **Compatible with:** SMF 2.0, SMF 2.1
* **Hooks only:** Yes
* **Languages:** English, Russian, Latin American Spanish

## Installation
Install the `SMF-` prefixed `tar.gz` or `.zip` archive through the SMF Package Manager. To upgrade, uninstall the previous version before installing this one. Record your settings before removing version 1.4.1 or earlier. Versions 1.4.2 and later keep settings on uninstall.

Configure the effects under **Administration > Configuration > Modification Settings > Snow and Garland**.

## PHP requirements

- **SMF 2.0:** PHP 5.4 or later for the mod.
- **SMF 2.1:** PHP 7.1 or later for the mod.

Your PHP version must also meet the requirements of your exact SMF release.

## Description

Snow and Garland adds two independent effects to forum pages. On desktop, both are enabled by default. On mobile, each effect has its own switch and is off by default.

### Interactive garland

- The bulbs blink along the top of the page. Hover over one or click it to break it, with a burst of fragments and an optional glass-breaking sound.
- Choose one of six bulb sizes (16, 32, 50, 64, 72, or 96 px). The default is 50 px.
- Adjust the vertical position of the garland and the space above the forum content separately.

### Snowfall

- Set the total number of snowflakes and how many can be moving at once. The defaults are 64 total and up to 32 moving. Set either count to 0 to hide the snow.
- Choose the flake character, size, and color. The default is a white bullet (`•`) in an 8 px box. Enter a character such as `*` or an HTML entity such as `&bull;`.
- Set the horizontal and vertical speeds separately. You can also make the snowfall follow the mouse pointer.
- Toggle melting, twinkling, and accumulation at the bottom independently.
- Leave the target blank for snowfall across the page, or enter an element ID such as `header` to limit it to that part of the page. If the element is missing, snow falls across the page. Use the CSS `z-index` setting to control the snow's position relative to other layers.

The snow effect uses the BSD-licensed [Snowstorm script](https://github.com/scottschiller/snowstorm/).

## Установка
Установите архив `tar.gz` или `.zip` с префиксом `SMF-` через менеджер пакетов SMF. Перед обновлением удалите прежнюю версию. Если установлена версия 1.4.1 или старее, сначала запишите настройки. Начиная с 1.4.2 настройки сохраняются при удалении.

Настройки доступны в разделе **Администрирование > Конфигурация > Настройки модификаций > Снег и гирлянда**.

## Требования к PHP

- **SMF 2.0:** для мода требуется PHP 5.4 или новее.
- **SMF 2.1:** для мода требуется PHP 7.1 или новее.

Версия PHP также должна соответствовать требованиям установленного выпуска SMF.


## Описание

Мод добавляет на страницы форума два независимых эффекта. На компьютере оба включены по умолчанию. На мобильных устройствах снег и гирлянда по умолчанию выключены, каждый эффект можно включить отдельно.

### Интерактивная гирлянда

- Лампочки мигают вдоль верхнего края страницы. Наведите указатель или нажмите на лампочку, чтобы разбить её. Осколки разлетаются, а звук разбитого стекла можно отключить в настройках.
- Доступны шесть размеров лампочек (16, 32, 50, 64, 72 и 96 пикселей). По умолчанию выбран размер 50 пикселей.
- Положение гирлянды по вертикали и верхний отступ содержимого форума настраиваются отдельно.

### Снегопад

- Можно задать общее число снежинок и число движущихся одновременно. По умолчанию их 64, из них до 32 могут двигаться. Если задать ноль в любом из этих полей, снег скрывается.
- Можно выбрать символ, размер и цвет снежинки. По умолчанию используется белая точка (`•`) в области размером 8 пикселей. Введите символ, например `*`, или HTML-сущность, например `&bull;`.
- Скорость по горизонтали и по вертикали настраивается отдельно. При желании можно включить движение снега за указателем мыши.
- Таяние, мерцание и накопление снежинок внизу можно включать и выключать независимо.
- Оставьте поле области снегопада пустым, чтобы снег шёл по всей странице, или введите ID элемента, например `header`. Если элемент отсутствует, снег идёт по всей странице. Параметр CSS `z-index` задаёт положение слоя снега относительно других элементов.

Для снегопада используется [скрипт Snowstorm](https://github.com/scottschiller/snowstorm/) под лицензией BSD.

[![Snow and Garland preview](assets/snow-and-garland-preview.png)](https://cloud.githubusercontent.com/assets/1187218/20356015/c0328fc0-ac3c-11e6-8860-315f3ebfee36.png)
