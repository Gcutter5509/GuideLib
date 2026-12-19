<?php
/**
 * Шаблон страницы со списком гайдов.
 *
 * @var string $version
 * @var array  $site
 * @var array  $config
 * @var array  $guides
 * @var array  $roles
 * @var string $activeRole
 * @var array  $classAnchors
 */
$anchorByIndex = array_column($classAnchors, 'id', 'index');
$visibleCount = 0;
?>
<!DOCTYPE html>
<html lang="ru" data-expansion="<?= h($site['expansion']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f2ea">
    <link rel="icon" type="image/svg+xml" href="assets/icon.svg">
    <title><?= h($site['title']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700&family=Philosopher:wght@400;700&display=swap">
    <link rel="stylesheet" href="assets/style.css?v=<?= filemtime(dirname(__DIR__) . '/assets/style.css') ?>">
    <script src="assets/app.js?v=<?= filemtime(dirname(__DIR__) . '/assets/app.js') ?>" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <div class="header-brand">
                <img
                    class="site-icon"
                    src="https://img.icons8.com/win10/1200/world-of-warcraft.jpg"
                    alt="Эмблема World of Warcraft"
                >
                <h1 class="site-title">
                    <span class="site-title-text">Сборник гайдов для WoW</span>
                    <span class="version-select-wrap">
                        <select id="version-select" class="version-select" aria-label="Выберите версию WoW">
<?php foreach ($config['versions'] as $key => $item): ?>
                            <option value="<?= h($item['page']) ?>"<?= $key === $version ? ' selected' : '' ?>><?= h($item['label']) ?></option>
<?php endforeach; ?>
                        </select>
                        <svg class="version-select-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M7 10l5 5 5-5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                        </svg>
                    </span>
                </h1>
            </div>
        </div>
    </header>

    <div class="role-filters" id="role-filters" aria-label="Фильтр по роли">
        <div class="role-filters-content">
            <a class="role-btn<?= $activeRole === 'all' ? ' active' : '' ?>" data-role="all" href="<?= h($site['page']) ?>">Все</a>
<?php foreach ($roles as $key => $role): ?>
            <a class="role-btn<?= $activeRole === $key ? ' active' : '' ?>" data-role="<?= h($key) ?>" href="<?= h($site['page']) ?>?role=<?= h($key) ?>"><?= role_icon($key) ?> <?= h($role['label']) ?></a>
<?php endforeach; ?>
        </div>
    </div>

    <nav class="class-nav" id="class-nav" aria-label="Переход к гайдам по классам">
<?php foreach ($classAnchors as $className => $anchor): ?>
        <a class="class-nav-link" href="#<?= h($anchor['id']) ?>" title="<?= h($className) ?>" aria-label="Перейти к гайдам класса «<?= h($className) ?>»"<?= class_color_style($anchor['icon']) ?>><img src="<?= h(icon_url($anchor['icon'])) ?>" alt="" loading="lazy"></a>
<?php endforeach; ?>
    </nav>

    <main>
        <section class="guide-section" aria-labelledby="guides-title">
            <div class="section-heading">
                <p class="eyebrow"><?= h($site['eyebrow']) ?></p>
                <h2 id="guides-title">Билды для классов</h2>
                <p class="section-description">Выберите специализацию, чтобы открыть подробный гайд по популярному билду класса.</p>
                <p class="contact-note">Сообщить о багах и своих пожеланиях можно мне в Telegram: <a href="https://t.me/<?= h($site['telegram']) ?>" target="_blank" rel="noopener noreferrer">@<?= h($site['telegram']) ?></a></p>
            </div>
            <div class="guide-grid" id="guide-list" aria-label="Список гайдов">
<?php foreach ($guides as $i => $guide):
    $visible = $activeRole === 'all' || $guide['role'] === $activeRole;
    if ($visible) {
        $visibleCount++;
    }
?>
                <a class="guide-card"<?= isset($anchorByIndex[$i]) ? ' id="' . h($anchorByIndex[$i]) . '"' : '' ?> href="<?= h($guide['url']) ?>" target="_blank" rel="noopener noreferrer" data-role="<?= h($guide['role']) ?>"<?= class_color_style($guide['icon']) ?><?= $visible ? '' : ' hidden' ?>>
                    <span class="guide-role-badge" aria-label="<?= h($roles[$guide['role']]['label'] ?? '') ?>"><?= role_icon($guide['role']) ?></span>
                    <img class="guide-icon" src="<?= h(icon_url($guide['icon'])) ?>" alt="" loading="lazy">
                    <div class="guide-card-text">
                        <span class="guide-class"><?= h($guide['class']) ?></span>
                        <span class="guide-name"><?= h($guide['name']) ?></span>
                        <span class="guide-description"><?= h($guide['description']) ?></span>
                        <span class="guide-action" aria-hidden="true">Открыть гайд ↗</span>
                    </div>
                </a>
<?php endforeach; ?>
            </div>
            <div class="empty-role-notice" id="empty-role-notice"<?= $visibleCount === 0 ? '' : ' hidden' ?>>Гайды для этой роли пока не добавлены.</div>
        </section>
    </main>
</body>
</html>
