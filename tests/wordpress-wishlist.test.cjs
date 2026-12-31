const test = require('node:test');
const assert = require('node:assert/strict');
const store = require('../wordpress/nailaura-design/assets/js/wishlist-store.js');
test('wishlist survives a browser reload and never stores duplicates', () => {
  const data = new Map(); const storage = {getItem:k=>data.get(k),setItem:(k,v)=>data.set(k,v)};
  let ids = store.toggle([],16); ids = store.toggle(ids,49);
  assert.equal(store.write(storage,ids),true);
  assert.deepEqual(store.read(storage),[16,49]);
  assert.deepEqual(store.toggle(store.read(storage),16),[49]);
  assert.deepEqual(store.normalize([16,16,49]),[16,49]);
});
test('corrupt or blocked storage does not break the storefront', () => {
  assert.deepEqual(store.read({getItem:()=>'{oops'}),[]);
  assert.deepEqual(store.read({getItem:()=>'{"id":16}'}),[]);
  assert.deepEqual(store.read(undefined),[]);
  assert.equal(store.write(undefined,[16]),false);
  assert.deepEqual(store.toggle([16],NaN),[16]);
});
test('only bounded positive product IDs are accepted', () => {
  assert.deepEqual(store.normalize([0,-1,'16',16,1.2,null,{},Infinity]),[16]);
  assert.equal(store.normalize(Array.from({length:200},(_,i)=>i+1)).length,100);
});
