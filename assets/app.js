// Карточки рендерятся на сервере (PHP). Скрипт только ускоряет фильтрацию
// и переключение версии; без JavaScript всё работает через обычные ссылки.

const guideList = document.querySelector('#guide-list');
const roleFilters = document.querySelector('#role-filters');
const emptyNotice = document.querySelector('#empty-role-notice');
const versionSelect = document.querySelector('#version-select');

function currentRole() {
    return new URLSearchParams(window.location.search).get('role') || 'all';
}

// --- Фильтрация по роли без перезагрузки страницы ---
function applyRole(role) {
    for (const btn of roleFilters.querySelectorAll('.role-btn')) {
        btn.classList.toggle('active', btn.dataset.role === role);
    }

    let visibleCount = 0;
    for (const card of guideList.querySelectorAll('.guide-card')) {
        const matches = role === 'all' || card.dataset.role === role;
        card.hidden = !matches;
        if (matches) visibleCount++;
    }
    emptyNotice.hidden = visibleCount !== 0;
}

roleFilters.addEventListener('click', (e) => {
    const btn = e.target.closest('.role-btn');
    if (!btn || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
    e.preventDefault();

    const role = btn.dataset.role;
    if (role === currentRole()) return;

    history.replaceState(null, '', btn.href);
    applyRole(role);
});

// --- Подстройка положения панели фильтров под высоту шапки ---
function updateHeaderOffset() {
    const header = document.querySelector('.site-header');
    if (header) {
        document.documentElement.style.setProperty('--header-height', `${header.offsetHeight}px`);
    }
}
window.addEventListener('resize', updateHeaderOffset);
window.addEventListener('load', updateHeaderOffset);
updateHeaderOffset();

// --- Переключение версии игры (выбранная роль сохраняется) ---
versionSelect.addEventListener('change', () => {
    if (!versionSelect.value) return;
    const role = currentRole();
    window.location.href = versionSelect.value + (role !== 'all' ? `?role=${encodeURIComponent(role)}` : '');
});

// Восстановление выбранной версии при возврате по истории (BFCache)
window.addEventListener('pageshow', () => {
    const selected = versionSelect.querySelector('option[selected]');
    if (selected) versionSelect.value = selected.value;
});
