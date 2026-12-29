document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('smart-rdv-form');
    var input = document.getElementById('smart-rdv-input');
    var messages = document.getElementById('smart-rdv-messages');
    if (!form || !input || !messages) return;
    // La CSP du projet interdit les scripts inline : la configuration passe par les attributs data-* du formulaire.
    var config = {
        endpoint: form.dataset.endpoint,
        csrf: form.dataset.csrf
    };
    if (!config.endpoint || !config.csrf) {
        addStartupError();
        return;
    }
    function addStartupError() {
        var node = document.createElement('div');
        node.className = 'smart-rdv-message bot';
        node.textContent = 'Configuration de l’assistant manquante. Rechargez la page ou contactez l’administrateur.';
        messages.appendChild(node);
    }

    function addMessage(text, who) {
        var node = document.createElement('div');
        node.className = 'smart-rdv-message ' + who;
        node.textContent = text;
        messages.appendChild(node);
        messages.scrollTop = messages.scrollHeight;
        return node;
    }

    function addProposal(proposal) {
        var card = document.createElement('div');
        card.className = 'smart-rdv-proposal';
        var details = document.createElement('p');
        details.textContent = proposal.doctor + ' — ' + proposal.specialite + '\n' + proposal.date + ' à ' + proposal.time + '\nMotif : ' + proposal.motif;
        var confirm = document.createElement('button');
        confirm.type = 'button';
        confirm.className = 'smart-rdv-confirm';
        confirm.textContent = 'Confirmer ce rendez-vous';
        confirm.addEventListener('click', async function () {
            confirm.disabled = true;
            confirm.textContent = 'Confirmation...';
            try {
                var response = await fetch(config.endpoint, {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({action: 'confirm', token: proposal.token, csrf: config.csrf})
                });
                var data = await response.json();
                addMessage(data.message || 'Une erreur est survenue.', 'bot');
                if (data.booked) {
                    card.remove();
                    addMessage('Actualisez la page pour voir votre demande dans la liste de vos rendez-vous.', 'bot');
                } else {
                    confirm.disabled = false;
                    confirm.textContent = 'Confirmer ce rendez-vous';
                }
            } catch (error) {
                addMessage('Impossible de contacter le serveur. Réessayez.', 'bot');
                confirm.disabled = false;
                confirm.textContent = 'Confirmer ce rendez-vous';
            }
        });
        card.appendChild(details);
        card.appendChild(confirm);
        messages.appendChild(card);
        messages.scrollTop = messages.scrollHeight;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        var message = input.value.trim();
        if (!message) return;
        addMessage(message, 'user');
        input.value = '';
        input.disabled = true;
        form.querySelector('button').disabled = true;
        var waiting = addMessage('Je vérifie votre demande...', 'bot');
        try {
            var response = await fetch(config.endpoint, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({action: 'message', message: message, csrf: config.csrf})
            });
            var data = await response.json();
            waiting.textContent = data.message || 'Je n’ai pas pu traiter cette demande.';
            if (data.proposal) addProposal(data.proposal);
        } catch (error) {
            waiting.textContent = 'Impossible de contacter le serveur. Vérifiez votre connexion puis réessayez.';
        } finally {
            input.disabled = false;
            form.querySelector('button').disabled = false;
            input.focus();
        }
    });
});
