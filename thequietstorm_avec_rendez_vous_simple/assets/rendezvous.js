// Contrôles JavaScript propres au formulaire de rendez-vous. La validation PHP reste obligatoire.
document.addEventListener('DOMContentLoaded', function () {
  var dateInput = document.getElementById('rdv-date');
  if (!dateInput) return;
  function pad(n) { return String(n).padStart(2, '0'); }
  function localDateTime(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()); }
  function errorNode() {
    var el = document.getElementById('rdv-date-error');
    if (!el) { el = document.createElement('small'); el.id = 'rdv-date-error'; el.className = 'field-error'; el.setAttribute('role', 'alert'); dateInput.insertAdjacentElement('afterend', el); }
    return el;
  }
  function checkDate() {
    var msg = '';
    if (!dateInput.value) msg = 'Ce champ est obligatoire.';
    else if (dateInput.value < localDateTime(new Date())) msg = 'Choisissez une date et une heure actuelles ou futures.';
    errorNode().textContent = msg; errorNode().hidden = !msg;
    dateInput.classList.toggle('invalid', !!msg);
    return !msg;
  }
  // La borne minimale est calculée en JavaScript selon la date/heure locale actuelle.
  dateInput.min = localDateTime(new Date());
  dateInput.addEventListener('input', checkDate);
  dateInput.addEventListener('change', checkDate);
  var form = dateInput.form;
  if (form) form.addEventListener('submit', function (event) {
    dateInput.min = localDateTime(new Date());
    if (!checkDate()) { event.preventDefault(); dateInput.focus(); }
  });
});

// Liste dynamique des médecins actifs selon la spécialité choisie.
document.addEventListener('DOMContentLoaded', function () {
  var specialty = document.getElementById('rdv-specialite');
  var doctor = document.getElementById('rdv-medecin');
  var dataNode = document.getElementById('rdv-medecins-data');
  var info = document.getElementById('rdv-medecin-info');
  if (!specialty || !doctor || !dataNode) return;

  var doctors = [];
  try { doctors = JSON.parse(dataNode.textContent || '[]'); } catch (e) { doctors = []; }

  function refreshDoctors() {
    var selectedSpecialty = (specialty.value || '').trim().toLocaleLowerCase();
    doctor.innerHTML = '';
    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = selectedSpecialty ? 'Choisir un médecin...' : "Choisissez d'abord une spécialité...";
    doctor.appendChild(placeholder);

    var matching = doctors.filter(function (d) {
      return String(d.specialite || '').trim().toLocaleLowerCase() === selectedSpecialty;
    });
    matching.forEach(function (d) {
      var option = document.createElement('option');
      option.value = d.id_user;
      option.textContent = 'Dr ' + d.prenom + ' ' + d.nom;
      doctor.appendChild(option);
    });
    doctor.disabled = matching.length === 0;
    if (info) {
      info.textContent = !selectedSpecialty
        ? 'Choisissez une spécialité pour afficher les médecins disponibles.'
        : (matching.length ? matching.length + ' médecin(s) disponible(s).' : 'Aucun médecin actif validé pour cette spécialité pour le moment.');
    }
  }

  specialty.addEventListener('change', refreshDoctors);
  refreshDoctors();
});
