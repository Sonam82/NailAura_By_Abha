(function () {
  'use strict';
  const store = window.NailAuraWishlist;
  let storage;
  try { storage = window.localStorage; } catch { /* Private browsing can block storage. */ }
  let saved = store.read(storage), requestNumber = 0, toastTimer;
  const content = document.querySelector('#wishlist-content');
  const emptyMarkup = content?.innerHTML;
  function toast(message) {
    const el = document.querySelector('#toast');
    if (!el) return;
    el.textContent = message; el.classList.add('visible');
    clearTimeout(toastTimer); toastTimer = setTimeout(() => el.classList.remove('visible'), 4000);
  }
  function badges() {
    document.querySelectorAll('[data-wishlist-count]').forEach(el => {
      el.textContent = saved.length; el.hidden = !saved.length;
    });
    document.querySelectorAll('[data-save]').forEach(button => {
      const active = saved.includes(Number(button.dataset.save));
      button.setAttribute('aria-pressed', String(active));
      button.setAttribute('aria-label', `${active ? 'Remove' : 'Save'} ${button.dataset.productName || 'design'}${active ? ' from saved designs' : ''}`);
    });
  }
  async function renderWishlist(restoreFocus = false) {
    if (!content) return;
    const currentRequest = ++requestNumber;
    if (!saved.length) {
      content.innerHTML = emptyMarkup; content.setAttribute('aria-busy', 'false');
      if (restoreFocus) content.querySelector('a')?.focus();
      return;
    }
    content.setAttribute('aria-busy', 'true');
    // Do not flash an empty-state message while loading a saved collection.
    if (content.querySelector('.empty-state')) content.textContent = 'Finding your saved designs…';
    try {
      const url = new URL(window.nailauraWishlistEndpoint, location.href);
      url.searchParams.set('ids', saved.join(','));
      const response = await fetch(url, { credentials: 'same-origin' });
      if (!response.ok) throw new Error('Wishlist unavailable');
      const result = await response.json();
      if (currentRequest !== requestNumber) return;
      if (typeof result.html !== 'string' || !Array.isArray(result.ids)) throw new Error('Invalid response');
      // Server-rendered markup contains only public products and current prices.
      content.innerHTML = result.ids.length ? result.html : emptyMarkup;
      saved = store.normalize(result.ids); store.write(storage, saved); badges();
      if (restoreFocus) (content.querySelector('[data-save]') || content.querySelector('a'))?.focus();
    } catch {
      if (currentRequest !== requestNumber) return;
      content.textContent = '';
      const notice = document.createElement('p');
      notice.className = 'notice'; notice.textContent = 'Your saved designs could not load. Your love list is still saved; please try again.';
      const retry = document.createElement('button');
      retry.type = 'button'; retry.className = 'button secondary'; retry.textContent = 'Try again';
      retry.addEventListener('click', () => renderWishlist(true));
      content.append(notice, retry);
      if (restoreFocus) retry.focus();
    } finally {
      if (currentRequest === requestNumber) content.setAttribute('aria-busy', 'false');
    }
  }
  document.addEventListener('click', event => {
    const button = event.target.closest('[data-save]');
    if (!button) return;
    const id = Number(button.dataset.save), had = saved.includes(id);
    if (!had && saved.length >= 100) { toast('Your love list is full. Remove a design before saving another.'); return; }
    saved = store.toggle(saved, id);
    const persisted = store.write(storage, saved);
    badges(); renderWishlist(true);
    toast(persisted ? (had ? 'Design removed from your love list.' : 'A little love, saved for later.') : 'Browser storage is unavailable. Your selection lasts for this page visit.');
  });
  window.addEventListener('storage', event => {
    if (event.key !== store.key && event.key !== null) return;
    saved = store.read(storage); badges(); renderWishlist();
  });
  badges(); renderWishlist();
  if (new URLSearchParams(location.search).has('search')) document.querySelector('.search-field input[type=search]')?.focus();

  // Progressive enhancement: size buttons update WooCommerce's real select.
  // Its native variation validation, stock logic and form submission stay in charge.
  document.querySelectorAll('.variations_form').forEach(form => {
    const select = form.querySelector('select[name="attribute_size"],select[name="attribute_pa_size"]');
    if (!select || !window.jQuery) return;
    const group = document.createElement('div'); group.className = 'size-options';
    group.setAttribute('role', 'group'); group.setAttribute('aria-label', 'Your size');
    select.querySelectorAll('option').forEach(option => {
      if (!option.value) return;
      const button = document.createElement('button'); button.type = 'button';
      button.textContent = option.textContent; button.dataset.value = option.value;
      button.addEventListener('click', () => {
        select.value = option.value; window.jQuery(select).trigger('change'); sync();
      });
      group.append(button);
    });
    select.after(group); select.classList.add('size-select-enhanced');
    select.tabIndex = -1; select.setAttribute('aria-hidden', 'true');
    select.closest('tr')?.classList.add('size-row');
    function sync() {
      group.querySelectorAll('button').forEach(button => {
        const option = Array.from(select.options).find(item => item.value === button.dataset.value);
        button.disabled = !option || option.disabled;
        button.setAttribute('aria-pressed', String(select.value === button.dataset.value));
      });
    }
    window.jQuery(form).on('woocommerce_update_variation_values found_variation reset_data', sync);
    window.jQuery(select).on('change', sync); sync();
  });
})();
