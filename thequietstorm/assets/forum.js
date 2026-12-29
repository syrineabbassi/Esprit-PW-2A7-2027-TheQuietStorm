(function () {
    'use strict';

    function errorBox(element) {
        var id = (element.id || element.name || 'f') + '-err';
        var box = document.getElementById(id);

        if (!box) {
            box = document.createElement('small');
            box.id = id;
            box.className = 'field-error';
            box.setAttribute('role', 'alert');
            element.insertAdjacentElement('afterend', box);

            var next = element.nextElementSibling;
            if (next && next !== box && next.classList.contains('counter')) {
                next.insertAdjacentElement('afterend', box);
            }
        }

        return box;
    }

    function showError(element, message) {
        var box = errorBox(element);
        box.textContent = message;
        box.hidden = message === '';

        if (message) {
            element.classList.add('invalid');
            element.setAttribute('aria-invalid', 'true');
            element.setAttribute('aria-describedby', box.id);
        } else {
            element.classList.remove('invalid');
            element.removeAttribute('aria-invalid');
        }

        return message === '';
    }

    function getValue(element) {
        var value = element.value.replace(/\r\n?/g, '\n').trim();
        if (element.hasAttribute('data-single-line')) {
            value = value.replace(/\s+/g, ' ');
        }
        return value;
    }

    function checkField(element) {
        var value = getValue(element);

        if (value === '') {
            if (element.required) {
                return element.tagName === 'SELECT' ? 'Faites un choix.' : 'Ce champ est obligatoire.';
            }
            return '';
        }

        if (element.tagName === 'SELECT') {
            return '';
        }

        var min = parseInt(element.getAttribute('data-min'), 10);
        var max = parseInt(element.getAttribute('data-max'), 10);
        var length = Array.from(value).length;
        var label = element.getAttribute('data-label') || 'Ce champ';

        if (min && length < min) {
            return label + ' : au moins ' + min + ' caractères.';
        }
        if (max && length > max) {
            return label + ' : ' + max + ' caractères maximum.';
        }

        return '';
    }

    function updateCounter(element) {
        var counter = document.querySelector('[data-counter-for="' + element.id + '"]');
        if (!counter) {
            return;
        }

        var max = parseInt(element.getAttribute('data-max'), 10);
        var length = Array.from(getValue(element)).length;
        counter.textContent = length + (max ? ' / ' + max : '') + ' caractères';
        counter.classList.toggle('over', !!max && length > max);
    }

    function initForm(form) {
        form.noValidate = true;

        var fields = Array.prototype.filter.call(form.elements, function (element) {
            return element.name && element.type !== 'hidden' && element.type !== 'submit' &&
                element.tagName !== 'BUTTON' && (element.required || element.hasAttribute('data-min') || element.hasAttribute('data-max'));
        });

        fields.forEach(function (element) {
            updateCounter(element);

            var eventName = element.tagName === 'SELECT' ? 'change' : 'blur';
            element.addEventListener(eventName, function () {
                showError(element, checkField(element));
            });

            element.addEventListener('input', function () {
                updateCounter(element);
                if (element.classList.contains('invalid')) {
                    showError(element, checkField(element));
                }
            });
        });

        form.addEventListener('submit', function (event) {
            var firstInvalid = null;

            fields.forEach(function (element) {
                if (!showError(element, checkField(element)) && !firstInvalid) {
                    firstInvalid = element;
                }
            });

            if (firstInvalid) {
                event.preventDefault();
                firstInvalid.focus();
                return;
            }

            var question = form.getAttribute('data-confirm');
            if (question && !window.confirm(question)) {
                event.preventDefault();
            }
        });
    }


    var dicteeActive = null;

    function initDictee() {
        var Reconnaissance = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!Reconnaissance) {
            return;
        }

        Array.prototype.forEach.call(document.querySelectorAll('[data-dictee]'), function (champ) {
            var bouton = document.createElement('button');
            bouton.type = 'button';
            bouton.className = 'btn btn-grey dictee-btn';
            bouton.textContent = 'Dicter avec le micro';
            bouton.setAttribute('aria-pressed', 'false');

            var etat = document.createElement('span');
            etat.className = 'muted dictee-etat';
            etat.setAttribute('role', 'status');

            var barre = document.createElement('div');
            barre.className = 'dictee-barre';
            barre.appendChild(bouton);
            barre.appendChild(etat);
            champ.insertAdjacentElement('beforebegin', barre);

            var reco = null;
            var enCours = false;
            var erreur = '';

            bouton.addEventListener('click', function () {
                if (enCours) {
                    reco.stop();
                    return;
                }

                if (dicteeActive) {
                    dicteeActive.stop();
                }

                erreur = '';
                reco = new Reconnaissance();
                reco.lang = 'fr-FR';
                reco.continuous = true;
                reco.interimResults = false;

                reco.onstart = function () {
                    enCours = true;
                    dicteeActive = reco;
                    bouton.textContent = 'Arrêter la dictée';
                    bouton.classList.add('actif');
                    bouton.setAttribute('aria-pressed', 'true');
                    etat.textContent = 'Je vous écoute… parlez.';
                };

                reco.onresult = function (event) {
                    for (var i = event.resultIndex; i < event.results.length; i++) {
                        if (event.results[i].isFinal) {
                            var texte = event.results[i][0].transcript.trim();
                            if (champ.value !== '' && !/\s$/.test(champ.value)) {
                                champ.value = champ.value + ' ';
                            }
                            champ.value = champ.value + texte;
                            champ.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    }
                };

                reco.onerror = function (event) {
                    if (event.error === 'not-allowed') {
                        erreur = 'Micro refusé : autorisez-le dans le navigateur.';
                    } else if (event.error === 'no-speech') {
                        erreur = 'Aucune voix détectée.';
                    } else {
                        erreur = 'La dictée a échoué (' + event.error + ').';
                    }
                };

                reco.onend = function () {
                    enCours = false;
                    dicteeActive = null;
                    bouton.textContent = 'Dicter avec le micro';
                    bouton.classList.remove('actif');
                    bouton.setAttribute('aria-pressed', 'false');
                    etat.textContent = erreur || 'Dictée terminée : relisez votre texte avant de publier.';
                };

                reco.start();
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDictee();
        Array.prototype.forEach.call(document.querySelectorAll('form[data-forum]'), function (form) {
            initForm(form);
        });
    });
})();
