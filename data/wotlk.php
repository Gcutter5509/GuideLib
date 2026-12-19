<?php
declare(strict_types=1);

// Гайды для WoW 3.3.5a Wrath of the Lich King.
// Поля: name, class, icon (иконка Wowhead), role (tank|healer|ranged|melee), description, url.

return [
    // Воин
    [
        'name'        => 'Армс Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'melee',
        'description' => 'Ближний бой с двуручным оружием, кровотечениями и Смертельным ударом. Повышает физический урон рейда по цели и хорош при частой смене целей.',
        'url'         => 'https://wow-sirus.com/gaydy/arms-var-335-pve-gayd-voin-oruzhie.html',
    ],
    [
        'name'        => 'Фури Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'melee',
        'description' => 'Ближний бой с двумя оружиями и частыми мощными атаками. Билд раскрывается в затяжных боях с боссами.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/voin/furi-var-335-pve-gayd-neistovstvo.html',
    ],
    [
        'name'        => 'Прот Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'tank',
        'description' => 'Танк со щитом и высокой бронёй, который гасит урон блоком и мощными защитными кулдаунами. Отлично держит угрозу на одной цели.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/voin/proto-var-335-pve-gayd-zaschita.html',
    ],

    // Охотник
    [
        'name'        => 'ММ Охотник',
        'class'       => 'Охотник',
        'icon'        => 'classicon_hunter',
        'role'        => 'ranged',
        'description' => 'Дальний физический урон с упором на точные выстрелы. Подходит для стабильного нанесения урона на дистанции.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/ohotnik/mm-hant-3-3-5-pve-gayd-strelba.html',
    ],
    [
        'name'        => 'Сурв Охотник',
        'class'       => 'Охотник',
        'icon'        => 'classicon_hunter',
        'role'        => 'ranged',
        'description' => 'Дальний бой с Разрывным выстрелом и ловушками. Один из самых сильных и простых в освоении билдов охотника в рейдах.',
        'url'         => 'https://wow-sirus.com/gaydy/surv-hant-335-pve-gayd-vyzhivanie.html',
    ],

    // Друид
    [
        'name'        => 'Баланс Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'ranged',
        'description' => 'Заклинатель дальнего боя с периодическим уроном и сильными звёздными заклинаниями. Эффективен в длительных боях.',
        'url'         => 'https://wow-sirus.com/gaydy/sova-335-pve-gayd-druid-balans.html',
    ],
    [
        'name'        => 'Ферал Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'melee',
        'description' => 'Ближний бой в облике кошки с кровотечениями и завершающими приёмами. Требует следить за таймингами, но даёт высокий урон.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/druid/druid-feral-kot-335-pve-gayd-sila-zverya.html',
    ],
    [
        'name'        => 'Танк Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'tank',
        'description' => 'Танк в облике медведя с огромным запасом здоровья и брони. Хорошо держит как одну цель, так и группы противников.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/druid-tank-335-gayd-pve-sila-zverya.html',
    ],
    [
        'name'        => 'Рестор Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'healer',
        'description' => 'Целитель, который поддерживает группу периодическим лечением. Хорошо справляется с постепенным входящим уроном.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=370',
    ],

    // Паладин
    [
        'name'        => 'Холи Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'healer',
        'description' => 'Целитель с мощным прямым лечением и Частицей Света на танке. Лучший выбор, чтобы держать основную цель под большим уроном.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/paladin/holi-pal-335-pve-gayd-svet.html',
    ],
    [
        'name'        => 'Ретро Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'melee',
        'description' => 'Ближний бой со священным уроном и мощными завершающими атаками. Универсальный урон и полезная поддержка группы.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/paladin/retri-pal-335-pve-gayd-vozdayanie.html',
    ],
    [
        'name'        => 'Защитный Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'tank',
        'description' => 'Танк с сильной защитой и набором инструментов для контроля противников. Подходит для подземелий и рейдов.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=304041',
    ],

    // Разбойник
    [
        'name'        => 'Комбат Разбойник',
        'class'       => 'Разбойник',
        'icon'        => 'classicon_rogue',
        'role'        => 'melee',
        'description' => 'Быстрый ближний бой с упором на непрерывные атаки. Особенно силён при стабильном контакте с целью.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/razboynik/kombat-roga-3-3-5-pve-gayd-boy.html',
    ],
    [
        'name'        => 'Мути Разбойник',
        'class'       => 'Разбойник',
        'icon'        => 'classicon_rogue',
        'role'        => 'melee',
        'description' => 'Билд с кинжалами, ядами и мощными атаками по уязвимым целям. Награждает за грамотное поддержание эффектов.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=126874',
    ],

    // Маг
    [
        'name'        => 'Аркан Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Взрывной магический урон с управлением запасом маны. Позволяет быстро усиливать урон в нужный момент.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/mag/arkan-mag-335-pve-gayd-taynaya-magiya.html',
    ],
    [
        'name'        => 'Фаер Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Огненные заклинания с высоким уроном и частыми критическими ударами. Силен в боях с подходящими условиями.',
        'url'         => 'https://www.allmmorpg.ru/wow/wotlk/64095-faer-mag-pve-guide-wotlk/',
    ],
    [
        'name'        => 'Фрост Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Ледяные заклинания сочетают урон и контроль противников. Гайд описывает применение специализации в ПВЕ.',
        'url'         => 'https://ezwow.org/topic/87715-gajd-frost-pve-mag-frost-pve-mage-wotlk-335/',
    ],

    // Чернокнижник
    [
        'name'        => 'Афли Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Проклятия и периодический урон тьмой, которые нужно держать на цели. Силён в долгих боях и на добивании боссов.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/afli-lok-335-gayd-pve-koldovstvo.html',
    ],
    [
        'name'        => 'Демон Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Урон тьмой и огнём при поддержке демонического спутника. Билд усиливает группу и стабильно атакует цель.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/demon-lok-335-pve-gayd-chernoknizhnik.html',
    ],
    [
        'name'        => 'Дестро Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Прямой магический урон с сильными огненными заклинаниями. Хороший выбор для активной ротации и урона по боссу.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/lok/destro-lok-335-pve-gayd-razrushenie.html',
    ],

    // Жрец
    [
        'name'        => 'ШП Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'ranged',
        'description' => 'Тёмная магия и периодический урон с дополнительной поддержкой группы. Поддерживает стабильное давление на цели.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/prist/shp-prist-335-pve-gayd-tma.html',
    ],
    [
        'name'        => 'ДЦ Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'healer',
        'description' => 'Защитное лечение через щиты и предотвращение урона. Помогает группе переживать опасные механики.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/dc-prist-335-gayd-pve-poslushanie.html',
    ],
    [
        'name'        => 'ХП Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'healer',
        'description' => 'Гибкий целитель с быстрым лечением отдельных игроков и восстановлением здоровья группы. Подходит для разных ситуаций.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=350169',
    ],

    // Рыцарь смерти
    [
        'name'        => 'Анхоли ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'melee',
        'description' => 'Болезни, прислужник и периодический урон создают сильное давление на цель. Билд раскрывается в продолжительном бою.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=655891',
    ],
    [
        'name'        => 'Блад ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'tank',
        'description' => 'Танкование через рунические способности и мощное самоисцеление. Помогает выдерживать большой входящий урон.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/dk/blad-dk-335-pve-gayd-krov.html',
    ],
    [
        'name'        => 'Фрост ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'melee',
        'description' => 'Ледяной ближний бой с мощными ударами и сильным уроном по нескольким противникам. Использует одну или две руки.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=307438',
    ],

    // Шаман
    [
        'name'        => 'Элем Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'ranged',
        'description' => 'Дальние атаки молнией и огнём с поддержкой тотемов. Сочетает урон с полезными групповыми усилениями.',
        'url'         => 'https://wow-sirus.com/gaydy/wotlk/shaman/yelem-shaman-335-pve-gayd-stihii.html',
    ],
    [
        'name'        => 'Энх Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'melee',
        'description' => 'Ближний бой с оружием, магическими эффектами и тотемами. Наносит смешанный урон и усиливает союзников.',
        'url'         => 'https://forum.wowcircle.com/showthread.php?t=419089',
    ],
    [
        'name'        => 'Рестор Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'healer',
        'description' => 'Целитель с Цепным исцелением, Быстриной и полезными тотемами. Отлично справляется с уроном по всей группе или рейду.',
        'url'         => 'https://wow-sirus.com/gaydy/restor-shaman-335-pve-gayd-vosstanovlenie.html',
    ],
];
