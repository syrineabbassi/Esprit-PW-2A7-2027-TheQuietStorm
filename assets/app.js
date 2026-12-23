/* The Quiet Storm — contrôle de saisie côté navigateur (JavaScript)
 *
 * Ces règles reproduisent celles de helpers/validation.php. Le contrôle SERVEUR (PHP) reste celui qui fait foi :
 * ce fichier sert à prévenir l'utilisateur tout de suite, sans aller-retour avec le serveur.
 *
 * Utilisation dans le HTML (aucun JS inline : la Content-Security-Policy l'interdit) :
 *   <input data-rule="email" data-required="true"> règle de format
 *   data-match="mot_de_passe"                      doit être identique au champ de ce nom
 *   data-req-role="medecin"                        obligatoire seulement si <select name="role"> vaut "medecin"
 *   data-req-if="nouveau_mdp"                      obligatoire seulement si le champ nommé est rempli
 *   <form data-validate data-confirm="Sûr ?">      active le contrôle (+ boîte de confirmation)
 */
(function () {
  'use strict';

  var RULES = {
    name:      { test: function (v) { return /^[\p{L} \-']{2,50}$/u.test(v); }, msg: 'Entre 2 et 50 lettres (espaces, - et \' autorisés).' },
    pseudo:    { test: function (v) { return /^[A-Za-z0-9_]{3,20}$/.test(v); }, msg: '3 à 20 caractères : lettres, chiffres ou _.' },
    email:     { test: function (v) { return v.length <= 100 && /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v); }, msg: 'Adresse e-mail invalide (100 caractères max).' },
    phone:     { test: function (v) { return /^[0-9+ ]{8,15}$/.test(v); }, msg: '8 à 15 caractères : chiffres, + ou espace.' },
    password:  { test: function (v) { return v.length >= 8 && v.length <= 72 && /[A-Z]/.test(v) && /[0-9]/.test(v); }, msg: '8 à 72 caractères, avec au moins une majuscule et un chiffre.' },
    resetPassword: { test: function (v) { return v.length >= 8 && v.length <= 72 && /[A-Z]/.test(v) && /[a-z]/.test(v) && /[0-9]/.test(v) && /[^a-zA-Z0-9]/.test(v); }, msg: '8 à 72 caractères, une majuscule, une minuscule, un chiffre et un symbole.' },
    specialite:{ test: function (v) { return /^[\p{L}0-9 \-'\/,.()]{2,100}$/u.test(v); }, msg: '2 à 100 caractères.' },
    ordre:     { test: function (v) { return /^[A-Za-z0-9\/\- ]{3,50}$/.test(v); }, msg: '3 à 50 caractères : lettres, chiffres, / ou -.' },
    motif:     { test: function (v) { return v.length >= 5 && v.length <= 255; }, msg: 'Le motif doit contenir de 5 à 255 caractères.' },
    date:      { test: function (v) {
                   var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v); if (!m) return false;
                   var d = new Date(+m[1], +m[2] - 1, +m[3]);
                   if (d.getFullYear() !== +m[1] || d.getMonth() !== +m[2] - 1 || d.getDate() !== +m[3]) return false;
                   var now = new Date(), old = new Date(); old.setFullYear(now.getFullYear() - 120);
                   var today = new Date(now.getFullYear(), now.getMonth(), now.getDate());   // aujourd'hui à 00:00 (heure locale)
                   return d < today && d >= old;          // strictement avant aujourd'hui : on ne naît pas le jour de son inscription
                 }, msg: 'Date invalide (doit être antérieure à aujourd\'hui, et pas il y a plus de 120 ans).' },
    filled:    { test: function () { return true; }, msg: '' },
    search:    { test: function (v) { return v.length <= 50; }, msg: '50 caractères maximum.' }
  };
  var REQUIRED_MSG = 'Ce champ est obligatoire.';

  function isHidden(el) { return !!el.closest('.hidden'); }

  function isRequired(el, form) {
    if (el.hasAttribute('data-required')) return true;
    var r = el.getAttribute('data-req-role');
    if (r) { var sel = form.elements.role; return !!sel && sel.value === r; }
    var o = el.getAttribute('data-req-if');
    if (o) { var other = form.elements[o]; return !!other && other.value !== ''; }
    return false;
  }

  /** Retourne le message d'erreur d'un champ, ou '' s'il est valide */
  function check(el, form) {
    if (el.disabled || isHidden(el)) return '';
    if (el.type === 'file') {
      var f = el.files && el.files[0];
      if (!f) return isRequired(el, form) ? 'Choisissez une image.' : '';
      if (['image/jpeg', 'image/png', 'image/webp'].indexOf(f.type) === -1) return 'Format accepté : JPG, PNG ou WEBP.';
      if (f.size > 2 * 1024 * 1024) return 'Image trop lourde (2 Mo maximum).';
      return '';
    }
    var v = el.type === 'password' || el.tagName === 'SELECT' ? el.value : el.value.trim();
    if (v === '') return isRequired(el, form) ? REQUIRED_MSG : '';
    var rule = RULES[el.getAttribute('data-rule')];
    if (rule && !rule.test(v)) return rule.msg;
    var m = el.getAttribute('data-match');
    if (m && form.elements[m] && form.elements[m].value !== el.value) return 'Les mots de passe ne correspondent pas.';
    return '';
  }

  function errorBox(el) {
    var id = (el.id || el.name || 'f') + '-err';
    var box = document.getElementById(id);
    if (!box) {
      box = document.createElement('small');
      box.id = id; box.className = 'field-error'; box.setAttribute('role', 'alert');
      el.insertAdjacentElement('afterend', box);
    }
    return box;
  }

  function show(el, msg) {
    var box = errorBox(el);
    box.textContent = msg;
    box.hidden = msg === '';
    if (msg) { el.classList.add('invalid'); el.setAttribute('aria-invalid', 'true'); el.setAttribute('aria-describedby', box.id); }
    else { el.classList.remove('invalid'); el.removeAttribute('aria-invalid'); }
    return msg === '';
  }

  function fields(form) {
    return Array.prototype.filter.call(form.elements, function (el) {
      return el.name && el.name !== 'csrf' && el.type !== 'hidden' && el.type !== 'submit' && el.tagName !== 'BUTTON' &&
             (el.hasAttribute('data-rule') || el.hasAttribute('data-match') || el.hasAttribute('data-req-role') ||
              el.hasAttribute('data-req-if') || el.hasAttribute('data-required'));
    });
  }

  function initForm(form) {
    form.noValidate = true;                       // nos messages remplacent les bulles du navigateur (sans JS : validation native)
    var list = fields(form);

    list.forEach(function (el) {
      var evt = el.tagName === 'SELECT' || el.type === 'file' ? 'change' : 'blur';
      el.addEventListener(evt, function () { show(el, check(el, form)); });
      el.addEventListener('input', function () { if (el.classList.contains('invalid')) show(el, check(el, form)); });
    });
    // Un changement de rôle modifie les champs obligatoires : on revalide les champs concernés
    if (form.elements.role) form.elements.role.addEventListener('change', function () {
      list.forEach(function (el) { if (el.hasAttribute('data-req-role') || isHidden(el)) show(el, check(el, form)); });
    });
    // Le champ "confirmer" suit le champ "mot de passe"
    list.forEach(function (el) {
      var m = el.getAttribute('data-match');
      if (m && form.elements[m]) form.elements[m].addEventListener('input', function () { if (el.value !== '') show(el, check(el, form)); });
    });

    form.addEventListener('submit', function (ev) {
      var firstBad = null;
      list.forEach(function (el) { if (!show(el, check(el, form)) && !firstBad) firstBad = el; });
      if (firstBad) { ev.preventDefault(); firstBad.focus(); return; }
      var q = form.getAttribute('data-confirm');
      if (q && !window.confirm(q)) ev.preventDefault();
    });
  }

  /** Inscription : affiche les champs "médecin" ou "utilisateur" selon le profil choisi */
  function initRoleToggle() {
    var role = document.getElementById('role');
    if (!role || !document.getElementById('blocMedecin')) return;
    function apply() {
      var med = role.value === 'medecin';
      document.getElementById('blocMedecin').classList.toggle('hidden', !med);
      document.getElementById('blocUser').classList.toggle('hidden', med);
      document.getElementById('blocPseudo').classList.toggle('hidden', med);
    }
    role.addEventListener('change', apply);
    apply();
  }

  /** Date de naissance : empêche de choisir aujourd'hui ou une date future dans le sélecteur (max = hier, heure locale) */
  function initDates() {
    var y = new Date(); y.setDate(y.getDate() - 1);
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
    var yesterday = y.getFullYear() + '-' + pad(y.getMonth() + 1) + '-' + pad(y.getDate());
    Array.prototype.forEach.call(document.querySelectorAll('input[data-rule="date"]'), function (el) { el.max = yesterday; });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initRoleToggle();
    initDates();
    Array.prototype.forEach.call(document.querySelectorAll('form[data-validate], form[data-confirm]'), function (f) {
      if (f.hasAttribute('data-validate')) initForm(f);
      else f.addEventListener('submit', function (ev) { if (!window.confirm(f.getAttribute('data-confirm'))) ev.preventDefault(); });
    });
  });

  window.QSValidate = { check: check, RULES: RULES };   // exposé pour les tests
})();
