'use strict';
document.querySelectorAll('[data-meteo-form],[data-catalogue-form],[data-sentiment-form]').forEach(form => {
  form.noValidate = true;
  const error = form.querySelector('[data-form-error]');
  const note = form.querySelector('[name="note"]');
  const counter = form.querySelector('[data-counter]');
  if (note && counter) {
    const update = () => { counter.textContent = `${[...note.value].length} / 2 000 caractères`; };
    note.addEventListener('input', update); update();
  }
  form.addEventListener('submit', event => {
    const values = new FormData(form);
    let message = '';
    if (form.hasAttribute('data-meteo-form')) {
      const noteText=String(values.get('note') || '').trim();
      if(noteText && [...noteText].length < 10) message='Ajoutez au moins 10 caractères à votre note ou laissez-la vide.';
      if ([...String(values.get('note') || '')].length > 2000) message = 'La note ne doit pas dépasser 2 000 caractères.';
    }
    if (form.hasAttribute('data-catalogue-form') && (String(values.get('titre')).trim().length < 3 || String(values.get('situation')).trim().length < 10)) message = 'Titre : au moins 3 caractères. Situation : au moins 10 caractères.';
    if (form.hasAttribute('data-sentiment-form') && (String(values.get('nom')).trim().length < 2 || String(values.get('description')).trim().length < 5)) message = 'Nom : au moins 2 caractères. Description : au moins 5 caractères.';
    if (form.hasAttribute('data-sentiment-form')) {
      const name=String(values.get('nom')||'').trim(),desc=String(values.get('description')||'').trim();
      if ([...name].length>60 || !/\p{L}/u.test(name) || [...desc].length>500) message='Le nom doit contenir une lettre (60 caractères maximum). Description : 500 caractères maximum.';
    }
    if (form.hasAttribute('data-catalogue-form')) {
      if ([...String(values.get('titre')||'')].length>100 || [...String(values.get('situation')||'')].length>500 || !Number(values.get('id_sentiment')) || !['ensoleille','nuageux','pluvieux','orageux','brumeux'].includes(values.get('code_meteo'))) message='Vérifiez le titre (100 caractères), la situation (500 caractères), la météo et le sentiment associé.';
      const file=form.querySelector('[name="image"]')?.files[0];
      if(file && (!['image/jpeg','image/png','image/webp'].includes(file.type)||file.size>2097152)) message='Photo JPG, PNG ou WEBP de 2 Mo maximum.';
    }
    if(error) error.textContent='';
    if (message) { event.preventDefault(); error.textContent = message; }
  });
  const upload = form.querySelector('[name="image"]');
  let previewUrl;
  upload?.addEventListener('change', () => {
    const file = upload.files[0]; if (!file) return;
    if (!['image/jpeg','image/png','image/webp'].includes(file.type) || file.size > 2*1024*1024) {
      upload.setCustomValidity('Photo JPG, PNG ou WEBP de 2 Mo maximum.'); upload.reportValidity(); return;
    }
    upload.setCustomValidity(''); if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl=URL.createObjectURL(file); const preview=form.querySelector('[data-image-preview]');if(preview)preview.src=previewUrl;
  });
});
