const menuToggle = document.querySelector('[data-sidebar-toggle]');
const menuClose = document.querySelector('[data-sidebar-close]');

function setSidebarOpen(isOpen) {
    document.body.classList.toggle('sidebar-is-open', isOpen);
    menuToggle?.setAttribute('aria-expanded', String(isOpen));
    menuToggle?.setAttribute('aria-label', isOpen ? 'Fechar menu' : 'Abrir menu');
    menuClose?.toggleAttribute('hidden', !isOpen);
}

menuToggle?.addEventListener('click', () => {
    setSidebarOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
});

menuClose?.addEventListener('click', () => setSidebarOpen(false));

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && document.body.classList.contains('sidebar-is-open')) {
        setSidebarOpen(false);
        menuToggle?.focus();
    }

    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        document.querySelector('[data-dashboard-search]')?.focus();
    }
});

const searchInput = document.querySelector('[data-dashboard-search]');
const searchableRows = [...document.querySelectorAll('[data-orders-table] [data-searchable]')];
const searchableActivities = [...document.querySelectorAll('.activity-item[data-searchable]')];
const emptySearch = document.querySelector('[data-empty-search]');
const searchAnnouncement = document.querySelector('[data-search-announcement]');

searchInput?.addEventListener('input', () => {
    const query = searchInput.value.trim().toLocaleLowerCase('pt-BR');
    let visibleRows = 0;
    let visibleActivities = 0;

    searchableRows.forEach((row) => {
        const matches = row.textContent.toLocaleLowerCase('pt-BR').includes(query);
        row.hidden = !matches;
        visibleRows += Number(matches);
    });

    searchableActivities.forEach((activity) => {
        const matches = activity.textContent.toLocaleLowerCase('pt-BR').includes(query);
        activity.hidden = !matches;
        visibleActivities += Number(matches);
    });

    if (emptySearch) {
        emptySearch.hidden = visibleRows > 0;
    }

    if (searchAnnouncement) {
        searchAnnouncement.textContent = query
            ? `Resultados: ${visibleRows} ${visibleRows === 1 ? 'ordem de serviço' : 'ordens de serviço'} e ${visibleActivities} ${visibleActivities === 1 ? 'atividade' : 'atividades'}.`
            : '';
    }
});

document.querySelector('[data-export]')?.addEventListener('click', () => {
    const table = document.querySelector('[data-orders-table]');

    if (!table) {
        return;
    }

    const rows = [...table.querySelectorAll('tr')].filter((row) => !row.hidden);
    const csv = rows
        .map((row) => [...row.cells]
            .map((cell) => `"${cell.innerText.trim().replaceAll('"', '""')}"`)
            .join(';'))
        .join('\r\n');
    const blob = new Blob([`\uFEFF${csv}`], { type: 'text/csv;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');

    link.href = url;
    link.download = 'ordens-de-servico-demo.csv';
    link.click();
    window.setTimeout(() => URL.revokeObjectURL(url), 0);
});
