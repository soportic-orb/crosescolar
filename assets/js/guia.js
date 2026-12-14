/* Guia d'ús: el menú al mòbil, la cerca, l'apartat actiu i el botó d'imprimir. */
(function () {
  'use strict';

  // El menú dels capítols, al mòbil.
  var boto = document.querySelector('[data-obre-menu]');
  var menu = document.getElementById('menu-guia');
  if (boto && menu) {
    var tanca = function () { menu.classList.remove('es-obert'); boto.setAttribute('aria-expanded', 'false'); };
    boto.addEventListener('click', function () {
      var obert = menu.classList.toggle('es-obert');
      boto.setAttribute('aria-expanded', obert ? 'true' : 'false');
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tanca(); });
    document.addEventListener('click', function (e) {
      if (menu.classList.contains('es-obert') && !menu.contains(e.target) && !boto.contains(e.target)) tanca();
    });
  }

  // Imprimir la guia sencera.
  var imprimeix = document.querySelector('[data-imprimeix]');
  if (imprimeix) imprimeix.addEventListener('click', function () { window.print(); });

  // L'apartat que es llegeix, marcat a l'índex de la dreta.
  var index = document.querySelectorAll('.index-pagina a');
  if (index.length && 'IntersectionObserver' in window) {
    var perId = {};
    index.forEach(function (a) { perId[a.getAttribute('href').slice(1)] = a; });
    var vistos = {};
    var obs = new IntersectionObserver(function (entrades) {
      entrades.forEach(function (en) { vistos[en.target.id] = en.isIntersecting; });
      var actiu = null;
      document.querySelectorAll('.text h2[id]').forEach(function (h) { if (!actiu && vistos[h.id]) actiu = h.id; });
      if (!actiu) return;
      index.forEach(function (a) { a.classList.remove('es-actiu'); });
      if (perId[actiu]) perId[actiu].classList.add('es-actiu');
    }, { rootMargin: '-70px 0px -60% 0px' });
    document.querySelectorAll('.text h2[id]').forEach(function (h) { obs.observe(h); });
  }

  // La cerca: el text de tota la guia es baixa la primera vegada que s'hi
  // escriu, i es busca aquí mateix, sense anar enlloc.
  var form = document.querySelector('[data-cerca]');
  if (!form) return;
  var input = form.querySelector('input');
  var caixa = form.querySelector('.cerca__resultats');
  var dades = null;
  var carregant = null;
  var triat = -1;

  var pla = function (t) {
    return (t || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/·/g, '');
  };
  var escapa = function (t) {
    return t.replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; });
  };
  var carrega = function () {
    if (dades) return Promise.resolve(dades);
    if (!carregant) {
      carregant = fetch(form.getAttribute('data-cerca'))
        .then(function (r) { return r.json(); })
        .then(function (json) {
          dades = json.map(function (d) { d._t = pla(d.title); d._x = pla(d.text); d._c = pla(d.chapter); return d; });
          return dades;
        });
    }
    return carregant;
  };
  // Un tros del text al voltant de la primera paraula trobada.
  var fragment = function (text, paraules) {
    var p = pla(text);
    var on = -1;
    paraules.forEach(function (w) { var i = p.indexOf(w); if (i >= 0 && (on < 0 || i < on)) on = i; });
    var inici = Math.max(0, on - 60);
    var tros = (inici > 0 ? '…' : '') + text.substr(inici, 170) + (text.length > inici + 170 ? '…' : '');
    var html = escapa(tros);
    paraules.forEach(function (w) {
      if (w.length < 2) return;
      var pt = pla(tros);
      var i = pt.indexOf(w);
      if (i < 0) return;
      // Es marca sobre el text original (amb accents) a la mateixa posició.
      var original = tros.substr(i, w.length);
      html = html.replace(escapa(original), '<mark>' + escapa(original) + '</mark>');
    });
    return html;
  };
  var busca = function (q) {
    var paraules = pla(q).split(/\s+/).filter(function (w) { return w.length > 1; });
    if (!paraules.length) { caixa.hidden = true; return; }
    carrega().then(function (llista) {
      var trobats = [];
      llista.forEach(function (d) {
        var punts = 0;
        for (var i = 0; i < paraules.length; i++) {
          var w = paraules[i];
          var a = d._t.indexOf(w) >= 0, b = d._x.indexOf(w) >= 0, c = d._c.indexOf(w) >= 0;
          if (!a && !b && !c) return;
          punts += (a ? 6 : 0) + (c ? 2 : 0) + (b ? 1 : 0);
        }
        trobats.push({ d: d, punts: punts });
      });
      trobats.sort(function (x, y) { return y.punts - x.punts; });
      trobats = trobats.slice(0, 8);
      triat = -1;
      if (!trobats.length) {
        caixa.innerHTML = '<div class="cerca__buit">No hi ha res amb «' + escapa(q) + '». Proveu una altra paraula.</div>';
      } else {
        var base = form.getAttribute('action').replace(/\/$/, '');
        caixa.innerHTML = trobats.map(function (t) {
          var d = t.d;
          var href = base + '/' + d.slug + (d.id ? '#' + d.id : '');
          return '<a role="option" href="' + escapa(href) + '"><small>' + escapa(d.chapter) + '</small><strong>'
            + escapa(d.title) + '</strong><span>' + fragment(d.text, paraules) + '</span></a>';
        }).join('');
      }
      caixa.hidden = false;
    }).catch(function () {
      caixa.innerHTML = '<div class="cerca__buit">Ara no es pot cercar. Torneu-ho a provar.</div>';
      caixa.hidden = false;
    });
  };

  var espera = null;
  input.addEventListener('input', function () {
    clearTimeout(espera);
    var q = input.value;
    espera = setTimeout(function () { busca(q); }, 120);
  });
  input.addEventListener('focus', function () { carrega(); if (input.value.trim()) busca(input.value); });
  input.addEventListener('keydown', function (e) {
    var opcions = caixa.querySelectorAll('a');
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      if (!opcions.length) return;
      e.preventDefault();
      triat = (triat + (e.key === 'ArrowDown' ? 1 : -1) + opcions.length) % opcions.length;
      opcions.forEach(function (o, i) { o.setAttribute('aria-selected', i === triat ? 'true' : 'false'); });
      opcions[triat].scrollIntoView({ block: 'nearest' });
    } else if (e.key === 'Enter') {
      e.preventDefault();
      if (opcions.length) window.location.href = opcions[Math.max(0, triat)].href;
    } else if (e.key === 'Escape') {
      caixa.hidden = true;
    }
  });
  form.addEventListener('submit', function (e) { e.preventDefault(); });
  document.addEventListener('click', function (e) { if (!form.contains(e.target)) caixa.hidden = true; });
  // Ctrl+K o «/» per anar a la cerca.
  document.addEventListener('keydown', function (e) {
    var escrivint = /INPUT|TEXTAREA|SELECT/.test((e.target || {}).tagName || '');
    if ((e.key === 'k' && (e.ctrlKey || e.metaKey)) || (e.key === '/' && !escrivint)) {
      e.preventDefault();
      input.focus();
      input.select();
    }
  });
})();
