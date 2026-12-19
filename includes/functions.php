<?php
declare(strict_types=1);

/** Экранирование для вывода в HTML. */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Настройки сайта (кешируются на время запроса). */
function config(): array
{
    static $config = null;
    return $config ??= require __DIR__ . '/config.php';
}

/** Список гайдов для версии игры. */
function load_guides(string $version): array
{
    $file = dirname(__DIR__) . '/data/' . $version . '.php';
    if (!preg_match('/^[a-z0-9_-]+$/', $version) || !is_file($file)) {
        throw new RuntimeException("Нет данных для версии «{$version}»");
    }
    return require $file;
}

/** URL иконки Wowhead. */
function icon_url(string $icon): string
{
    return config()['icon_base_url'] . rawurlencode($icon) . '.jpg';
}

/** Атрибут style с цветом класса (или пустая строка). */
function class_color_style(string $icon): string
{
    $color = config()['class_colors'][$icon] ?? null;
    return $color ? ' style="--class-color: ' . h($color) . '"' : '';
}

/** Иконка роли: SVG-щит для танков, эмодзи для остальных. */
function role_icon(string $role): string
{
    $icon = config()['roles'][$role]['icon'] ?? '';
    if ($icon === 'shield') {
        return '<svg class="role-icon-shield" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'
            . '<path d="M12 2L4 5v6.5C4 16.5 7.5 21 12 22c4.5-1 8-5.5 8-10.5V5l-8-3z" fill="#22303c" stroke="#121b22" stroke-width="1" stroke-linejoin="round"/>'
            . '<path d="M12 3.6L5.5 6v5.5c0 3.8 2.7 7.2 6.5 8.1 3.8-.9 6.5-4.3 6.5-8.2V6L12 3.6z" fill="#8fa1b3"/>'
            . '<path d="M12 3.6v13.6c3.8-.9 6.5-4.3 6.5-8.2V6L12 3.6z" fill="#677b8f"/>'
            . '<path d="M12 5.4L7 7.3v4.2c0 2.9 2.1 5.6 5 6.4 2.9-.8 5-3.5 5-6.4V7.3L12 5.4z" fill="#e2edf7"/>'
            . '<path d="M12 5.4v10.6c2.9-.8 5-3.5 5-6.4V7.3L12 5.4z" fill="#b8c8d8"/>'
            . '</svg>';
    }
    return h($icon);
}

/**
 * Собирает страницу версии игры и выводит её.
 * Роль из ?role= фильтрует карточки на сервере (работает и без JavaScript).
 */
function render_version_page(string $version): void
{
    $config = config();
    $site = $config['versions'][$version] ?? null;
    if ($site === null) {
        throw new RuntimeException("Неизвестная версия «{$version}»");
    }

    $guides = load_guides($version);
    $roles = $config['roles'];
    $activeRole = isset($_GET['role']) && is_string($_GET['role']) && isset($roles[$_GET['role']])
        ? $_GET['role']
        : 'all';

    // Первая карточка каждого класса получает якорь для навигации.
    $classAnchors = [];
    foreach ($guides as $i => $guide) {
        if (!isset($classAnchors[$guide['class']])) {
            $classAnchors[$guide['class']] = ['id' => 'class-' . count($classAnchors), 'icon' => $guide['icon'], 'index' => $i];
        }
    }

    header('Content-Type: text/html; charset=UTF-8');
    require dirname(__DIR__) . '/templates/page.php';
}
