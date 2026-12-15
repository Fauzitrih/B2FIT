import assert from 'node:assert/strict';
import { readFile } from 'node:fs/promises';
import test from 'node:test';

const data = JSON.parse(await readFile(new URL('../public/pages-output/pages-data.json', import.meta.url), 'utf8'));

globalThis.document = {
    documentElement: { dataset: { siteRoot: '/B2FIT/' } },
    getElementById: () => null,
};
globalThis.window = { location: { pathname: '/B2FIT/' } };
globalThis.fetch = async () => ({ ok: true, json: async () => data });

const { recommend } = await import('../resources/js/pages.js');

const input = (overrides = {}) => ({
    area: 'ankle', days: '5', pain: '3', age: '30', fitness: 'active', equipment: 'simple',
    red_flags: Object.fromEntries(['rf01', 'rf02', 'rf03', 'rf04', 'rf05', 'rf06'].map((code) => [code, 'no'])),
    ...overrides,
});

test('selects the expected phase and three exercises', () => {
    const result = recommend(input());

    assert.equal(result.status, 'recommended');
    assert.equal(result.package_code, 'K02');
    assert.deepEqual(result.exercises.map((exercise) => exercise.code), ['EX04', 'EX05', 'EX06']);
    assert.deepEqual(result.trace, ['R-FS02', 'R-PR02']);
});

test('stops recommendations when a danger sign is present', () => {
    const result = recommend(input({ red_flags: { ...input().red_flags, rf02: 'yes' } }));

    assert.equal(result.status, 'referral');
    assert.deepEqual(result.trace, ['R-RF02']);
    assert.equal(result.exercises, undefined);
});

test('severe pain adds safety flags and never returns exercises', () => {
    const result = recommend(input({ days: '20', pain: '8' }));

    assert.equal(result.status, 'referral');
    assert.deepEqual(result.trace, ['R-RF04', 'R-RF05']);
});

test('applies age, pain, equipment, and fitness adjustments', () => {
    const result = recommend(input({ area: 'back', days: '20', pain: '5', age: '60', fitness: 'beginner', equipment: 'home' }));

    assert.equal(result.package_code, 'K05');
    assert.deepEqual(result.modifiers.map((modifier) => modifier.code), ['MOD01', 'MOD02', 'MOD03', 'MOD04']);
    assert.deepEqual(result.trace, ['R-FS02', 'R-PR05', 'R-ADJ01', 'R-ADJ02', 'R-ADJ03', 'R-ADJ04']);
});
