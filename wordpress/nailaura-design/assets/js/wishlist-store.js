(function (root) {
  'use strict';
  const key = 'nailaura_wp_wishlist';
  function normalize(value) {
    if (!Array.isArray(value)) return [];
    return [...new Set(value.filter(id => Number.isSafeInteger(id) && id > 0))].slice(0, 100);
  }
  function read(storage) {
    try { return normalize(JSON.parse(storage.getItem(key))); } catch { return []; }
  }
  function write(storage, value) {
    try { storage.setItem(key, JSON.stringify(normalize(value))); return true; } catch { return false; }
  }
  function toggle(value, id) {
    const ids = normalize(value);
    if (!Number.isSafeInteger(id) || id < 1) return ids;
    return ids.includes(id) ? ids.filter(item => item !== id) : normalize([...ids, id]);
  }
  const api = { key, normalize, read, write, toggle };
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  else root.NailAuraWishlist = api;
})(typeof window !== 'undefined' ? window : globalThis);
