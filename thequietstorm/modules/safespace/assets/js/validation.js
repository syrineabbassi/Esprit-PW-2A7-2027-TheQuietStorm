/**
 * assets/js/validation.js : contrôle de saisie en JavaScript (Sirine).
 * Les formulaires ont l'attribut novalidate : c'est ce script qui contrôle,
 * et le serveur (contrôleur PHP) refait TOUJOURS les mêmes vérifications.
 */
(function () {
    'use strict';

    function showError(id, msg) {
        var input = document.getElementById(id);
        var small = document.getElementById(id + 'Error');
        if (small) small.textContent = msg || '';
        if (input) input.classList.toggle('invalid', !!msg);
        return !msg;
    }

    function val(id) {
        var el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    // ---------------------------------------------------------------- Connexion
    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        var checkLogin = function () {
            var ok = true;
            var email = val('email');
            if (email === '') ok = showError('email', 'L’e-mail est obligatoire.') && ok;
            else if (!EMAIL_RE.test(email)) ok = showError('email', 'Format d’e-mail invalide (ex : nom@mail.com).') && ok;
            else showError('email', '');

            var pass = document.getElementById('mot_de_passe').value;
            if (pass === '') ok = showError('mot_de_passe', 'Le mot de passe est obligatoire.') && ok;
            else if (Array.from(pass).length < 8) ok = showError('mot_de_passe', 'Le mot de passe doit contenir au moins 8 caractères.') && ok;
            else showError('mot_de_passe', '');
            return ok;
        };
        loginForm.addEventListener('submit', function (ev) {
            if (!checkLogin()) ev.preventDefault();
        });

        var toggle = document.getElementById('togglePass');
        toggle.addEventListener('click', function () {
            var p = document.getElementById('mot_de_passe');
            var hidden = p.type === 'password';
            p.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Masquer' : 'Afficher';
        });
    }

    // ---------------------------------------------------------------- Catégorie
    var catForm = document.getElementById('categorieForm');
    if (catForm) {
        catForm.addEventListener('submit', function (ev) {
            var ok = true;
            var nom = val('nom_categorie');
            if (nom === '') ok = showError('nom_categorie', 'Le nom est obligatoire.') && ok;
            else if (nom.length < 3 || nom.length > 50) ok = showError('nom_categorie', 'Entre 3 et 50 caractères.') && ok;
            else if (!/^[A-Za-zÀ-ÿ\s'-]+$/.test(nom)) ok = showError('nom_categorie', 'Lettres, espaces, apostrophes ou tirets uniquement.') && ok;
            else showError('nom_categorie', '');

            if (val('description').length > 255) ok = showError('description', '255 caractères maximum.') && ok;
            else showError('description', '');

            if (!ok) ev.preventDefault();
        });
    }

    // ---------------------------------------------------------------- Exercice
    var exoForm = document.getElementById('exerciceForm');
    if (exoForm) {
        exoForm.addEventListener('submit', function (ev) {
            var ok = true;

            var nom = val('nom_exercice');
            if (nom === '') ok = showError('nom_exercice', 'Le nom est obligatoire.') && ok;
            else if (nom.length < 3 || nom.length > 100) ok = showError('nom_exercice', 'Entre 3 et 100 caractères.') && ok;
            else showError('nom_exercice', '');

            var desc = val('description');
            if (desc === '') ok = showError('description', 'La description est obligatoire.') && ok;
            else if (desc.length < 10 || desc.length > 255) ok = showError('description', 'Entre 10 et 255 caractères.') && ok;
            else showError('description', '');

            if (val('id_categorie') === '') ok = showError('id_categorie', 'Choisissez une catégorie.') && ok;
            else showError('id_categorie', '');

            var duree = val('duree');
            if (!/^\d+$/.test(duree) || +duree < 1 || +duree > 5) ok = showError('duree', 'Nombre entier entre 1 et 5.') && ok;
            else showError('duree', '');

            if (val('niveau') === '') ok = showError('niveau', 'Choisissez un niveau.') && ok;
            else showError('niveau', '');

            var etapes = val('instructions').split(/\n/).filter(function (l) { return l.trim() !== ''; });
            if (etapes.length < 2) ok = showError('instructions', 'Au moins 2 étapes, une par ligne.') && ok;
            else showError('instructions', '');

            var file = document.getElementById('image').files[0];
            if (file) {
                if (!/\.(jpe?g|png|webp)$/i.test(file.name)) ok = showError('image', 'Formats acceptés : JPG, PNG ou WEBP.') && ok;
                else if (file.size > 2 * 1024 * 1024) ok = showError('image', 'L’image ne doit pas dépasser 2 Mo.') && ok;
                else showError('image', '');
            } else {
                showError('image', '');
            }

            if (!ok) ev.preventDefault();
        });
    }

    // ---------------------------------------------------------------- Confirmation de suppression
    document.querySelectorAll('form.confirm-delete').forEach(function (f) {
        f.addEventListener('submit', function (ev) {
            if (!window.confirm(f.dataset.message || 'Confirmer la suppression ?')) ev.preventDefault();
        });
    });
})();
