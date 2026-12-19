<?php
declare(strict_types=1);

/**
 * Общие настройки сайта: версии игры, роли и цвета классов.
 * Сами гайды лежат в data/<версия>.php.
 */

return [
    // Версии игры. Ключ — идентификатор версии (имя файла в data/).
    'versions' => [
        'wotlk' => [
            'label'      => '3.3.5a WotLK',
            'page'       => 'index.php',
            'title'      => 'Сборник гайдов для WoW 3.3.5',
            'eyebrow'    => 'ПВЕ · Wrath of the Lich King',
            'expansion'  => 'wotlk',
            'telegram'   => 'g_cutter',
        ],
        'legion' => [
            'label'      => '7.3.5 Legion',
            'page'       => 'legion.php',
            'title'      => 'Сборник гайдов для WoW 7.3.5 Legion',
            'eyebrow'    => 'ПВЕ · Legion 7.3.5',
            'expansion'  => 'legion',
            'telegram'   => 'g_cutter',
        ],
    ],

    // Роли: ключ используется в данных и в адресе (?role=tank).
    'roles' => [
        'tank'   => ['label' => 'Танк',    'icon' => 'shield'],
        'healer' => ['label' => 'Саппорт', 'icon' => '💚'],
        'ranged' => ['label' => 'РДД',     'icon' => '🏹'],
        'melee'  => ['label' => 'АДД',     'icon' => '⚔️'],
    ],

    // Иконки берутся с Wowhead по имени файла иконки.
    'icon_base_url' => 'https://wow.zamimg.com/images/wow/icons/large/',

    // Цвета классов WoW в спокойных тонах для светлой темы.
    'class_colors' => [
        'classicon_warrior'           => '#8c6239',
        'classicon_paladin'           => '#a63a6a',
        'classicon_hunter'            => '#4a7318',
        'classicon_rogue'             => '#8a7312',
        'classicon_priest'            => '#4a5b6d',
        'spell_deathknight_classicon' => '#a81e32',
        'classicon_shaman'            => '#155da1',
        'classicon_mage'              => '#1a759c',
        'classicon_warlock'           => '#5c488a',
        'classicon_monk'              => '#0b7a48',
        'classicon_druid'             => '#b85400',
        'classicon_demonhunter'       => '#7c259c',
    ],
];
