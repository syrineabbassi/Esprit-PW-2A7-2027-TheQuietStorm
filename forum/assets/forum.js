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

    document.addEventListener('DOMContentLoaded', function () {
        Array.prototype.forEach.call(document.querySelectorAll('form[data-forum]'), function (form) {
            initForm(form);
        });
    });
})();
