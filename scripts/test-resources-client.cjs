const { test } = require('node:test');
const assert = require('node:assert/strict');
const { select, stateUrl, stateFromUrl } = require('../plugins/mntec-resources/assets/resources-client.js');
const items = [
    { id: 1, title: 'Zebra', modified: 100, terms: { audience: [10, 11], language: [1] } },
    { id: 2, title: 'Alpha', modified: 300, terms: { audience: [20], language: [2] } },
    { id: 3, title: 'Beta', modified: 200, terms: { audience: [10, 12], language: [2] } },
    { id: 4, title: 'Alpha', modified: 300, terms: { audience: [], language: [] } },
];
const state = (overrides = {}) => ({ selected: {}, sort: 'title', page: 1, view: 'grid', ...overrides });
const ids = (result) => result.items.map((item) => item.id);

test('A–Z, Z–A, and updated sorts are deterministic and do not mutate source data', () => {
    assert.deepEqual(ids(select(items, state(), 10)), [2, 4, 3, 1]);
    assert.deepEqual(ids(select(items, state({ sort: 'title_desc' }), 10)), [1, 3, 4, 2]);
    assert.deepEqual(ids(select(items, state({ sort: 'modified' }), 10)), [4, 2, 3, 1]);
    assert.deepEqual(items.map((item) => item.id), [1, 2, 3, 4]);
});
test('OR within filters, AND across filters, and ancestor IDs match', () => {
    assert.deepEqual(ids(select(items, state({ selected: { audience: [10] } }), 10)), [3, 1]);
    assert.deepEqual(ids(select(items, state({ selected: { audience: [10, 20], language: [2] } }), 10)), [2, 3]);
    assert.equal(select(items, state({ selected: { audience: [999] } }), 10).total, 0);
});
test('pagination includes the whole collection, clamps stale pages, and handles empty results', () => {
    assert.deepEqual(ids(select(items, state({ page: 2 }), 2)), [3, 1]);
    assert.equal(select(items, state({ page: 999 }), 2).page, 2);
    const empty = select(items, state({ page: 99, selected: { audience: [999] } }), 2);
    assert.deepEqual([empty.page, empty.pages, empty.total], [1, 1, 0]);
});
test('100 resources are filtered before pagination, not just the first page', () => {
    const large = Array.from({ length: 100 }, (_, i) => ({ id: i + 1, title: `Resource ${i}`, terms: { source: [i === 99 ? 7 : 8] } }));
    assert.deepEqual(ids(select(large, state({ selected: { source: [7] } }), 12)), [100]);
    assert.equal(select(large, state(), 12).pages, 9);
});
test('state URLs preserve other modules and round-trip filters, sort, view, page', () => {
    const input = state({ selected: { audience: [10, 20] }, sort: 'modified', view: 'list', page: 3 });
    const url = stateUrl('https://example.test/resources?mr_other%5Bpage%5D=4&utm_source=test&mr_one%5Bpage%5D=9', 'mr_one', 'one', input);
    assert.equal(url.searchParams.get('mr_other[page]'), '4');
    assert.equal(url.searchParams.get('utm_source'), 'test');
    assert.equal(url.hash, '#one');
    assert.deepEqual(stateFromUrl(url, 'mr_one', ['audience']), input);
});
test('WP indexed arrays work and hidden filters or malformed values are ignored', () => {
    const url = new URL('https://example.test/?mr_x[audience][0]=10&mr_x[audience][1]=20&mr_x[audience][]=bad&mr_x[audience][]=-1&mr_x[hidden][]=99&mr_x[sort]=bad&mr_x[view]=bad&mr_x[page]=-2');
    assert.deepEqual(stateFromUrl(url, 'mr_x', ['audience']), state({ selected: { audience: [10, 20] } }));
});
test('URL restoration ignores terms hidden by scope or permanent restrictions', () => {
    const url = new URL('https://example.test/?mr_x[audience][]=10&mr_x[audience][]=20&mr_x[audience][]=30');
    assert.deepEqual(stateFromUrl(url, 'mr_x', ['audience'], { audience: [20] }).selected, { audience: [20] });
});
