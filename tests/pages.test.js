import assert from 'node:assert/strict';
import test from 'node:test';
import { matchesCatalogFilters } from '../resources/js/pages.js';

const exercise = { exerciseArea: 'ankle', exercisePhase: 'acute' };

test('shows every exercise when there are no static catalogue filters', () => {
    assert.equal(matchesCatalogFilters(exercise, {}), true);
});

test('matches both selected static catalogue filters', () => {
    assert.equal(matchesCatalogFilters(exercise, { area: 'ankle', phase: 'acute' }), true);
});

test('hides exercises outside the selected area', () => {
    assert.equal(matchesCatalogFilters(exercise, { area: 'back', phase: 'acute' }), false);
});

test('hides exercises outside the selected phase', () => {
    assert.equal(matchesCatalogFilters(exercise, { area: 'ankle', phase: 'strength' }), false);
});
