'use strict';
// Validation JavaScript côté client : les formulaires portent l'attribut novalidate,
// donc c'est CE script (et non le navigateur) qui contrôle les saisies avant l'envoi.
// Le serveur revalide toujours (helpers/validation.php).

const length = value => [...String(value || '').trim()].length;

// Chaque règle retourne un message d'erreur, ou '' si le champ est correct.
const rules = {
  login: {
    email: v => (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'Saisissez un email valide.'),
    mot_de_passe: v => (v === '' ? 'Saisissez votre mot de passe.' : ''),
  },
  sponsor: {
    nom: v => (length(v) < 2 || length(v) > 80 ? 'Le nom doit contenir entre 2 et 80 caractères.' : ''),
    description: v => (length(v) < 10 || length(v) > 500 ? 'La description doit contenir entre 10 et 500 caractères.' : ''),
    site_web: v => (v.trim() === '' || /^https?:\/\/\S+\.\S+$/i.test(v.trim()) ? '' : 'Le site doit commencer par http:// ou https://.'),
  },
  evenement: {
    titre: v => (length(v) < 3 || length(v) > 100 ? 'Le titre doit contenir entre 3 et 100 caractères.' : ''),
    description: v => (length(v) < 10 || length(v) > 500 ? 'La description doit contenir entre 10 et 500 caractères.' : ''),
    lieu: v => (length(v) < 3 || length(v) > 120 ? 'Le lieu doit contenir entre 3 et 120 caractères.' : ''),
    places: v => (/^\d+$/.test(v.trim()) && +v >= 1 && +v <= 1000 ? '' : 'Les places : un entier entre 1 et 1 000.'),
    budget: v => (/^\d+$/.test(v.trim()) && +v <= 1000000 ? '' : 'Le budget : un entier entre 0 et 1 000 000 DT.'),
    id_sponsor: v => (v === '' ? 'Choisissez un sponsor.' : ''),
    date_evenement: (v, field) => {
      if (v === '') return 'Choisissez une date et une heure.';
      // Règle métier : un nouvel événement doit être dans le futur.
      if (field.dataset.isNew === '1' && new Date(v) < new Date()) return 'La date doit être dans le futur.';
      return '';
    },
  },
};

document.querySelectorAll('form[data-validate]').forEach(form => {
  const formRules = rules[form.dataset.validate] || {};

  const check = name => {
    const field = form.elements[name];
    const message = formRules[name](field.value, field);
    const output = form.querySelector(`[data-error-for="${name}"]`);
    if (output) output.textContent = message;
    field.classList.toggle('invalid', message !== '');
    return message === '';
  };

  // Retour immédiat quand l'utilisateur quitte un champ.
  Object.keys(formRules).forEach(name => form.elements[name]?.addEventListener('blur', () => check(name)));

  form.addEventListener('submit', event => {
    const results = Object.keys(formRules).map(check); // on contrôle tous les champs (pas de court-circuit)
    if (results.includes(false)) event.preventDefault();
  });
});

// Demande de confirmation avant une suppression.
document.querySelectorAll('form[data-confirm]').forEach(form => form.addEventListener('submit', event => {
  if (!window.confirm(form.dataset.confirm)) event.preventDefault();
}));
