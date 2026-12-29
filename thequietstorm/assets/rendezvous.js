// Calendriers du module Rendez-vous et contrôles JavaScript.
// La validation PHP du contrôleur reste obligatoire.
document.addEventListener('DOMContentLoaded', function () {
    function readJson(id) {
        var node = document.getElementById(id);
        if (!node) return {};
        try { return JSON.parse(node.textContent || '{}'); }
        catch (error) { return {}; }
    }

    function pad(number) {
        return String(number).padStart(2, '0');
    }

    function dateText(date) {
        return date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
    }

    function todayText() {
        return dateText(new Date());
    }

    function addCalendarDays(container, title, month, onDayClick, dayStatus) {
        var year = month.getFullYear();
        var monthNumber = month.getMonth();
        var first = new Date(year, monthNumber, 1);
        var lastDay = new Date(year, monthNumber + 1, 0).getDate();
        var offset = (first.getDay() + 6) % 7;

        title.textContent = first.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
        container.innerHTML = '';

        for (var blank = 0; blank < offset; blank++) {
            var empty = document.createElement('span');
            empty.className = 'calendar-empty';
            container.appendChild(empty);
        }

        for (var day = 1; day <= lastDay; day++) {
            var current = new Date(year, monthNumber, day);
            var value = dateText(current);
            var status = dayStatus(value);
            var button = document.createElement('button');
            button.type = 'button';
            button.textContent = day;
            button.className = 'calendar-day ' + status.className;
            button.disabled = !!status.disabled;
            button.title = status.title || '';
            if (status.disabled) button.setAttribute('aria-disabled', 'true');
            else button.addEventListener('click', (function (selectedDate) {
                return function () { onDayClick(selectedDate); };
            })(value));
            container.appendChild(button);
        }
    }

    // ---------------------------------------------------------
    // Calendrier du patient : choix de spécialité, médecin, date.
    // ---------------------------------------------------------
    var specialty = document.getElementById('rdv-specialite');
    var doctor = document.getElementById('rdv-medecin');
    var doctorsNode = document.getElementById('rdv-medecins-data');
    var doctorInfo = document.getElementById('rdv-medecin-info');
    var patientCalendar = document.getElementById('patient-calendar');

    if (specialty && doctor && doctorsNode && patientCalendar) {
        var doctors = readJson('rdv-medecins-data');
        var bookedDates = readJson('rdv-booked-dates-data');
        var dateInput = document.getElementById('rdv-date');
        var calendarTitle = document.getElementById('patient-calendar-title');
        var calendarDays = document.getElementById('patient-calendar-days');
        var calendarMessage = document.getElementById('patient-calendar-message');
        var month = new Date();
        month.setDate(1);

        function refreshDoctors() {
            var selectedSpecialty = (specialty.value || '').trim().toLowerCase();
            doctor.innerHTML = '';

            var placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = selectedSpecialty ? 'Choisir un médecin...' : 'Choisissez d’abord une spécialité...';
            doctor.appendChild(placeholder);

            var matching = doctors.filter(function (item) {
                return String(item.specialite || '').trim().toLowerCase() === selectedSpecialty;
            });

            matching.forEach(function (item) {
                var option = document.createElement('option');
                option.value = item.id_user;
                option.textContent = 'Dr ' + item.prenom + ' ' + item.nom;
                doctor.appendChild(option);
            });

            doctor.disabled = matching.length === 0;
            if (doctorInfo) {
                doctorInfo.textContent = !selectedSpecialty
                    ? 'Choisissez une spécialité pour afficher les médecins disponibles.'
                    : (matching.length ? matching.length + ' médecin(s) disponible(s).' : 'Aucun médecin actif validé pour cette spécialité.');
            }
            renderPatientCalendar();
        }

        function selectedDoctorDates() {
            return bookedDates[String(doctor.value)] || [];
        }

        function renderPatientCalendar() {
            if (!doctor.value) {
                calendarTitle.textContent = 'Choisir un médecin';
                calendarDays.innerHTML = '';
                calendarMessage.textContent = 'Choisissez d’abord une spécialité et un médecin.';
                return;
            }

            var reserved = selectedDoctorDates();
            var today = todayText();

            addCalendarDays(calendarDays, calendarTitle, month, choosePatientDate, function (value) {
                if (value < today) return { className: 'calendar-past', disabled: true, title: 'Date passée' };
                if (reserved.indexOf(value) !== -1) return { className: 'calendar-booked', disabled: true, title: 'Date déjà réservée' };
                return { className: 'calendar-available', disabled: false, title: 'Date disponible' };
            });

            calendarMessage.textContent = 'Les jours verts sont disponibles. Les jours rouges sont déjà réservés pour ce médecin.';
        }

        function choosePatientDate(value) {
            if (!dateInput) return;
            var time = '09:00';
            if (dateInput.value && dateInput.value.indexOf('T') !== -1) {
                time = dateInput.value.split('T')[1];
            }

            if (value === todayText()) {
                var now = new Date();
                now.setMinutes(now.getMinutes() + 30);
                now.setMinutes(Math.ceil(now.getMinutes() / 30) * 30);
                time = pad(now.getHours()) + ':' + pad(now.getMinutes());
            }

            dateInput.value = value + 'T' + time;
            dateInput.dispatchEvent(new Event('change', { bubbles: true }));
            calendarMessage.textContent = 'Date choisie : ' + value;
        }

        document.getElementById('patient-prev-month').addEventListener('click', function () {
            month.setMonth(month.getMonth() - 1);
            renderPatientCalendar();
        });
        document.getElementById('patient-next-month').addEventListener('click', function () {
            month.setMonth(month.getMonth() + 1);
            renderPatientCalendar();
        });

        specialty.addEventListener('change', function () {
            doctor.value = '';
            if (dateInput) dateInput.value = '';
            refreshDoctors();
        });
        doctor.addEventListener('change', function () {
            if (dateInput) dateInput.value = '';
            renderPatientCalendar();
        });

        if (dateInput) {
            function checkPatientDate() {
                var message = '';
                if (!dateInput.value) message = 'Choisissez une date dans le calendrier.';
                else if (dateInput.value < (function () {
                    var now = new Date();
                    return dateText(now) + 'T' + pad(now.getHours()) + ':' + pad(now.getMinutes());
                })()) message = 'Choisissez une date et une heure futures.';
                else if (!doctor.value) message = 'Choisissez d’abord un médecin.';
                else if (selectedDoctorDates().indexOf(dateInput.value.split('T')[0]) !== -1) message = 'Cette date est déjà réservée pour ce médecin.';

                var error = document.getElementById('rdv-date-error');
                if (!error) {
                    error = document.createElement('small');
                    error.id = 'rdv-date-error';
                    error.className = 'field-error';
                    dateInput.insertAdjacentElement('afterend', error);
                }
                error.textContent = message;
                error.hidden = !message;
                dateInput.classList.toggle('invalid', !!message);
                return !message;
            }

            dateInput.addEventListener('change', checkPatientDate);
            dateInput.addEventListener('input', checkPatientDate);
            if (dateInput.form) {
                dateInput.form.addEventListener('submit', function (event) {
                    if (!checkPatientDate()) {
                        event.preventDefault();
                        dateInput.focus();
                    }
                });
            }
        }

        refreshDoctors();
    }

    // ---------------------------------------------------------
    // Calendrier du médecin : uniquement ses propres rendez-vous.
    // ---------------------------------------------------------
    var doctorCalendar = document.getElementById('doctor-calendar');
    if (doctorCalendar) {
        var events = readJson('doctor-calendar-events');
        var doctorMonth = new Date();
        doctorMonth.setDate(1);
        var doctorTitle = document.getElementById('doctor-calendar-title');
        var doctorDays = document.getElementById('doctor-calendar-days');
        var doctorDetails = document.getElementById('doctor-calendar-details');

        function eventsForDate(value) {
            return events.filter(function (event) { return event.date === value; });
        }

        function showDoctorDate(value) {
            var list = eventsForDate(value);
            doctorDetails.innerHTML = '';

            var heading = document.createElement('strong');
            heading.textContent = 'Rendez-vous du ' + value;
            doctorDetails.appendChild(heading);

            if (!list.length) {
                var empty = document.createElement('p');
                empty.textContent = 'Aucun rendez-vous ce jour.';
                doctorDetails.appendChild(empty);
                return;
            }

            list.forEach(function (event) {
                var line = document.createElement('p');
                line.textContent = event.heure + ' — ' + event.patient + ' (' + event.statut.replace('_', ' ') + ')';
                doctorDetails.appendChild(line);
            });
        }

        function renderDoctorCalendar() {
            addCalendarDays(doctorDays, doctorTitle, doctorMonth, showDoctorDate, function (value) {
                var booked = eventsForDate(value).length > 0;
                return {
                    className: booked ? 'calendar-doctor-booked' : 'calendar-free',
                    disabled: false,
                    title: booked ? 'Vous avez un rendez-vous ce jour' : 'Aucun rendez-vous ce jour'
                };
            });
        }

        document.getElementById('doctor-prev-month').addEventListener('click', function () {
            doctorMonth.setMonth(doctorMonth.getMonth() - 1);
            renderDoctorCalendar();
        });
        document.getElementById('doctor-next-month').addEventListener('click', function () {
            doctorMonth.setMonth(doctorMonth.getMonth() + 1);
            renderDoctorCalendar();
        });

        renderDoctorCalendar();
    }
});
