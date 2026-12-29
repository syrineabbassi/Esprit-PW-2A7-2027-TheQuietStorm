(function () {
    'use strict';

    var RULES = {
        name: {
            test: function (value) {
                return /^[\p{L} \-']{2,50}$/u.test(value);
            },
            msg: 'Entre 2 et 50 lettres (espaces, - et \' autorisés).'
        },
        pseudo: {
            test: function (value) {
                return /^[A-Za-z0-9_]{3,20}$/.test(value);
            },
            msg: '3 à 20 caractères : lettres, chiffres ou _.'
        },
        email: {
            test: function (value) {
                return value.length <= 100 && /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
            },
            msg: 'Adresse e-mail invalide (100 caractères max).'
        },
        phone: {
            test: function (value) {
                return /^[0-9+ ]{8,15}$/.test(value);
            },
            msg: '8 à 15 caractères : chiffres, + ou espace.'
        },
        password: {
            test: function (value) {
                return value.length >= 8 && value.length <= 72 && /[A-Z]/.test(value) && /[0-9]/.test(value);
            },
            msg: '8 à 72 caractères, avec au moins une majuscule et un chiffre.'
        },
        specialite: {
            test: function (value) {
                return /^[\p{L}0-9 \-'\/,\.()]{2,100}$/u.test(value);
            },
            msg: '2 à 100 caractères.'
        },
        ordre: {
            test: function (value) {
                return /^[A-Za-z0-9\/\- ]{3,50}$/.test(value);
            },
            msg: '3 à 50 caractères : lettres, chiffres, / ou -.'
        },
        motif: {
            test: function (value) {
                return value.length >= 5 && value.length <= 255;
            },
            msg: 'Le motif doit contenir de 5 à 255 caractères.'
        },
        date: {
            test: function (value) {
                var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
                if (!match) {
                    return false;
                }

                var date = new Date(+match[1], +match[2] - 1, +match[3]);
                if (date.getFullYear() !== +match[1] || date.getMonth() !== +match[2] - 1 || date.getDate() !== +match[3]) {
                    return false;
                }

                var now = new Date();
                var oldDate = new Date();
                oldDate.setFullYear(now.getFullYear() - 120);

                var today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                return date < today && date >= oldDate;
            },
            msg: 'Date invalide (doit être antérieure à aujourd\'hui, et pas il y a plus de 120 ans).'
        },
        filled: {
            test: function () {
                return true;
            },
            msg: ''
        },
        search: {
            test: function (value) {
                return value.length <= 50;
            },
            msg: '50 caractères maximum.'
        }
    };

    var REQUIRED_MSG = 'Ce champ est obligatoire.';

    function isHidden(element) {
        return !!element.closest('.hidden');
    }

    function isRequired(element, form) {
        if (element.required) {
            return true;
        }

        var role = element.getAttribute('data-req-role');
        if (role) {
            var roleSelect = form.elements.role;
            return !!roleSelect && roleSelect.value === role;
        }

        var otherName = element.getAttribute('data-req-if');
        if (otherName) {
            var otherField = form.elements[otherName];
            return !!otherField && otherField.value !== '';
        }

        return false;
    }

    function check(element, form) {
        if (element.disabled || isHidden(element)) {
            return '';
        }

        if (element.type === 'file') {
            var file = element.files && element.files[0];
            if (!file) {
                return isRequired(element, form) ? 'Choisissez une image.' : '';
            }
            if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
                return 'Format accepté : JPG, PNG ou WEBP.';
            }
            if (file.size > 2 * 1024 * 1024) {
                return 'Image trop lourde (2 Mo maximum).';
            }
            return '';
        }

        var value = element.type === 'password' || element.tagName === 'SELECT' ? element.value : element.value.trim();
        if (value === '') {
            return isRequired(element, form) ? REQUIRED_MSG : '';
        }

        var rule = RULES[element.getAttribute('data-rule')];
        if (rule && !rule.test(value)) {
            return rule.msg;
        }

        var matchName = element.getAttribute('data-match');
        if (matchName && form.elements[matchName] && form.elements[matchName].value !== element.value) {
            return 'Les mots de passe ne correspondent pas.';
        }

        return '';
    }

    function errorBox(element) {
        var id = (element.id || element.name || 'f') + '-err';
        var box = document.getElementById(id);

        if (!box) {
            box = document.createElement('small');
            box.id = id;
            box.className = 'field-error';
            box.setAttribute('role', 'alert');
            element.insertAdjacentElement('afterend', box);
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

    function getFields(form) {
        return Array.prototype.filter.call(form.elements, function (element) {
            return element.name && element.name !== 'csrf' && element.type !== 'hidden' && element.type !== 'submit' &&
                element.tagName !== 'BUTTON' && (element.hasAttribute('data-rule') || element.hasAttribute('data-match') ||
                element.hasAttribute('data-req-role') || element.hasAttribute('data-req-if') || element.required);
        });
    }

    function initForm(form) {
        form.noValidate = true;
        var fields = getFields(form);

        fields.forEach(function (element) {
            var eventName = element.tagName === 'SELECT' || element.type === 'file' ? 'change' : 'blur';
            element.addEventListener(eventName, function () {
                showError(element, check(element, form));
            });
            element.addEventListener('input', function () {
                if (element.classList.contains('invalid')) {
                    showError(element, check(element, form));
                }
            });
        });

        if (form.elements.role) {
            form.elements.role.addEventListener('change', function () {
                fields.forEach(function (element) {
                    if (element.hasAttribute('data-req-role') || isHidden(element)) {
                        showError(element, check(element, form));
                    }
                });
            });
        }

        fields.forEach(function (element) {
            var matchName = element.getAttribute('data-match');
            if (matchName && form.elements[matchName]) {
                form.elements[matchName].addEventListener('input', function () {
                    if (element.value !== '') {
                        showError(element, check(element, form));
                    }
                });
            }
        });

        form.addEventListener('submit', function (event) {
            var firstInvalid = null;

            fields.forEach(function (element) {
                if (!showError(element, check(element, form)) && !firstInvalid) {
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

    function initRoleToggle() {
        var role = document.getElementById('role');
        if (!role || !document.getElementById('blocMedecin')) {
            return;
        }

        function applyRole() {
            var isDoctor = role.value === 'medecin';
            document.getElementById('blocMedecin').classList.toggle('hidden', !isDoctor);
            document.getElementById('blocUser').classList.toggle('hidden', isDoctor);
            document.getElementById('blocPseudo').classList.toggle('hidden', isDoctor);
        }

        role.addEventListener('change', applyRole);
        applyRole();
    }

    function initDates() {
        var yesterdayDate = new Date();
        yesterdayDate.setDate(yesterdayDate.getDate() - 1);

        function pad(number) {
            return (number < 10 ? '0' : '') + number;
        }

        var yesterday = yesterdayDate.getFullYear() + '-' + pad(yesterdayDate.getMonth() + 1) + '-' + pad(yesterdayDate.getDate());
        Array.prototype.forEach.call(document.querySelectorAll('input[data-rule="date"]'), function (element) {
            element.max = yesterday;
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initRoleToggle();
        initDates();

        Array.prototype.forEach.call(document.querySelectorAll('form[data-validate], form[data-confirm]'), function (form) {
            if (form.hasAttribute('data-validate')) {
                initForm(form);
            } else {
                form.addEventListener('submit', function (event) {
                    if (!window.confirm(form.getAttribute('data-confirm'))) {
                        event.preventDefault();
                    }
                });
            }
        });
    });

    window.QSValidate = {
        check: check,
        RULES: RULES
    };
})();
