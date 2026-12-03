/* Shared browser-only resource filtering; exported for dependency-free logic tests. */
(function (root) {
    'use strict';

    const collator = new Intl.Collator(undefined, { sensitivity: 'base' });
    const sorts = ['title', 'title_desc', 'modified'];
    const positivePage = (value) => Math.max(1, Math.floor(Number(value)) || 1);

    function select(items, state, perPage) {
        const matches = items.filter((item) => Object.entries(state.selected).every(([taxonomy, ids]) =>
            !ids.length || ids.some((id) => (item.terms[taxonomy] || []).includes(Number(id)))
        ));
        matches.sort((a, b) => {
            if (state.sort === 'modified') return Number(b.modified) - Number(a.modified) || b.id - a.id;
            const order = collator.compare(a.title, b.title) || a.id - b.id;
            return state.sort === 'title_desc' ? -order : order;
        });
        const pages = Math.max(1, Math.ceil(matches.length / perPage));
        const page = Math.min(positivePage(state.page), pages);
        return { total: matches.length, pages, page, items: matches.slice((page - 1) * perPage, page * perPage) };
    }

    function stateFromUrl(url, key, visible, allowed = null) {
        const selected = {};
        visible.forEach((taxonomy) => {
            const prefix = `${key}[${taxonomy}]`;
            selected[taxonomy] = [...new Set([...url.searchParams.entries()]
                .filter(([name, value]) => (name === `${prefix}[]` || new RegExp(`^${prefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}\\[\\d+\\]$`).test(name)) && /^\d+$/.test(value) && Number(value) > 0)
                .map(([, value]) => Number(value)))].filter((id) => !allowed || (allowed[taxonomy] || []).includes(id)).slice(0, 100);
        });
        const sort = url.searchParams.get(`${key}[sort]`);
        return { selected, sort: sorts.includes(sort) ? sort : 'title', view: url.searchParams.get(`${key}[view]`) === 'list' ? 'list' : 'grid', page: positivePage(url.searchParams.get(`${key}[page]`)) };
    }

    function stateUrl(currentUrl, key, id, state) {
        const url = new URL(currentUrl);
        [...url.searchParams.keys()].forEach((name) => {
            if (name === key || name.startsWith(`${key}[`)) url.searchParams.delete(name);
        });
        Object.entries(state.selected).forEach(([taxonomy, ids]) => {
            ids.forEach((value) => url.searchParams.append(`${key}[${taxonomy}][]`, value));
        });
        url.searchParams.set(`${key}[sort]`, state.sort);
        url.searchParams.set(`${key}[view]`, state.view);
        if (state.page > 1) url.searchParams.set(`${key}[page]`, state.page);
        url.hash = id;
        return url;
    }

    function init(listing) {
        const dataNode = listing.querySelector('.mntec-resource-client-data');
        if (!dataNode) return false;
        let data;
        try { data = JSON.parse(dataNode.textContent); } catch (_) { return false; }
        if (!data || !Array.isArray(data.items)) return false;
        const key = listing.dataset.filterKey;
        const content = listing.querySelector('.mntec-resource-results-content');
        const form = listing.querySelector('.mntec-resource-filters');
        const sortControl = listing.querySelector('.mntec-resource-sort');
        const viewButtons = [...listing.querySelectorAll('.mntec-resource-view')];
        const count = listing.querySelector('.mntec-resource-count');
        const perPage = Math.max(1, Number(data.perPage) || 12);
        const state = { selected: data.selected, sort: data.sort, view: data.view, page: data.page };
        const cards = new Map();
        data.items.forEach((item) => {
            const template = document.createElement('template');
            template.innerHTML = item.html.trim();
            cards.set(item.id, template.content.firstElementChild);
        });
        let grid = content.querySelector('.mntec-resource-grid');
        if (!grid) {
            grid = document.createElement('div');
            grid.className = 'mntec-resource-grid';
            content.append(grid);
        }
        let empty = content.querySelector('.mntec-resource-empty');
        if (!empty) {
            empty = document.createElement('p');
            empty.className = 'mntec-resource-empty';
            empty.textContent = 'No results match these filters. Try changing your selections.';
            content.append(empty);
        }
        let pagination = content.querySelector('.mntec-resource-pagination');
        if (!pagination) {
            pagination = document.createElement('nav');
            pagination.className = 'mntec-resource-pagination';
            pagination.setAttribute('aria-label', 'Results pages');
            content.append(pagination);
        }
        const urlFor = (page = state.page) => stateUrl(window.location.href, key, listing.id, { ...state, page });

        function render(writeUrl = true, focusResults = false) {
            const result = select(data.items, state, perPage);
            state.page = result.page;
            sortControl.value = state.sort;
            viewButtons.forEach((button) => button.setAttribute('aria-pressed', String(button.value === state.view)));
            grid.classList.toggle('mntec-resource-list', state.view === 'list');
            grid.replaceChildren(...result.items.map((item) => cards.get(item.id)));
            grid.hidden = !result.total;
            empty.hidden = !!result.total;
            count.textContent = `${result.total.toLocaleString()} ${result.total === 1 ? 'result' : 'results'}`;
            if (form) {
                form.querySelectorAll('.mntec-resource-filter').forEach((group) => {
                    const ids = state.selected[group.dataset.taxonomy] || [];
                    group.querySelector('summary').textContent = group.dataset.label + (ids.length ? ` (${ids.length})` : '');
                    group.querySelectorAll('input[type="checkbox"]').forEach((input) => { input.checked = ids.includes(Number(input.value)); });
                });
                ['sort', 'view'].forEach((name) => { form.elements.namedItem(`${key}[${name}]`).value = state[name]; });
            }
            pagination.replaceChildren();
            pagination.hidden = result.pages < 2;
            const pageLink = (label, page) => {
                const element = document.createElement(page === result.page ? 'span' : 'a');
                element.className = 'page-numbers' + (page === result.page ? ' current' : '');
                element.textContent = label;
                if (page === result.page) element.setAttribute('aria-current', 'page');
                else { element.href = urlFor(page).href; element.dataset.page = page; }
                pagination.append(element);
            };
            if (result.page > 1) pageLink('Previous', result.page - 1);
            for (let page = 1; page <= result.pages; page++) pageLink(String(page), page);
            if (result.page < result.pages) pageLink('Next', result.page + 1);
            if (writeUrl) window.history.replaceState(null, '', urlFor());
            if (focusResults) { count.tabIndex = -1; count.focus({ preventScroll: true }); }
        }

        listing.addEventListener('change', (event) => {
            if (event.target === sortControl) state.sort = sortControl.value;
            else if (event.target.matches('.mntec-resource-filter input[type="checkbox"]')) {
                const group = event.target.closest('.mntec-resource-filter');
                state.selected[group.dataset.taxonomy] = [...group.querySelectorAll('input:checked')].map((input) => Number(input.value));
            } else return;
            state.page = 1;
            render();
        });
        listing.addEventListener('submit', (event) => { event.preventDefault(); state.page = 1; render(); });
        listing.addEventListener('click', (event) => {
            const button = event.target.closest('.mntec-resource-view');
            if (button) { event.preventDefault(); state.view = button.value; render(); return; }
            const link = event.target.closest('.mntec-resource-reset, .mntec-resource-pagination a');
            if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (link.matches('.mntec-resource-reset')) {
                Object.keys(state.selected).forEach((taxonomy) => { state.selected[taxonomy] = []; });
                state.page = 1;
                render();
            } else { state.page = Number(link.dataset.page); render(true, true); }
        });
        window.addEventListener('popstate', () => {
            Object.assign(state, stateFromUrl(new URL(window.location.href), key, data.visible, data.allowed));
            render(false);
        });
        render(false);
        return true;
    }

    const api = { init, select, stateFromUrl, stateUrl };
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
    else root.MntecResourcesClient = api;
})(typeof window !== 'undefined' ? window : globalThis);
