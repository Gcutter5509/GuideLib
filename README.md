# GuideLib — сборник ПВЕ-гайдов для WoW

Сайт на PHP (8.0+), без фреймворков и базы данных.

## Структура

```
index.php            страница WotLK 3.3.5a
legion.php           страница Legion 7.3.5
data/wotlk.php       гайды WotLK
data/legion.php      гайды Legion
includes/config.php  версии игры, роли, цвета классов, Telegram
includes/functions.php
templates/page.php   HTML-шаблон страницы
assets/              style.css, app.js, icon.svg
```

Карточки собираются на сервере. `assets/app.js` только фильтрует по роли без перезагрузки
и переключает версию. Без JavaScript фильтр работает через ссылки `?role=tank|healer|ranged|melee`.

## Как добавить гайд

Добавьте элемент в `data/<версия>.php` рядом с остальными гайдами того же класса:

```php
[
    'name'        => 'Прот Воин',
    'class'       => 'Воин',
    'icon'        => 'classicon_warrior',   // иконка Wowhead, задаёт и цвет класса
    'role'        => 'tank',                // tank | healer | ranged | melee
    'description' => 'Короткое описание билда.',
    'url'         => 'https://...',
],
```

## Новая версия игры

1. Создайте `data/<ключ>.php`.
2. Добавьте версию в `versions` в `includes/config.php`.
3. Создайте страницу `<ключ>.php` по образцу `legion.php`.

## Локальный запуск

```bash
php -S localhost:8000
```

## Vercel

Vercel запускает PHP через общественный рантайм [vercel-php](https://github.com/juicyfx/vercel-php).
Страницы для него — тонкие обёртки в `api/`, маршруты описаны в `vercel.json`.

```bash
npx vercel --prod
```

## Другие хостинги

На Apache стартовую страницу, редиректы со старых `.html` и запрет доступа к служебным папкам
настраивает `.htaccess`. На nginx эти правила нужно прописать в конфиге самому.
