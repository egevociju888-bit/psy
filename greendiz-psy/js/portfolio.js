(function () {
  'use strict';
  const archive = document.querySelector('.gz-archive');
  if (!archive) return;
  const offers = JSON.parse(archive.dataset.offers);
  const cards = Array.from(archive.querySelectorAll('[data-case-type]'));
  const links = Array.from(archive.querySelectorAll('[data-case-filter]'));
  const picker = archive.querySelector('#gz-archive-picker');
  const custom = archive.querySelector('#gz-archive-custom');
  const grid = archive.querySelector('#gz-archive-grid');
  const results = archive.querySelector('#gz-archive-results');
  const empty = archive.querySelector('#gz-archive-empty');
  const status = archive.querySelector('#gz-archive-status');
  const discuss = archive.querySelector('#gz-archive-discuss');
  const valid = (value) => Object.hasOwn(offers, value) ? value : 'all';
  let type = valid(new URL(window.location.href).searchParams.get('case-type'));
  let timer = 0;

  function renderControls() {
    links.forEach((link) => {
      if (link.dataset.caseFilter === type) link.setAttribute('aria-current', 'true');
      else link.removeAttribute('aria-current');
    });
    picker.hidden = type === 'project';
    custom.hidden = type !== 'project';
  }
  function renderResults() {
    let count = 0;
    cards.forEach((card) => {
      card.hidden = !(type === 'all' || card.dataset.caseType === type);
      if (!card.hidden) card.style.setProperty('--gz-card-index', String(Math.min(count++, 8)));
    });
    grid.hidden = count === 0;
    empty.hidden = count > 0;
    status.textContent = 'Показано ' + (type === 'project' ? 'проектов' : type === 'consept' ? 'концептов' : 'работ') + ': ' + count;
    const offer = offers[type];
    archive.querySelector('#gz-archive-offer-title').textContent = offer[0];
    archive.querySelector('#gz-archive-offer-copy').textContent = offer[1];
    discuss.textContent = offer[2];
    discuss.dataset.contactPreset = offer[3];
  }
  function finish(mode) {
    results.classList.remove('is-loading');
    results.removeAttribute('aria-busy');
    if (mode === 'none') return;
    grid.classList.remove('is-entering');
    void grid.offsetWidth;
    grid.classList.add('is-entering');
    [archive.querySelector('.gz-archive-offer'), type === 'project' ? custom : picker].forEach((element) => {
      if (!element || element.hidden || typeof element.animate !== 'function') return;
      element.getAnimations().forEach((animation) => animation.cancel());
      element.animate([{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 360, easing: 'cubic-bezier(.22,.61,.36,1)' });
    });
  }
  function render(mode = 'type') {
    clearTimeout(timer);
    renderControls();
    if (mode === 'none') {
      renderResults();
      finish(mode);
      return;
    }
    results.classList.add('is-loading');
    results.setAttribute('aria-busy', 'true');
    timer = setTimeout(() => {
      renderResults();
      finish(mode);
    }, 280);
  }
  function writeUrl() {
    const url = new URL(window.location.href);
    url.searchParams.delete('case-type');
    if (type !== 'all') url.searchParams.set('case-type', type);
    if (url.href !== window.location.href) window.history.pushState(null, '', url);
  }
  links.forEach((link) => link.addEventListener('click', (event) => {
    if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    type = valid(link.dataset.caseFilter);
    render();
    writeUrl();
  }));
  window.addEventListener('popstate', () => {
    type = valid(new URL(window.location.href).searchParams.get('case-type'));
    render();
  });
  render('none');
})();
