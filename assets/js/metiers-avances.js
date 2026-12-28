'use strict';
document.querySelectorAll('[data-advanced-form]').forEach(form => {
  form.addEventListener('submit', event => {
    const d = new FormData(form), type = form.dataset.advancedForm;
    let message = '';
    if (type === 'regle') {
      const seuil = Number(d.get('seuil')), taille = [...String(d.get('message') || '').trim()].length;
      if (!Number.isInteger(seuil) || seuil < 2 || seuil > 7) message = 'Choisissez un seuil entier entre 2 et 7.';
      else if (taille < 10 || taille > 500) message = 'Le message doit contenir entre 10 et 500 caractères.';
    }
    if (type === 'proposition' && (!Number(d.get('id_scenario')) || d.get('accord') !== '1')) message = 'Choisissez une carte et confirmez votre accord de publication.';
    if (type === 'decision') {
      const taille = [...String(d.get('motif') || '').trim()].length;
      if (d.get('decision') === 'acceptee' && !Number(d.get('id_sentiment'))) message = 'Choisissez le sentiment commun de la carte publiée.';
      if (taille > 500 || (d.get('decision') === 'refusee' && taille < 10)) message = 'Le motif de refus doit contenir entre 10 et 500 caractères.';
    }
    form.querySelector('[data-form-error]').textContent = message;
    if (message) event.preventDefault();
  });
});
