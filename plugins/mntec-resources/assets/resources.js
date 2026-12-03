(() => {
    'use strict';

    const dropdowns = [...document.querySelectorAll('.mntec-resource-filter')];
    dropdowns.forEach((dropdown) => {
        dropdown.open = false;
        dropdown.querySelector('summary').addEventListener('click', () => {
            dropdowns.forEach((other) => {
                if (other !== dropdown) other.open = false;
            });
        });
        dropdown.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && dropdown.open) {
                event.preventDefault();
                dropdown.open = false;
                dropdown.querySelector('summary').focus();
            }
        });
        dropdown.addEventListener('focusout', (event) => {
            if (event.relatedTarget && !dropdown.contains(event.relatedTarget)) dropdown.open = false;
        });
    });
    document.addEventListener('click', (event) => {
        dropdowns.forEach((dropdown) => {
            if (!dropdown.contains(event.target)) dropdown.open = false;
        });
    });

    document.querySelectorAll('.mntec-resources').forEach((listing) => {
        if (window.MntecResourcesClient.init(listing)) return;
        const form = listing.querySelector('.mntec-resource-filters');
        const key = listing.dataset.filterKey;
        const results = listing.querySelector('.mntec-resource-results');
        let controller;

        // Use current URL state so separate listings retain each other's filters.
        const filterUrl = () => {
            const url = new URL(window.location.href);
            [...url.searchParams.keys()].forEach((name) => {
                if (name === key || name.startsWith(`${key}[`)) url.searchParams.delete(name);
            });
            if (form) new FormData(form).forEach((value, name) => {
                if (name.startsWith(`${key}[`)) url.searchParams.append(name, value);
            });
            url.searchParams.set(`${key}[sort]`, listing.querySelector('.mntec-resource-sort').value);
            url.searchParams.set(`${key}[view]`, listing.querySelector('.mntec-resource-view[aria-pressed="true"]').value);
            url.hash = listing.id;
            return url;
        };

        const update = async (url, focusResults = false, focusControl = null) => {
            if (controller) controller.abort();
            const request = new AbortController();
            controller = request;
            results.setAttribute('aria-busy', 'true');
            results.querySelector('.mntec-resource-loading').hidden = false;
            try {
                const response = await fetch(url, { signal: request.signal });
                if (!response.ok) throw new Error('Unable to load resources');
                const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                const next = doc.getElementById(listing.id);
                const content = next && next.querySelector('.mntec-resource-results-content');
                if (!content) throw new Error('Missing resource results');
                if (request.signal.aborted) return;
                results.querySelector('.mntec-resource-results-content').replaceWith(content);
                if (form) form.querySelectorAll('summary').forEach((summary, index) => {
                    const nextSummary = next.querySelectorAll('summary')[index];
                    if (nextSummary) summary.textContent = nextSummary.textContent;
                });
                window.history.replaceState(null, '', url);
                if (focusControl) listing.querySelector(focusControl)?.focus({ preventScroll: true });
                if (focusResults) {
                    const count = results.querySelector('.mntec-resource-count');
                    count.tabIndex = -1;
                    count.focus({ preventScroll: true });
                }
            } catch (error) {
                if (error.name !== 'AbortError') window.location.assign(url.href);
            } finally {
                if (controller === request) {
                    results.setAttribute('aria-busy', 'false');
                    results.querySelector('.mntec-resource-loading').hidden = true;
                }
            }
        };

        listing.addEventListener('change', (event) => {
            if (event.target.matches('.mntec-resource-sort')) update(filterUrl(), false, '.mntec-resource-sort');
            if (event.target.matches('input[type="checkbox"]')) update(filterUrl());
        });
        listing.addEventListener('submit', (event) => {
            event.preventDefault();
            update(filterUrl());
        });
        listing.addEventListener('click', (event) => {
            const viewButton = event.target.closest('.mntec-resource-view');
            if (viewButton) {
                event.preventDefault();
                listing.querySelectorAll('.mntec-resource-view').forEach((button) => {
                    button.setAttribute('aria-pressed', String(button === viewButton));
                });
                const url = filterUrl();
                const currentPage = new URL(window.location.href).searchParams.get(`${key}[page]`);
                if (currentPage) url.searchParams.set(`${key}[page]`, currentPage);
                update(url, false, `.mntec-resource-view[value="${viewButton.value}"]`);
                return;
            }
            const link = event.target.closest('.mntec-resource-reset, .mntec-resource-pagination a');
            if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            if (link.matches('.mntec-resource-reset')) {
                form.querySelectorAll('input[type="checkbox"]').forEach((input) => { input.checked = false; });
                update(filterUrl());
            } else {
                const url = filterUrl();
                const page = new URL(link.href).searchParams.get(`${key}[page]`);
                if (page) url.searchParams.set(`${key}[page]`, page);
                update(url, true);
            }
        });
    });
})();
