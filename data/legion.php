<?php
declare(strict_types=1);

// Гайды для WoW 7.3.5 Legion.
// Поля: name, class, icon (иконка Wowhead), role (tank|healer|ranged|melee), description, url.

return [
    // Воин
    [
        'name'        => 'Армс Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'melee',
        'description' => 'Ближний бой с двуручным оружием и мощными ударами под Ударом колосса. Силён против одной цели и хорошо раскрывается на добивании.',
        'url'         => 'https://web.archive.org/web/20250913072951/https://www.allmmorpg.ru/wow/arms-war-pve-guide-legion/',
    ],
    [
        'name'        => 'Фури Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'melee',
        'description' => 'Ближний бой с двумя оружиями и постоянной генерацией ярости. Даёт высокий урон в режиме исступления и отлично чистит группы противников.',
        'url'         => 'https://web.archive.org/web/20250615013218/https://www.allmmorpg.ru/wow/fury-war-pve-gajd-legion/',
    ],
    [
        'name'        => 'Прот Воин',
        'class'       => 'Воин',
        'icon'        => 'classicon_warrior',
        'role'        => 'tank',
        'description' => 'Танк со щитом, который снижает урон блоком и Непроницаемым щитом. Надёжен в рейдах и хорошо держит большие группы врагов.',
        'url'         => 'https://web.archive.org/web/20250710195901/https://www.allmmorpg.ru/wow/woin-tank-pve-gajd-legion/',
    ],

    // Охотник
    [
        'name'        => 'БМ Охотник',
        'class'       => 'Охотник',
        'icon'        => 'classicon_hunter',
        'role'        => 'ranged',
        'description' => 'Дальний бой вместе с питомцами, которые наносят большую часть урона. Можно стрелять на ходу, поэтому билд очень мобильный.',
        'url'         => 'https://web.archive.org/web/20250616164602/https://www.allmmorpg.ru/wow/bm-hant-pve-gajd-legion/',
    ],
    [
        'name'        => 'ММ Охотник',
        'class'       => 'Охотник',
        'icon'        => 'classicon_hunter',
        'role'        => 'ranged',
        'description' => 'Дальний физический урон с упором на точные Прицельные выстрелы. Подходит для стабильного нанесения урона на дистанции.',
        'url'         => 'https://web.archive.org/web/20250914214623/https://www.allmmorpg.ru/wow/mm-hant-pve-gajd-legion/',
    ],
    [
        'name'        => 'Сурв Охотник',
        'class'       => 'Охотник',
        'icon'        => 'classicon_hunter',
        'role'        => 'melee',
        'description' => 'В Легионе — охотник ближнего боя с копьём, ловушками и питомцем. Наносит периодический урон и легко переключается между целями.',
        'url'         => 'https://web.archive.org/web/20250618182115/https://www.allmmorpg.ru/wow/surv-xant-pve-guide-legion/',
    ],

    // Друид
    [
        'name'        => 'Баланс Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'ranged',
        'description' => 'Заклинатель дальнего боя, сочетающий лунные и солнечные заклинания с периодическим уроном. Особенно силён в боях с несколькими целями.',
        'url'         => 'https://web.archive.org/web/20250424030748/https://www.allmmorpg.ru/wow/balans-druid-pve-guide-legion/',
    ],
    [
        'name'        => 'Ферал Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'melee',
        'description' => 'Ближний бой в облике кошки с кровотечениями и завершающими приёмами. Требует внимания к таймингам, но вознаграждает высоким уроном.',
        'url'         => 'https://web.archive.org/web/20250914060817/https://www.allmmorpg.ru/wow/feral-druid-pve-gajd-legion/',
    ],
    [
        'name'        => 'Страж Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'tank',
        'description' => 'Танк в облике медведя с огромным запасом здоровья и сильным самолечением. Устойчив к магическому урону и прост в освоении.',
        'url'         => 'https://web.archive.org/web/20250916225650/https://www.allmmorpg.ru/wow/strazh-druid-tank-pve-gajd-legion/',
    ],
    [
        'name'        => 'Рестор Друид',
        'class'       => 'Друид',
        'icon'        => 'classicon_druid',
        'role'        => 'healer',
        'description' => 'Целитель, который поддерживает группу периодическим лечением. Хорошо справляется с постепенным входящим уроном.',
        'url'         => 'https://web.archive.org/web/20250911032440/https://www.allmmorpg.ru/wow/restor-druid-pve-guide-legion/',
    ],

    // Паладин
    [
        'name'        => 'Холи Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'healer',
        'description' => 'Целитель с мощным прямым лечением и Частицей Света на основной цели. Отлично держит танков и вкладывается во всплески урона.',
        'url'         => 'https://web.archive.org/web/20250905153454/https://www.allmmorpg.ru/wow/holi-paladin-pve-gajd-legion/',
    ],
    [
        'name'        => 'Защитный Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'tank',
        'description' => 'Танк со щитом и священной магией, который лечит себя Светом Защитника. Хорошо собирает группы противников Щитом мстителя.',
        'url'         => 'https://web.archive.org/web/20250910020906/https://www.allmmorpg.ru/wow/paladin-tank-pve-gajd-legion/',
    ],
    [
        'name'        => 'Ретро Паладин',
        'class'       => 'Паладин',
        'icon'        => 'classicon_paladin',
        'role'        => 'melee',
        'description' => 'Ближний бой со священным уроном и мощными завершающими атаками за Силу Света. Универсальный урон и полезная поддержка группы.',
        'url'         => 'https://web.archive.org/web/20250913055644/https://www.allmmorpg.ru/wow/retri-paladin-pve-gajd-legion/',
    ],

    // Разбойник
    [
        'name'        => 'Мути Разбойник',
        'class'       => 'Разбойник',
        'icon'        => 'classicon_rogue',
        'role'        => 'melee',
        'description' => 'Ближний бой с ядами и кровотечениями, которые наносят урон со временем. Особенно силён в затяжных боях с боссами.',
        'url'         => 'https://web.archive.org/web/20251009074746/https://www.allmmorpg.ru/wow/muti-roga-pve-gajd-legion/',
    ],
    [
        'name'        => 'Аутлоу Разбойник',
        'class'       => 'Разбойник',
        'icon'        => 'classicon_rogue',
        'role'        => 'melee',
        'description' => 'Ближний бой с пистолетом и абордажным крюком, усиленный случайными бонусами Броска костей. Стабильный урон и высокая подвижность.',
        'url'         => 'https://web.archive.org/web/20250516164532/https://www.allmmorpg.ru/wow/golovorez-roga-pve-gajd-legion/',
    ],
    [
        'name'        => 'ШД Разбойник',
        'class'       => 'Разбойник',
        'icon'        => 'classicon_rogue',
        'role'        => 'melee',
        'description' => 'Ближний бой из теней с Танцем теней и Теневыми клинками. Наносит сильный урон короткими всплесками.',
        'url'         => 'https://web.archive.org/web/20250615031600/https://www.allmmorpg.ru/wow/shd-roga-pve-gajd-legion/',
    ],

    // Маг
    [
        'name'        => 'Аркан Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Заклинатель тайной магии, который копит и тратит заряды и ману. Даёт мощный взрывной урон во время Мощи тайной магии.',
        'url'         => 'https://web.archive.org/web/20250914062842/https://www.allmmorpg.ru/wow/klassy/mag/arkan-mag-pve-gajd-legion/',
    ],
    [
        'name'        => 'Фаер Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Заклинатель огня, построенный на критических ударах и Огненной глыбе. Отлично раскрывается во время Возгорания.',
        'url'         => 'https://web.archive.org/web/20250906132321/https://www.allmmorpg.ru/wow/klassy/mag/faer-mag-pve-gajd-legion/',
    ],
    [
        'name'        => 'Фрост Маг',
        'class'       => 'Маг',
        'icon'        => 'classicon_mage',
        'role'        => 'ranged',
        'description' => 'Заклинатель льда с Ледяными копьями и Ледяными пальцами. Стабильный урон, хороший контроль и урон по нескольким целям.',
        'url'         => 'https://web.archive.org/web/20250913082823/https://www.allmmorpg.ru/wow/klassy/mag/frost-mag-pve-gajd-legion/',
    ],

    // Чернокнижник
    [
        'name'        => 'Афли Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Мастер проклятий и периодического урона, который тратит осколки душ на Нестабильное колдовство. Силён против нескольких целей.',
        'url'         => 'https://web.archive.org/web/20250710194758/https://www.allmmorpg.ru/wow/afli-lok-pve-gajd-legion/',
    ],
    [
        'name'        => 'Демон Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Призыватель, который сражается вместе с армией демонов. Урон растёт вместе с числом призванных помощников.',
        'url'         => 'https://web.archive.org/web/20250914051017/https://www.allmmorpg.ru/wow/demonolog-pve-guide-legion/',
    ],
    [
        'name'        => 'Дестро Чернокнижник',
        'class'       => 'Чернокнижник',
        'icon'        => 'classicon_warlock',
        'role'        => 'ranged',
        'description' => 'Заклинатель огня Скверны с мощными Стрелами Хаоса. Наносит взрывной урон по одной и двум целям.',
        'url'         => 'https://web.archive.org/web/20250917234050/https://www.allmmorpg.ru/wow/destro-lok-pve-gajd-legion/',
    ],

    // Жрец
    [
        'name'        => 'ДЦ Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'healer',
        'description' => 'Целитель, который лечит союзников через Искупление, нанося урон врагам. Отлично предотвращает урон щитами.',
        'url'         => 'https://web.archive.org/web/20250620044857/https://www.allmmorpg.ru/wow/dc-prist-pve-gajd-legion/',
    ],
    [
        'name'        => 'ХП Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'healer',
        'description' => 'Целитель Света с сильным лечением по площади и Словами Света. Хорошо справляется с большим уроном по всему рейду.',
        'url'         => 'https://web.archive.org/web/20250918001800/https://www.allmmorpg.ru/wow/holi-prist-pve-gajd-legion/',
    ],
    [
        'name'        => 'ШП Жрец',
        'class'       => 'Жрец',
        'icon'        => 'classicon_priest',
        'role'        => 'ranged',
        'description' => 'Заклинатель тёмной магии, который накапливает Безумие в облике Бездны. Урон растёт по ходу боя, поэтому силён в затяжных схватках.',
        'url'         => 'https://web.archive.org/web/20250906132048/https://www.allmmorpg.ru/wow/shp-pve-guide-legion/',
    ],

    // Рыцарь смерти
    [
        'name'        => 'Блад ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'tank',
        'description' => 'Танк, который выживает за счёт самолечения Ударом смерти и Костяного щита. Надёжен в подземельях и рейдах.',
        'url'         => 'https://web.archive.org/web/20250615030300/https://www.allmmorpg.ru/wow/blad-dk-tank-pve-guide-legion/',
    ],
    [
        'name'        => 'Фрост ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'melee',
        'description' => 'Ближний бой с двумя оружиями и мощными ледяными ударами. Даёт высокий урон во время Ледяного столпа.',
        'url'         => 'https://web.archive.org/web/20250807093348/https://www.allmmorpg.ru/wow/frost-dk-pve-gajd-legion/',
    ],
    [
        'name'        => 'Анхоли ДК',
        'class'       => 'Рыцарь смерти',
        'icon'        => 'spell_deathknight_classicon',
        'role'        => 'melee',
        'description' => 'Ближний бой с болезнями, гнойными ранами и армией нежити. Силён в затяжных боях и против нескольких целей.',
        'url'         => 'https://web.archive.org/web/20251012083409/https://www.allmmorpg.ru/wow/unholy-dk-pve-gajd-legion/',
    ],

    // Шаман
    [
        'name'        => 'Элем Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'ranged',
        'description' => 'Заклинатель стихий с молниями, лавой и Землетрясением. Хорошо наносит урон как по одной цели, так и по группам.',
        'url'         => 'https://web.archive.org/web/20250615032930/https://www.allmmorpg.ru/wow/elem-shaman-pve-gajd-legion/',
    ],
    [
        'name'        => 'Энх Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'melee',
        'description' => 'Ближний бой с двумя оружиями, усиленными силой стихий и Водоворотом. Быстрый и динамичный стиль игры.',
        'url'         => 'https://web.archive.org/web/20250615023758/https://www.allmmorpg.ru/wow/enh-shaman-pve-gajd-legion/',
    ],
    [
        'name'        => 'Рестор Шаман',
        'class'       => 'Шаман',
        'icon'        => 'classicon_shaman',
        'role'        => 'healer',
        'description' => 'Целитель с сильным лечением по группе и полезными тотемами. Хорошо справляется с большим уроном по рейду.',
        'url'         => 'https://web.archive.org/web/20250906141146/https://www.allmmorpg.ru/wow/restor-shaman-pve-gajd-legion/',
    ],

    // Монах
    [
        'name'        => 'Хмелевар Монах',
        'class'       => 'Монах',
        'icon'        => 'classicon_monk',
        'role'        => 'tank',
        'description' => 'Мастер хмелеварения, управляющий входящим уроном с помощью пошатывания и крепких настоев. Мобильный и надежный танк для подземелий и рейдов.',
        'url'         => 'https://web.archive.org/web/20250913082634/https://www.allmmorpg.ru/wow/monax-xmelevar-pve-gajd-legion/',
    ],
    [
        'name'        => 'Ткач туманов Монах',
        'class'       => 'Монах',
        'icon'        => 'classicon_monk',
        'role'        => 'healer',
        'description' => 'Целитель, сочетающий целительные туманы и энергию Ци для эффективного восстановления здоровья группы и одиночных целей.',
        'url'         => 'https://web.archive.org/web/20250905162526/https://www.allmmorpg.ru/wow/monax-tkach-tumanov-xil-pve-guide/',
    ],
    [
        'name'        => 'Танцующий с ветром Монах',
        'class'       => 'Монах',
        'icon'        => 'classicon_monk',
        'role'        => 'melee',
        'description' => 'Мастер рукопашного боя с высокой подвижностью и комбинациями ударов. Наносит отличный урон как по одной цели, так и по группам врагов.',
        'url'         => 'https://web.archive.org/web/20251009172657/https://www.allmmorpg.ru/wow/monax-tancuyushhij-s-vetrom-pve-gajd-legion/',
    ],

    // Охотник на демонов
    [
        'name'        => 'Хавок ДХ',
        'class'       => 'Охотник на демонов',
        'icon'        => 'classicon_demonhunter',
        'role'        => 'melee',
        'description' => 'Ближний бой с очень высокой подвижностью и мощными атаками Скверны. Отлично подходит для урона по нескольким целям.',
        'url'         => 'https://web.archive.org/web/20250810011728/https://www.allmmorpg.ru/wow/oxotnik-na-demonov-istreblenie-legion-pve-gajd/',
    ],
    [
        'name'        => 'Вендженс ДХ',
        'class'       => 'Охотник на демонов',
        'icon'        => 'classicon_demonhunter',
        'role'        => 'tank',
        'description' => 'Танк, который снижает урон Демоническими шипами и лечится от фрагментов душ. Очень мобильный и простой в освоении.',
        'url'         => 'https://web.archive.org/web/20250209152418/https://www.allmmorpg.ru/wow/oxotnik-na-demonov-mest-tank-legion-gajd/',
    ],
];
