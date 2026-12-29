/* Fábrica de Serviços — Blog: interações do tema (sem dependências). */
(function () {
  'use strict';

  var root = document.documentElement;
  var store = {
    get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} }
  };

  /* Tema claro/escuro */
  function setTheme(t) {
    root.setAttribute('data-tema', t);
    document.querySelectorAll('[data-fds-theme-toggle]').forEach(function (b) {
      b.setAttribute('aria-pressed', t === 'escuro' ? 'true' : 'false');
      b.setAttribute('aria-label', t === 'escuro' ? 'Mudar para o tema claro' : 'Mudar para o tema escuro');
    });
    document.querySelectorAll('[data-fds-theme-set]').forEach(function (b) {
      b.setAttribute('aria-pressed', b.getAttribute('data-fds-theme-set') === t ? 'true' : 'false');
    });
  }
  setTheme(root.getAttribute('data-tema') || 'claro');
  document.addEventListener('click', function (e) {
    var s = e.target.closest('[data-fds-theme-set]');
    var b = e.target.closest('[data-fds-theme-toggle]');
    if (!s && !b) return;
    var next = s ? s.getAttribute('data-fds-theme-set') : (root.getAttribute('data-tema') === 'escuro' ? 'claro' : 'escuro');
    setTheme(next);
    store.set('fds-tema', next);
  });

  /* Atalho "/" para a busca */
  document.addEventListener('keydown', function (e) {
    if (e.key !== '/' || e.ctrlKey || e.metaKey || e.altKey) return;
    var t = e.target;
    if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(t.tagName))) return;
    var input = document.querySelector('.fds-search input[type="search"]');
    if (input) { e.preventDefault(); input.focus(); }
  });

  /* Destaques: paginação de 3 em 3 */
  document.querySelectorAll('[data-fds-destaques]').forEach(function (box) {
    var cards = Array.prototype.slice.call(box.querySelectorAll('.fds-card'));
    var per = 3, page = 0, pages = Math.max(1, Math.ceil(cards.length / per));
    var label = box.querySelector('[data-fds-range]');
    var prev = box.querySelector('[data-fds-prev]');
    var next = box.querySelector('[data-fds-next]');
    function render() {
      cards.forEach(function (c, i) { c.hidden = Math.floor(i / per) !== page; });
      var a = page * per + 1, b = Math.min(cards.length, a + per - 1);
      if (label) label.textContent = cards.length ? a + '–' + b + ' de ' + cards.length : '';
      if (prev) prev.disabled = page === 0;
      if (next) next.disabled = page >= pages - 1;
    }
    if (prev) prev.addEventListener('click', function () { if (page > 0) { page--; render(); } });
    if (next) next.addEventListener('click', function () { if (page < pages - 1) { page++; render(); } });
    render();
  });

  /* Recentes: lista ou grade */
  document.querySelectorAll('[data-fds-recentes]').forEach(function (box) {
    var btns = box.querySelectorAll('[data-fds-view]');
    function setView(v) {
      box.setAttribute('data-view', v);
      btns.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-fds-view') === v ? 'true' : 'false'); });
    }
    setView(store.get('fds-view') === 'grid' ? 'grid' : 'list');
    btns.forEach(function (b) {
      b.addEventListener('click', function () { var v = b.getAttribute('data-fds-view'); setView(v); store.set('fds-view', v); });
    });
  });

  /* Post: âncoras "#" nos subtítulos e sumário "Nesta página" */
  function slug(s) {
    return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80) || 'secao';
  }
  var content = document.querySelector('.fds-content');
  var toc = document.querySelector('[data-fds-toc]');
  if (content) {
    var heads = content.querySelectorAll('h2, h3');
    var used = {};
    var list = toc ? toc.querySelector('ol') : null;
    heads.forEach(function (h) {
      if (!h.id) {
        var base = slug(h.textContent), id = base, n = 2;
        while (used[id] || document.getElementById(id)) { id = base + '-' + n++; }
        h.id = id;
      }
      used[h.id] = true;
      if (!h.querySelector('.fds-anchor')) {
        var a = document.createElement('a');
        a.className = 'fds-anchor'; a.href = '#' + h.id; a.textContent = '#';
        a.setAttribute('aria-label', 'Link para esta seção');
        h.appendChild(a);
      }
      if (list) {
        var li = document.createElement('li');
        if (h.tagName === 'H3') li.className = 'fds-toc--h3';
        var l = document.createElement('a');
        l.href = '#' + h.id;
        l.textContent = h.childNodes[0] ? h.childNodes[0].textContent.trim() : h.textContent;
        li.appendChild(l); list.appendChild(li);
      }
    });
    if (toc && (!list || !list.children.length)) toc.hidden = true;

    if (toc && list && 'IntersectionObserver' in window) {
      var links = {};
      list.querySelectorAll('a').forEach(function (a) { links[a.getAttribute('href').slice(1)] = a; });
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting && links[en.target.id]) {
            Object.keys(links).forEach(function (k) { links[k].classList.remove('is-active'); });
            links[en.target.id].classList.add('is-active');
          }
        });
      }, { rootMargin: '-80px 0px -70% 0px' });
      heads.forEach(function (h) { io.observe(h); });
    }
  }
})();
