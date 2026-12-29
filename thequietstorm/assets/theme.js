/* =====================================================================
   The Quiet Storm : habillage commun (accompagne theme.css)
   Ajoute le menu, le bandeau de titre, les icônes et le pied de page.
   Ne modifie aucun formulaire, aucune donnée et aucun lien existant.
   ===================================================================== */
(function () {
  'use strict';
  var me = document.currentScript;
  var base = me ? me.src.split('/assets/theme.js')[0] : '';
  var path = location.pathname;

  var ICONS = {
    meteo: '<circle cx="9" cy="8.5" r="3.2"/><path d="M9 2v1.4M3.4 4.6l1 1M2 9h1.400M14.7 4.600l-1 1M9.5 20.500h7.700a3.6 3.6 0 0 0 .4-7.18 5 5 0 0 0-9.4 1.06 3.08 3.08 0 0 0 1.3 6.120z"/>',
    safespace: '<path d="M12 20c-4.6 0-8.2-2.6-9.5-7 2.3-.3 4.3.2 6 1.500M12 20c4.6 0 8.2-2.6 9.5-7-2.3-.3-4.3.2-6 1.500M12 20c-3-2.2-4.4-4.9-4.4-8S9 6.2 12 4c3 2.2 4.4 4.9 4.4 8s-1.4 5.8-4.4 8z"/>',
    addiction: '<path d="M12 21v-9M12 14c0-4 2.6-6.6 7.5-7 .2 4.9-2.5 7.5-7.5 7zM12 11.500C11.8 7.7 9.3 5.3 4.5 5c0 4.5 2.7 7 7.5 6.500zM8 21h8"/>',
    rendezvous: '<rect x="3.5" y="5" width="17" height="15.5" rx="3"/><path d="M3.5 10h17M8 2.800v4M16 2.800v4M8.7 15.300l2.3 2.2 4.3-4.3"/>',
    forum: '<path d="M4 4.500h11a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2H9l-4 3.500v-3.500H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2z"/><path d="M20 9.500a2 2 0 0 1 2 2v4.500a2 2 0 0 1-2 2h-.500v3L16 18h-3.5"/>',
    evenements: '<circle cx="8.5" cy="8" r="3.2"/><path d="M2.5 20c0-3.5 2.6-5.8 6-5.800s6 2.3 6 5.800M15.5 5a3.2 3.2 0 0 1 0 6M17.5 14.600c2.4.700 4 2.7 4 5.4"/>',
    page: '<path d="M4 12h16M4 6.500h16M4 17.500h10"/>'
  };
  var MODULES = [
    ['meteo', 'Météo', 'Météo émotionnelle'],
    ['safespace', 'Calme', '5 min de calme'],
    ['addiction', 'Suivi', 'Cycle invisible'],
    ['rendezvous', 'Rendez-vous', 'Rendez-vous'],
    ['forum', 'Entraide', "Cercle d'entraide"],
    ['evenements', 'Événements', 'Événements']
  ];
  var PICS = { meteo: 'module-meteo.jpg', safespace: 'module-calme.jpg', addiction: 'module-suivi.jpg', rendezvous: 'module-rendezvous.jpg', forum: 'module-forum.jpg', evenements: 'module-evenements.jpg', profile: 'module-profil.jpg', home: 'module-accueil-membre.jpg', medecin: 'module-accueil-medecin.jpg' };
  var MARK = '<svg class="tqs-mark" viewBox="0 0 40 40" aria-hidden="true"><rect width="40" height="40" rx="12" fill="#5A334A"/><path d="M12.5 25.500h15a5 5 0 0 0 .6-9.96 7.6 7.6 0 0 0-14.5 1.2 4.46 4.46 0 0 0-1.1 8.760z" fill="#F4EFE6"/><path d="M9 30.500c2.7-2 5-2 7.5 0s4.8 2 7.5 0 4.8-2 7 0" fill="none" stroke="#9DB3A1" stroke-width="2.2" stroke-linecap="round"/></svg>';

  function icon(key) { return '<svg class="tqs-i" viewBox="0 0 24 24" aria-hidden="true">' + (ICONS[key] || ICONS.page) + '</svg>'; }
  /* Icônes dessinées pour « 5 min de calme » : elles remplacent les emojis à l'affichage.
     L'emoji reste la valeur enregistrée dans la base, rien d'autre ne change. */
  var CALM = {
    souffle: ['🌬️', 'Souffle', '<path class="f1" d="M6 40c8-9 19-9 27-3s17 5 25-3v9c-8 8-17 9-25 3s-19-6-27 3z"/><path d="M6 24h29a7 7 0 1 0-6.500-9.500M6 33h42a7.500 7.500 0 1 1-6.800 10.700M12 42h16a6 6 0 1 1-5.400 8.600"/>'],
    feuille: ['🌿', 'Feuille', '<path class="f1" d="M30 40C14 40 9 30 9 19c13 0 21 8 21 21z"/><path class="f2" d="M33 31c0-14 9-22 22-22 0 14-8 22-22 22z"/><path class="f1" d="M35 47c2-10 10-15 20-14-1 10-9 16-20 14z"/><path d="M30 40C14 40 9 30 9 19c13 0 21 8 21 21zM33 31c0-14 9-22 22-22 0 14-8 22-22 22zM35 47c2-10 10-15 20-14-1 10-9 16-20 14zM17 27c7 6 13 13 16 30M47 17c-9 8-15 20-15 32"/>'],
    lune: ['🌙', 'Lune', '<path class="f2" d="M40 8a24 24 0 1 0 15 34A20 20 0 0 1 40 8z"/><path d="M40 8a24 24 0 1 0 15 34A20 20 0 0 1 40 8zM51 14v8M47 18h8M45 30v5M42.500 32.500h5"/>'],
    lotus: ['🪷', 'Lotus', '<path class="f1" d="M32 50C18 50 8 43 5 30c8-1 14 1 19 6M32 50c14 0 24-7 27-20-8-1-14 1-19 6"/><path class="f2" d="M32 50c-9-7-13-14-13-22 0-7 5-13 13-18 8 5 13 11 13 18 0 8-4 15-13 22z"/><path d="M32 50C18 50 8 43 5 30c6-.700 11 .300 15 3M32 50c14 0 24-7 27-20-6-.700-11 .300-15 3M32 50c-9-7-13-14-13-22 0-7 5-13 13-18 8 5 13 11 13 18 0 8-4 15-13 22zM20 57h24"/>'],
    vague: ['🌊', 'Vague', '<circle class="f2" cx="42" cy="17" r="8"/><path class="f1" d="M5 38c9-8 18-8 27 0s18 8 27 0v16H5z"/><path d="M5 38c9-8 18-8 27 0s18 8 27 0M5 49c9-8 18-8 27 0s18 8 27 0"/><circle cx="42" cy="17" r="8"/>'],
    soleil: ['☀️', 'Soleil', '<circle class="f2" cx="32" cy="32" r="12"/><circle cx="32" cy="32" r="12"/><path d="M32 6v7M32 51v7M6 32h7M51 32h7M13.600 13.600l5 5M45.400 45.400l5 5M50.400 13.600l-5 5M18.600 45.400l-5 5"/>'],
    son: ['🎵', 'Musique', '<ellipse class="f1" cx="18" cy="47" rx="8" ry="6.500"/><ellipse class="f2" cx="46" cy="42" rx="8" ry="6.500"/><path d="M26 47V17l28-6v31M26 26l28-6"/><ellipse cx="18" cy="47" rx="8" ry="6.500"/><ellipse cx="46" cy="42" rx="8" ry="6.500"/>'],
    coeur: ['💜', 'Cœur', '<path class="f2" d="M32 54C16 43 8 34 8 24c0-8 6-13 12-13 5 0 9 2.500 12 7 3-4.500 7-7 12-7 6 0 12 5 12 13 0 10-8 19-24 30z"/><path d="M32 54C16 43 8 34 8 24c0-8 6-13 12-13 5 0 9 2.500 12 7 3-4.500 7-7 12-7 6 0 12 5 12 13 0 10-8 19-24 30z"/>']
  };
  var EMOJI = /[\u{1F300}-\u{1FAFF}\u2600-\u2604\u2618\u2661\u2665\u2728\u2763\u2764\u2B50](?:[\uFE0F\u{1F3FB}-\u{1F3FF}]|\u200D[\u{1F300}-\u{1FAFF}\u2640-\u2764]\uFE0F?)*/gu;
  function calmKind(t) {
    return /[🌬💨😮]/u.test(t) ? 'souffle' : /[🌿🍃🌱🍀☘🌳🌲🍂]/u.test(t) ? 'feuille' : /[🌙🌛🌜🌕⭐✨🌟😴💤]/u.test(t) ? 'lune' : /[🌊💧💦🌧]/u.test(t) ? 'vague' : /[☀🌞🌤🌅]/u.test(t) ? 'soleil' : /[🎵🎶🔊🎧]/u.test(t) ? 'son' : /[❤💜💚💙💛♥]/u.test(t) ? 'coeur' : 'lotus';
  }
  function calmIcon(kind) { return '<svg class="tqs-cal" viewBox="0 0 64 64" aria-hidden="true">' + CALM[kind][2] + '</svg>'; }
  /* Icônes dessinées pour le Suivi (cadenas, tampons et récompenses du passeport) : affichage seulement. */
  var PASS = {
    cadenas: ['🔒', '<path d="M20 29v-8a12 12 0 0 1 24 0v8" stroke-width="4.400"/><path class="f2" d="M14 28h36a4 4 0 0 1 4 4v10c0 10-9 16-22 16S10 52 10 42V32a4 4 0 0 1 4-4z"/><path d="M14 28h36a4 4 0 0 1 4 4v10c0 10-9 16-22 16S10 52 10 42V32a4 4 0 0 1 4-4z"/><path class="f1" d="M32 46c-6-1-9-5-9-11 6 0 9 4 9 11zM32 46c6-1 9-5 9-11-6 0-9 4-9 11z"/><path d="M32 52v-6M32 46c-6-1-9-5-9-11 6 0 9 4 9 11zM32 46c6-1 9-5 9-11-6 0-9 4-9 11z" stroke-width="2"/>'],
    pause: ['📵', '<rect class="f1" x="19" y="7" width="26" height="50" rx="6"/><rect x="19" y="7" width="26" height="50" rx="6"/><path class="f2" d="M36 22a10 10 0 1 0 5 15 9 9 0 0 1-5-15z"/><path d="M36 22a10 10 0 1 0 5 15 9 9 0 0 1-5-15zM29 51h6"/>'],
    livre: ['📖', '<path class="f1" d="M32 18C25 12 16 11 7 13v36c9-2 18-1 25 5z"/><path class="f2" d="M32 18c7-6 16-7 25-5v36c-9-2-18-1-25 5z"/><path d="M32 18C25 12 16 11 7 13v36c9-2 18-1 25 5 7-6 16-7 25-5V13c-9-2-18-1-25 5zM32 18v36M14 23c4 0 8 .500 11 2M14 33c4 0 8 .500 11 2M50 23c-4 0-8 .500-11 2M50 33c-4 0-8 .500-11 2"/>'],
    plume: ['✍️', '<path class="f1" d="M54 8C34 9 20 22 18 44c18 0 33-12 36-36z"/><path d="M54 8C34 9 20 22 18 44c18 0 33-12 36-36zM10 56c5-15 15-27 30-36M28 34l12 1M23 41l10 1M24 56h28"/>'],
    palette: ['🎨', '<path class="f2" d="M32 9C18 9 7 19 7 32s10 23 23 23c5 0 6-3 5-6-2-5 1-8 6-8h7c6 0 9-4 9-10C57 18 46 9 32 9z"/><circle class="f1" cx="20" cy="28" r="4"/><circle class="f1" cx="31" cy="20" r="4"/><circle class="f1" cx="43" cy="25" r="4"/><path d="M32 9C18 9 7 19 7 32s10 23 23 23c5 0 6-3 5-6-2-5 1-8 6-8h7c6 0 9-4 9-10C57 18 46 9 32 9z"/><circle cx="20" cy="28" r="4"/><circle cx="31" cy="20" r="4"/><circle cx="43" cy="25" r="4"/><circle cx="20" cy="40" r="3"/>'],
    meditation: ['🧘', '<circle class="f2" cx="32" cy="14" r="7"/><path class="f1" d="M32 25c-7 0-10 5-10 11v9h20v-9c0-6-3-11-10-11z"/><path d="M22 34L9 45M42 34l13 11M22 44v-8c0-6 3-11 10-11s10 5 10 11v8M22 44c-7 1-13 4-13 7s4 5 10 4l13-4 13 4c6 1 10-1 10-4s-6-6-13-7"/><circle cx="32" cy="14" r="7"/>'],
    calendrier: ['📅', '<rect class="f1" x="9" y="13" width="46" height="43" rx="6"/><path class="f2" d="M32 50c-7-5-10-8-10-12 0-3 2-5 5-5 2 0 4 1 5 3 1-2 3-3 5-3 3 0 5 2 5 5 0 4-3 7-10 12z"/><rect x="9" y="13" width="46" height="43" rx="6"/><path d="M9 25h46M21 7v11M43 7v11M32 50c-7-5-10-8-10-12 0-3 2-5 5-5 2 0 4 1 5 3 1-2 3-3 5-3 3 0 5 2 5 5 0 4-3 7-10 12z"/>'],
    etirement: ['🤸', '<circle class="f2" cx="32" cy="17" r="6.500"/><path class="f1" d="M27 28h10l3 14H24z"/><circle cx="32" cy="17" r="6.500"/><path d="M12 9c1 11 7 17 15 19h10c8-2 14-8 15-19M27 28l-3 14-9 15M37 28l3 14 9 15M24 42h16"/>'],
    brise: ['🍃', '<path class="f1" d="M20 32C20 18 31 9 54 9c1 21-9 32-23 32-7 0-11-4-11-9z"/><path d="M20 32C20 18 31 9 54 9c1 21-9 32-23 32-7 0-11-4-11-9zM12 44c9-7 18-14 29-23M7 53c6-4 12-4 18 0s12 4 18 0M36 48c5-3 10-3 15 0"/>'],
    etoile: ['🌟', '<path class="f2" d="M32 8l7 16 17 2-13 11 4 17-15-9-15 9 4-17L8 26l17-2z"/><path d="M32 8l7 16 17 2-13 11 4 17-15-9-15 9 4-17L8 26l17-2zM52 8v7M48.500 11.500h7M10 45v6M7 48h6"/>'],
    fleur: ['🌸', '<path class="f2" d="M32 28c-9-6-9-18 0-22 9 4 9 16 0 22zM36 31c3-10 14-14 21-7-1 9-13 14-21 7zM35 36c10 0 18 9 13 18-9 1-16-9-13-18zM29 36c3 9-4 19-13 18-5-9 3-18 13-18zM28 31c-8 7-20 2-21-7 7-7 18-3 21 7z"/><path d="M32 28c-9-6-9-18 0-22 9 4 9 16 0 22zM36 31c3-10 14-14 21-7-1 9-13 14-21 7zM35 36c10 0 18 9 13 18-9 1-16-9-13-18zM29 36c3 9-4 19-13 18-5-9 3-18 13-18zM28 31c-8 7-20 2-21-7 7-7 18-3 21 7z"/><circle class="f1" cx="32" cy="32" r="5"/><circle cx="32" cy="32" r="5"/>'],
    papillon: ['🦋', '<path class="f2" d="M32 30C27 15 15 8 7 12c-3 11 4 22 25 22zM32 30c5-15 17-22 25-18 3 11-4 22-25 22z"/><path class="f1" d="M32 34c-13 0-20 6-17 16 8 5 15-2 17-14zM32 34c13 0 20 6 17 16-8 5-15-2-17-14z"/><path d="M32 30C27 15 15 8 7 12c-3 11 4 22 25 22zM32 30c5-15 17-22 25-18 3 11-4 22-25 22zM32 34c-13 0-20 6-17 16 8 5 15-2 17-14zM32 34c13 0 20 6 17 16-8 5-15-2-17-14zM32 24v26M32 24c-1-6-4-9-7-10M32 24c1-6 4-9 7-10"/>'],
    eclat: ['✦', '<path class="f2" d="M32 7c2 16 9 23 25 25-16 2-23 9-25 25-2-16-9-23-25-25 16-2 23-9 25-25z"/><path d="M32 7c2 16 9 23 25 25-16 2-23 9-25 25-2-16-9-23-25-25 16-2 23-9 25-25z"/>'],
    feuille: ['🌿', CALM.feuille[2]], lune: ['🌙', CALM.lune[2]], lotus: ['🪷', CALM.lotus[2]]
  };
  function passIcon(k) { return '<svg class="tqs-cal" viewBox="0 0 64 64" aria-hidden="true">' + PASS[k][1] + '</svg>'; }
  function el(tag, cls, html) { var n = document.createElement(tag); if (cls) n.className = cls; if (html) n.innerHTML = html; return n; }
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function moduleUrl(key) { return base + '/view/front/' + key + '/index.php'; }
  function keyOf(url) {
    var m = /\/(?:modules|view\/(?:front|back))\/(meteo|safespace|addiction|sponsor|rendezvous|forum|evenements)\//.exec(url);
    return m ? (m[1] === 'sponsor' ? 'evenements' : m[1]) : '';
  }

  var body = document.body;
  var still = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var isAdmin = body.classList.contains('admin');
  var isAuth = body.classList.contains('auth');
  var isFront = body.classList.contains('front');
  var key = keyOf(path);
  // Un médecin n'a accès qu'à ces trois espaces (voir modules() côté PHP)
  var allowed = MODULES.filter(function (m) { return !body.classList.contains('role-medecin') || /rendezvous|forum|evenements/.test(m[0]); });

  /* ---------- Icônes à la place des numéros ---------- */
  $$('.module').forEach(function (a) {
    var i = $('.ico', a), k = keyOf(a.href);
    if (i && k) i.innerHTML = icon(k);
  });

  /* ---------- 5 min de calme : icônes maison ---------- */
  /* ---------- Suivi : cadenas et passeport dessinés ---------- */
  if (key === 'addiction') {
    var passKind = function (txt) { return Object.keys(PASS).filter(function (k) { return txt.indexOf(PASS[k][0].replace('\uFE0F', '')) === 0; })[0]; };
    $$('.passport-symbol, .passport-reward-icon, .passport-locked-reward > span').forEach(function (n) {
      var k = passKind(n.textContent.trim());
      if (k) { n.innerHTML = passIcon(k); n.classList.add('tqs-pass'); n.setAttribute('data-k', k); }
    });
    var locks = document.createTreeWalker(body, NodeFilter.SHOW_TEXT), found = [], lt;
    while ((lt = locks.nextNode())) if (lt.data.indexOf('🔒') > -1 && !lt.parentNode.closest('script,style,textarea,select')) found.push(lt);
    found.forEach(function (n) {
      var i = n.data.indexOf('🔒'), s = el('span', 'tqs-pass tqs-pass-inline', passIcon('cadenas')); s.setAttribute('data-k', 'cadenas');
      var rest = n.splitText(i); rest.data = rest.data.slice('🔒'.length).replace(/^\uFE0F?\s*/, ' '); n.parentNode.insertBefore(s, rest);
    });
  }

  if (key === 'safespace') {
    $$('option').forEach(function (o) { if (o.textContent.search(EMOJI) > -1) o.textContent = o.textContent.replace(EMOJI, '').trim(); });
    var walk = document.createTreeWalker(body, NodeFilter.SHOW_TEXT), spots = [], t;
    while ((t = walk.nextNode())) if (t.data.search(EMOJI) > -1 && !t.parentNode.closest('script,style,textarea,select')) spots.push(t);
    spots.forEach(function (n) {
      var frag = document.createDocumentFragment(), at = 0;
      n.data.replace(EMOJI, function (m, i) {
        frag.appendChild(document.createTextNode(n.data.slice(at, i)));
        var s = el('span', 'tqs-calm', calmIcon(calmKind(m))); s.setAttribute('data-k', calmKind(m)); frag.appendChild(s);
        at = i + m.length;
      });
      frag.appendChild(document.createTextNode(n.data.slice(at)));
      n.parentNode.replaceChild(frag, n);
    });
    $$('.exo-visual, .exercise-cue, .thumb-empty, .icon-cell').forEach(function (v) {
      if ($('img', v)) return;
      var s = $('.tqs-calm', v);
      if (!s && !v.matches('.icon-cell')) { s = el('span', 'tqs-calm', calmIcon('lotus')); ($('.rings', v) || v).appendChild(s); }
      v.setAttribute('data-k', s ? s.getAttribute('data-k') || 'lotus' : '');
    });
    // Administration : on choisit l'icône en image ; le champ d'origine est rempli et envoyé comme avant
    var field = document.getElementById('icone');
    if (field && field.type === 'text') {
      var pick = el('div', 'tqs-pick'); pick.setAttribute('role', 'group'); pick.setAttribute('aria-label', 'Icône');
      var mark = function () { $$('button', pick).forEach(function (b) { b.setAttribute('aria-pressed', String(!!field.value.trim() && b.getAttribute('data-k') === calmKind(field.value))); }); };
      Object.keys(CALM).forEach(function (k) {
        var b = el('button', '', calmIcon(k) + '<span>' + CALM[k][1] + '</span>'); b.type = 'button'; b.setAttribute('data-k', k);
        b.addEventListener('click', function () { field.value = b.getAttribute('aria-pressed') === 'true' ? '' : CALM[k][0]; field.dispatchEvent(new Event('input', { bubbles: true })); mark(); });
        pick.appendChild(b);
      });
      field.after(pick); field.hidden = true; mark();
    }
  }

  /* ---------- Tableaux lisibles sur téléphone ---------- */
  $$('table').forEach(function (t) {
    var head = t.rows[0];
    if (!head || !$('th', head) || $('td', head)) return;
    head.classList.add('tqs-headrow');
    var labels = $$('th', head).map(function (th) { return th.textContent.trim(); });
    $$('tr', t).forEach(function (r) {
      if (r === head) return;
      $$('td', r).forEach(function (td, i) { if (td.parentNode === r) td.setAttribute('data-l', labels[i] || ''); });
    });
    t.classList.add('tqs-stack');
  });

  /* ---------- Barre principale ---------- */
  var top = $$('nav').filter(function (n) { return !n.matches('.module-menu,.ic-module-nav'); })[0];
  function burger(nav) {
    var b = el('button', 'tqs-burger');
    b.type = 'button'; b.textContent = 'Menu'; b.setAttribute('aria-expanded', 'false');
    b.addEventListener('click', function () {
      var open = nav.classList.toggle('tqs-open');
      b.setAttribute('aria-expanded', String(open)); b.textContent = open ? 'Fermer' : 'Menu';
    });
    $('strong', nav).after(b);
  }
  if (top && (isFront || isAdmin || isAuth)) {
    $('strong', top).insertAdjacentHTML('afterbegin', MARK);
    if (isFront) {
      var links = el('div', 'tqs-links');
      allowed.forEach(function (m) {
        var a = el('a'); a.href = moduleUrl(m[0]); a.innerHTML = icon(m[0]) + m[1];
        if (m[0] === key) a.setAttribute('aria-current', 'page');
        links.appendChild(a);
      });
      $('strong', top).after(links);
      burger(top);
    }
    if (isAdmin) {
      $$('span a', top).forEach(function (a) {
        var k = /\/view\/back\//.test(a.href) ? keyOf(a.href) : '';
        if (k) a.insertAdjacentHTML('afterbegin', icon(k));
        if ((k && k === key) || a.pathname === path) a.setAttribute('aria-current', 'page');
      });
      burger(top);
    }
  }
  $$('.module-menu a').forEach(function (a) {
    if (a.pathname + a.search === path + location.search && !a.hash) { a.classList.add('active'); a.setAttribute('aria-current', 'page'); }
  });

  /* ---------- Bandeau de titre, identique dans chaque module ---------- */
  function buildHero() {
    if ($('.bloom-magazine')) return;                       // le magazine a déjà sa couverture
    var root = $('main') || $('.container');
    if (!root) return;
    var isProfile = body.classList.contains('profile');
    var h = isProfile ? null : $('.hero h1, h1.module-title, .exo-info h1, h1, .card h2', root);
    if (!h && !isProfile) return;
    var art = key || (isProfile ? 'profile' : body.classList.contains('role-medecin') ? 'medecin' : 'home');
    var hero = el('section', 'tqs-hero tqs-art tqs-' + art), mod = MODULES.filter(function (m) { return m[0] === key; })[0];
    hero.style.setProperty('--pic', 'url("' + base + '/assets/img/' + PICS[art] + '")');

    if (mod || isProfile) {
      var crumb = el('nav', 'tqs-crumb'); crumb.setAttribute('aria-label', 'Fil d’Ariane');
      var a = el('a'); a.href = base + '/view/front/home.php'; a.textContent = 'Accueil'; crumb.appendChild(a);
      if (mod) {
        crumb.appendChild(document.createTextNode('/'));
        var b = el('a'); b.href = moduleUrl(key); b.textContent = mod[2]; crumb.appendChild(b);
      }
      hero.appendChild(crumb);
    }
    var title = el('h1'); title.textContent = isProfile ? 'Mon profil' : h.textContent.trim() || (mod ? mod[2] : 'Accueil'); hero.appendChild(title);
    var actions = el('div', 'tqs-hero-actions');

    if (h) {
      var box = h.closest('.forum-head') || h, next = box.nextElementSibling, own = h.closest('.hero');
      if (next && next.tagName === 'P' && (own || next.matches('.muted,.lead')) && !$('a,button,input', next)) {
        var p = el('p'); p.textContent = next.textContent.trim(); hero.appendChild(p); next.classList.add('tqs-moved');
      } else if (key === 'rendezvous' && $('.rdv-form', root)) {
        var d = el('p'); d.textContent = 'Choisissez un spécialiste et une date, puis décrivez votre besoin en quelques mots.'; hero.appendChild(d);
      }
      if (own) $$('a', own).forEach(function (x) { actions.appendChild(x); });
      if (box !== h) $$('a.btn', box).forEach(function (x) { actions.appendChild(x); });
      if (h.matches('.module-title') && next && next.matches('.actions') && !$('form', next)) {
        $$('a', next).forEach(function (x) { actions.appendChild(x); }); next.classList.add('tqs-moved');
      }
      h.classList.add('tqs-moved'); if (box !== h) box.classList.add('tqs-moved');
      // la carte d'origine est masquée si elle ne contenait que le titre
      var wrap = own || h.closest('.card');
      if (wrap && !$$(':scope > *', wrap).some(function (c) { return !c.matches('.tqs-moved,.eyebrow,.subtitle'); })) wrap.classList.add('tqs-moved');
    }
    hero.appendChild(actions);
    if (key === 'safespace' && !$('.exo-player')) { var br = el('div', 'tqs-breathe'); br.setAttribute('aria-hidden', 'true'); hero.appendChild(br); }
    var sub = $('.module-menu, .ic-module-nav');
    if (sub) { sub.before(hero); } else { (root.closest('body > *') || root).before(hero); }
  }
  if (isFront) buildHero();
  // Tableau de bord de l'administration : même bandeau d'accueil que l'espace membre
  if (isAdmin && /\/view\/back\/dashboard\.(php|html)$/.test(path)) {
    var dash = el('section', 'tqs-hero tqs-art tqs-home', '<h1>Tableau de bord</h1><p>Suivez les comptes et gérez les espaces du site.</p>');
    dash.style.setProperty('--pic', 'url("' + base + '/assets/img/' + PICS.home + '")');
    $('.container').before(dash);
  }

  /* ---------- Aide urgente et pied de page ---------- */
  var HELP = '<p><b>Besoin d’aide tout de suite ?</b>The Quiet Storm n’est pas un service d’urgence. En cas de danger immédiat pour vous ou pour quelqu’un d’autre, appelez le SAMU ou rendez-vous aux urgences les plus proches.</p><a href="tel:190">Appeler le 190</a>';
  function help() { var h = el('section', 'tqs-help', HELP); h.id = 'aide'; h.setAttribute('aria-label', 'Aide urgente'); return h; }
  if (isFront) {
    var foot = el('footer', 'tqs-foot');
    foot.appendChild(help());
    foot.appendChild(el('div', 'tqs-foot-main',
      '<div><strong>' + MARK + 'The Quiet Storm</strong><p>Un espace calme pour prendre soin de votre santé mentale, à votre rythme.</p></div>' +
      '<div><b>Espaces</b>' + allowed.map(function (m) { return '<a href="' + moduleUrl(m[0]) + '">' + m[2] + '</a>'; }).join('') + '</div>' +
      '<div><b>Mon compte</b><a href="' + base + '/view/front/home.php">Accueil</a><a href="' + base + '/view/front/profile.php">Mon profil</a><a href="' + base + '/view/front/logout.php">Déconnexion</a></div>'));
    body.appendChild(foot);
    var side = top && $(':scope > span', top);
    if (side) { var ha = el('a'); ha.href = '#aide'; ha.textContent = 'Aide'; side.prepend(ha); }
  }

  /* ---------- Connexion / inscription ---------- */
  if (isAuth) {
    var pic = el('aside', 'tqs-auth-pic', '<a href="' + base + '/view/front/accueil.php">' + MARK + 'The Quiet Storm</a><p>Votre refuge au calme,<br>au cœur de la tempête</p>');
    body.prepend(pic);
    var card = $('.card'), hello = $('h2', card), where = /login/.test(path) ? 'login' : /register/.test(path) ? 'register' : /forgot/.test(path) ? 'forgot' : 'reset';
    if (where === 'login' || where === 'register') {
      var tabs = el('nav', 'tqs-tabs'); tabs.setAttribute('aria-label', 'Accès au compte');
      [['login', 'Connexion'], ['register', 'Inscription']].forEach(function (t) {
        var a = el('a'); a.href = base + '/view/front/' + t[0] + '.php'; a.textContent = t[1];
        if (t[0] === where) a.setAttribute('aria-current', 'page');
        tabs.appendChild(a);
      });
      card.prepend(tabs);
    } else {
      var back = el('a', 'tqs-back'); back.href = base + '/view/front/login.php'; back.textContent = '← Retour à la connexion'; card.prepend(back);
    }
    var lead = { login: 'Bon retour parmi nous. Prenez votre temps.', register: 'Quelques informations, et votre espace est prêt.' }[where];
    if (lead) { if (where === 'login') hello.textContent = 'Bienvenue'; hello.after(el('p', 'tqs-auth-sub', lead)); }

    /* Une icône dans les champs, et un bouton pour relire son mot de passe */
    var FI = {
      email: '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="M4 7.500l8 6 8-6"/>',
      password: '<rect x="4.500" y="10.500" width="15" height="10" rx="3"/><path d="M8 10.500V8a4 4 0 0 1 8 0v2.500M12 14.500v2"/>',
      eye: '<path d="M2.500 12S6 5.500 12 5.500 21.500 12 21.500 12 18 18.500 12 18.500 2.500 12 2.500 12z"/><circle cx="12" cy="12" r="3"/><path class="off" d="M4 20L20 4"/>',
      person: '<circle cx="12" cy="8" r="3.800"/><path d="M4.500 20.500c0-4 3.200-6.500 7.500-6.500s7.500 2.500 7.500 6.500"/>',
      doctor: '<path d="M6 3.500v5a4.500 4.500 0 0 0 9 0v-5M10.500 13v2.500a5 5 0 0 0 9 3v-3"/><circle cx="19.500" cy="13.500" r="2"/>'
    };
    var fi = function (k) { return '<svg class="tqs-i" viewBox="0 0 24 24" aria-hidden="true">' + FI[k] + '</svg>'; };
    $$('input[name=email], input[type=password]', card).forEach(function (f) {
      var secret = f.type === 'password', box = el('span', 'tqs-field', fi(secret ? 'password' : 'email'));
      f.before(box); box.appendChild(f);
      if (!secret) return;
      f.setAttribute('data-eye', '');
      var eye = el('button', 'tqs-eye', fi('eye')); eye.type = 'button'; eye.setAttribute('aria-label', 'Afficher le mot de passe'); eye.setAttribute('aria-pressed', 'false');
      eye.addEventListener('click', function () {
        var on = f.type === 'password'; f.type = on ? 'text' : 'password';
        eye.setAttribute('aria-pressed', String(on)); eye.setAttribute('aria-label', on ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
      });
      box.appendChild(eye);
    });
    // le mot de passe est toujours envoyé depuis un champ « mot de passe »
    $$('form', card).forEach(function (f) { f.addEventListener('submit', function () { $$('[data-eye]', f).forEach(function (x) { x.type = 'password'; }); }, true); });

    if (where === 'login') {
      var lost = $('a[href*=forgot]', card), more = lost && lost.parentNode, join = more && $('a[href*=register]', more);
      if (join) {
        var fg = el('p', 'tqs-forgot'); fg.appendChild(lost); $('form > button', card).before(fg);
        more.className = 'tqs-auth-more'; more.textContent = 'Nouveau ici ? '; more.appendChild(join);
      }
    }
    var role = where === 'register' && document.getElementById('role');
    if (role) {
      var roles = el('div', 'tqs-roles'); roles.setAttribute('role', 'group'); roles.setAttribute('aria-label', 'Je suis');
      var sync = function () { $$('button', roles).forEach(function (b) { b.setAttribute('aria-pressed', String(b.value === role.value)); }); };
      $$('option', role).forEach(function (o) {
        var b = el('button', '', fi(o.value === 'medecin' ? 'doctor' : 'person')); b.type = 'button'; b.value = o.value;
        b.appendChild(el('span')).textContent = o.textContent;
        b.addEventListener('click', function () { role.value = o.value; role.dispatchEvent(new Event('change', { bubbles: true })); sync(); });
        roles.appendChild(b);
      });
      role.after(roles); role.hidden = true; sync();
    }
  }

  /* ---------- Page d'accueil publique ---------- */
  var barre = $('.barre');
  if (barre) {
    var logo = $('.logo', barre); logo.innerHTML = MARK + '<span>The Quiet Storm</span>';
    var btns = $$('.hero .bouton');
    if (btns.length) { var cta = el('div', 'tqs-cta'); btns[0].before(cta); btns.forEach(function (x) { cta.appendChild(x); }); }
    $$('.carte').forEach(function (c) {
      var t = $('h3', c).textContent.trim(), m = MODULES.filter(function (x) { return x[2] === t; })[0];
      if (m) c.insertAdjacentHTML('afterbegin', '<span class="tqs-ico">' + icon(m[0]) + '</span>');
    });
    /* Pluie : chaque goutte a sa profondeur, donc sa longueur, son épaisseur, sa vitesse et sa transparence.
       Renvoie une fonction qui lance ou arrête l'animation (rien ne tourne quand la pluie est invisible). */
    function rain(cv) {
      var g = cv.getContext('2d'), W = 0, H = 0, drops = [], rings = [], on = false, live = false, last = 0, SLANT = -.13;
      var streak = document.createElement('canvas'); streak.width = 6; streak.height = 64;
      var sg = streak.getContext('2d'), fade = sg.createLinearGradient(0, 0, 0, 64);
      fade.addColorStop(0, 'rgba(255,255,255,0)'); fade.addColorStop(.75, 'rgba(255,255,255,.8)'); fade.addColorStop(1, '#fff');
      sg.fillStyle = fade; sg.beginPath(); sg.moveTo(3, 0); sg.lineTo(5.4, 60); sg.quadraticCurveTo(3, 67, .6, 60); sg.fill();
      function drop(d, anywhere) {
        var z = Math.pow(Math.random(), 1.9);
        d.z = z; d.len = 12 + z * 52 + Math.random() * 14; d.w = .9 + z * 1.7; d.a = .3 + z * .5 + Math.random() * .15; d.v = 430 + z * 760 + Math.random() * 130;
        d.x = Math.random() * (W + H * .15); d.end = H * (.8 + z * .14 + Math.random() * .12); d.y = anywhere ? Math.random() * H : -d.len - Math.random() * H * .35;
        return d;
      }
      function size() {
        var k = Math.min(window.devicePixelRatio || 1, 2), w = cv.clientWidth, h = cv.clientHeight; if (w === W && h === H) return;
        W = w; H = h; cv.width = w * k; cv.height = h * k; g.setTransform(k, 0, 0, k, 0, 0); drops = []; rings = [];
        for (var n = Math.min(380, Math.round(w * h / 1900)); n--;) drops.push(drop({}, true));
      }
      function frame(t) {
        if (!on) { live = false; return; }
        var dt = Math.min(.05, (t - last) / 1000 || 0); last = t; g.clearRect(0, 0, W, H);
        drops.forEach(function (d) {
          d.y += d.v * dt; d.x += d.v * dt * SLANT;
          if (d.y > d.end) { if (d.z > .12 && rings.length < 60) rings.push({ x: d.x, y: d.end, z: d.z, t: 0 }); drop(d); return; }
          g.save(); g.globalAlpha = Math.min(1, d.a); g.transform(1, 0, SLANT, 1, d.x, d.y); g.drawImage(streak, -d.w / 2, -d.len, d.w, d.len); g.restore();
        });
        g.strokeStyle = g.fillStyle = '#fff';
        rings = rings.filter(function (r) {
          r.t += dt * 3.2; if (r.t >= 1) return false;
          var s = 1.5 + r.z * 5, up = Math.sin(r.t * Math.PI) * s * 1.3;
          g.globalAlpha = (1 - r.t) * .6; g.lineWidth = .8; g.beginPath(); g.ellipse(r.x, r.y, s * (.3 + r.t), s * (.3 + r.t) * .3, 0, 0, 7); g.stroke();
          g.beginPath(); g.arc(r.x - s * r.t, r.y - up, .8, 0, 7); g.arc(r.x + s * r.t * .8, r.y - up * .75, .65, 0, 7); g.fill();
          return true;
        });
        g.globalAlpha = 1; requestAnimationFrame(frame);
      }
      return function (go) { size(); on = go; if (on && !live) { live = true; last = performance.now(); requestAnimationFrame(frame); } };
    }
    /* La tempête s'apaise au fil du défilement : --calm passe de 0 à 1 */
    var hero = $('.hero');
    if (hero) {
      var sky = el('div', 'tqs-sky', '<canvas class="tqs-rain"></canvas>');
      sky.setAttribute('aria-hidden', 'true'); hero.prepend(el('div', 'tqs-dark'), sky);
      var stage = el('div', 'tqs-stage'); hero.before(stage); stage.appendChild(hero);
      if (!still) {
        stage.classList.add('is-live');
        var shower = rain($('.tqs-rain', sky)), busy = false, paint = function () {
          busy = false;
          var run = stage.offsetHeight - hero.offsetHeight; if (run < 80) run = hero.offsetHeight * .55;
          var calm = Math.min(1, Math.max(0, window.scrollY / run));
          hero.style.setProperty('--calm', calm.toFixed(3)); shower(calm < .74);
        };
        var ask = function () { if (!busy) { busy = true; requestAnimationFrame(paint); } };
        window.addEventListener('scroll', ask, { passive: true }); window.addEventListener('resize', ask); paint();
      }
    }
    var waves = $('.vagues');
    if (waves) {
      waves.before(el('section', 'tqs-trust',
        '<div class="tqs-trust-pic"></div><div class="tqs-trust-txt"><h2>Avancez en confiance, à votre rythme</h2><dl>' +
        '<dt>Un pseudo dans le Cercle d’entraide</dt><dd>Vous échangez avec la communauté sans afficher votre nom.</dd>' +
        '<dt>Des professionnels validés</dt><dd>Chaque compte médecin est vérifié par l’administrateur avant d’être proposé.</dd>' +
        '<dt>Vos données restent les vôtres</dt><dd>Téléchargez-les, mettez votre compte en pause ou supprimez-le depuis votre profil.</dd></dl></div>'));
      waves.before(help());
    }
  }

  /* ---------- Rendez-vous : le même formulaire, présenté en trois étapes ----------
     Les champs, leurs noms et l'envoi ne changent pas ; ils sont seulement regroupés. */
  var rdv = $('form.rdv-form');
  if (rdv) {
    var cell = function (id) { var n = document.getElementById(id); return n && n.closest('.rdv-form > *'); };
    var who = [cell('rdv-nom'), cell('rdv-email')], when = [cell('rdv-specialite'), cell('rdv-date')];
    if (who.concat(when).every(Boolean)) {
      var names = ['Vos coordonnées', 'Médecin et date', 'Votre demande'], now = 0;
      var kids = Array.prototype.slice.call(rdv.children).filter(function (n) { return !n.matches('input[type=hidden],script'); });
      var parts = names.map(function () { return el('div', 'tqs-step'); });
      kids.forEach(function (n) { parts[who.indexOf(n) > -1 ? 0 : when.indexOf(n) > -1 ? 1 : 2].appendChild(n); });
      var bar = el('ol', 'tqs-steps', names.map(function (n) { return '<li>' + n + '</li>'; }).join(''));
      rdv.appendChild(bar); parts.forEach(function (p) { rdv.appendChild(p); });

      var go = function (n) {
        now = n;
        parts.forEach(function (p, i) { p.hidden = i !== n; });
        $$('li', bar).forEach(function (li, i) { li.classList.toggle('done', i < n); if (i === n) li.setAttribute('aria-current', 'step'); else li.removeAttribute('aria-current'); });
      };
      // Mêmes règles que app.js : on lui fait afficher ses propres messages
      var valid = function (part) {
        var bad = null;
        $$('input,select,textarea', part).forEach(function (f) {
          var wrong = window.QSValidate && f.name && window.QSValidate.check(f, rdv);
          if (wrong) f.dispatchEvent(new Event(f.tagName === 'SELECT' || f.id === 'rdv-date' ? 'change' : 'blur', { bubbles: true }));
          if ((wrong || f.classList.contains('invalid')) && !bad) bad = f;
        });
        if (bad) bad.focus();
        return !bad;
      };
      var move = function (n) { go(n); bar.scrollIntoView({ block: 'nearest' }); var f = $('input,select,textarea', parts[n]); if (f) f.focus({ preventScroll: true }); };
      parts.forEach(function (p, i) {
        var nav = el('div', 'tqs-stepnav'), send = $('button[type=submit]', p), b;
        if (i > 0) { b = el('button', 'btn-grey'); b.type = 'button'; b.textContent = 'Retour'; b.addEventListener('click', function () { move(i - 1); }); nav.appendChild(b); }
        if (i < 2) { b = el('button'); b.type = 'button'; b.textContent = 'Continuer'; b.addEventListener('click', function () { if (valid(p)) move(i + 1); }); nav.appendChild(b); }
        if (send) nav.appendChild(send);
        p.appendChild(nav);
      });
      rdv.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' && now < 2 && ev.target.tagName === 'INPUT') { ev.preventDefault(); if (valid(parts[now])) move(now + 1); }
      });
      // Si l'envoi est refusé, on revient à l'étape du premier champ en erreur
      rdv.addEventListener('submit', function () {
        setTimeout(function () {
          var bad = $('.invalid', rdv); if (!bad) return;
          parts.forEach(function (p, i) { if (p.contains(bad)) go(i); }); bad.focus();
        }, 0);
      });
      go(0);
    }
  }

  /* ---------- Apparition douce des cartes situées plus bas dans la page ---------- */
  if (!still && 'IntersectionObserver' in window) {
    var seen = new IntersectionObserver(function (list) {
      list.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('tqs-seen'); seen.unobserve(x.target); } });
    }, { rootMargin: '0px 0px -6% 0px' });
    $$('.module,.carte,.meteo-card,.card-event,.exo-card,.post-card,.stat-card,.bloom-panel,.sentiment-card').forEach(function (c, i) {
      if (c.getBoundingClientRect().top < innerHeight) return;
      c.classList.add('tqs-fade'); c.style.transitionDelay = (i % 3) * 70 + 'ms'; seen.observe(c);
    });
  }
})();
