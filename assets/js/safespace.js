/**
 * assets/js/safespace.js : minuteur + bulle de respiration + guide vocal (Sirine).
 * Cycle de respiration : inspirer 4 s, retenir 4 s, expirer 4 s.
 * Les autres exercices : la durée est partagée entre les étapes, qui sont
 * surlignées ; « Écouter les étapes » les lit à voix haute.
 */
(function () {
    'use strict';

    var timerEl   = document.getElementById('timer');
    var startBtn  = document.getElementById('startBtn');
    var resetBtn  = document.getElementById('resetBtn');
    var breath    = document.getElementById('breath');
    var text      = document.getElementById('breathText');
    var doneMsg   = document.getElementById('doneMsg');
    var stepLabel = document.getElementById('stepLabel');
    var stepEls   = document.querySelectorAll('#steps li');
    var panel     = document.getElementById('voicePanel');
    var rateSel   = document.getElementById('voiceRate');
    var listenBtn = document.getElementById('listenBtn');
    var vStopBtn  = document.getElementById('voiceStopBtn');
    if (!timerEl) return;

    var minutes   = parseInt(timerEl.dataset.minutes, 10);
    var total     = minutes * 60;
    var remaining = total;
    var tick      = null;
    var lastStep  = -1;
    var phases    = [
        { label: 'Inspirez', cls: 'inhale' },
        { label: 'Retenez',  cls: 'hold'   },
        { label: 'Expirez',  cls: 'exhale' }
    ];
    var steps = Array.prototype.map.call(stepEls, function (li) { return li.textContent.trim(); });

    /* ---------- Guide vocal (Web Speech API) ---------- */
    var synth    = window.speechSynthesis;
    var canSpeak = !!(synth && window.SpeechSynthesisUtterance);
    var frVoice  = null;
    var current  = null;   // garde une référence (sinon Chrome peut perdre onend)
    var listenId = 0;      // invalide une lecture « Écouter les étapes » en cours
    var listening = null;  // { id, i } pendant « Écouter les étapes »
    var gapTimer = null;   // pause entre deux étapes
    var GAP_MS   = 1500;   // silence entre deux étapes, à vitesse normale
    var RATE_KEY = 'safespace.voiceRate';
    var SPEEDS   = { '0.6': 'Vitesse lente.', '1': 'Vitesse normale.', '1.6': 'Vitesse rapide.' };

    function store(key, value) { try { localStorage.setItem(key, value); } catch (e) {} }
    function load(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }

    /** Voix française (celles de l'ordinateur d'abord : elles respectent la vitesse). */
    function pickVoice() {
        var fr = synth.getVoices().filter(function (v) { return /^fr(-|_|$)/i.test(v.lang); });
        frVoice = fr.filter(function (v) { return v.localService; })[0] || fr[0] || null;
    }

    if (canSpeak) {
        panel.hidden = false;
        pickVoice();
        if ('onvoiceschanged' in synth) synth.addEventListener('voiceschanged', pickVoice);
        var saved = load(RATE_KEY);
        if (saved && rateSel.querySelector('option[value="' + saved + '"]')) rateSel.value = saved;
        rateSel.addEventListener('change', function () {
            store(RATE_KEY, rateSel.value);
            applyRateNow();
        });
    }

    function rate() { return parseFloat(rateSel.value) || 1; }

    /** Ajoute une phrase à la file de lecture. */
    function say(phrase, onEnd) {
        if (!canSpeak || !phrase) { if (onEnd) onEnd(); return; }
        var u = new SpeechSynthesisUtterance(phrase);
        u.lang = 'fr-FR';
        if (frVoice) u.voice = frVoice;
        u.rate = rate();
        if (onEnd) {
            u.onend = onEnd;
            u.onerror = function (e) {
                // Phrase coupée volontairement (Stop, changement de vitesse…) : on n'enchaîne pas.
                if (e.error !== 'interrupted' && e.error !== 'canceled') onEnd();
            };
        }
        current = u;
        synth.speak(u);
    }

    function silence() {
        listenId++;
        listening = null;
        clearTimeout(gapTimer);
        if (canSpeak) synth.cancel();
        setListenBtn('idle');
    }

    /** Nouvelle vitesse : on relit tout de suite l'étape en cours à la nouvelle vitesse,
     *  sinon on fait entendre « Vitesse lente / normale / rapide ». */
    function applyRateNow() {
        if (listening && !listening.paused) {
            clearTimeout(gapTimer);
            synth.cancel();
            gapTimer = setTimeout(speakStep, 150);
        } else if (!synth.speaking) {
            say(SPEEDS[rateSel.value]);
        }
    }

    function plural(n, word) { return n + ' ' + word + (n > 1 ? 's' : ''); }

    /* ---------- Étapes : surlignage ---------- */
    function showStep(i) {
        stepEls.forEach(function (li, k) {
            li.classList.toggle('current', k === i);
            li.classList.toggle('done', k < i);
        });
        if (stepLabel) {
            stepLabel.textContent = i >= 0 ? 'Étape ' + (i + 1) + ' / ' + steps.length + ' : ' + steps[i] : '';
        }
    }

    /** Étape correspondant au temps écoulé ; renvoie true si elle vient de changer. */
    function setStep(elapsed) {
        if (!stepEls.length) return false;
        var i = Math.min(stepEls.length - 1, Math.floor(elapsed * stepEls.length / total));
        if (i === lastStep) return false;
        lastStep = i;
        showStep(i);
        return true;
    }

    function clearSteps() {
        lastStep = -1;
        showStep(-1);
    }

    /* ---------- Minuteur + respiration ---------- */
    function format(s) {
        var m = Math.floor(s / 60), r = s % 60;
        return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
    }

    function setPhase(elapsed) {
        var p = phases[Math.floor(elapsed / 4) % 3];
        text.textContent = p.label;
        breath.className = 'breath ' + p.cls;
        if (elapsed % 4 === 0 && !isReading()) say(p.label);   // pas de consigne pendant la lecture des étapes
    }

    /** « Écouter les étapes » est en train de parler. */
    function isReading() { return !!(listening && !listening.paused); }

    /** Avance l'affichage (et la voix) à la seconde écoulée. */
    function update(elapsed) {
        // Pendant « Écouter les étapes », c'est la lecture qui surligne l'étape lue.
        if (!listening) setStep(elapsed);
        if (breath) setPhase(elapsed);
    }

    function stop() {
        clearInterval(tick);
        tick = null;
    }

    function pause() {
        stop();
        if (!listening) silence();           // la lecture des étapes continue si elle est en cours
        startBtn.textContent = 'Reprendre';
        if (breath) {
            text.textContent = 'Pause';
            breath.className = 'breath';
        }
    }

    function finish() {
        stop();
        silence();                           // fin du minuteur : on arrête aussi la lecture des étapes
        if (breath) {
            text.textContent = 'Terminé';
            breath.className = 'breath';
        }
        clearSteps();
        startBtn.textContent = 'Commencer';
        doneMsg.hidden = false;
        say('Bravo. Vous avez pris ' + plural(minutes, 'minute') + ' pour vous.');
    }

    function start() {
        if (tick) { pause(); return; }       // déjà en cours -> pause
        silence();                           // coupe une éventuelle lecture des étapes
        if (remaining <= 0) reset();
        if (remaining === total) {
            // Chaque exercice est présenté par son nom, puis sa propre description.
            var nom   = (timerEl.dataset.nom || '').trim();
            var intro = (timerEl.dataset.intro || '').trim() || 'Installez-vous confortablement et relâchez les épaules.';
            if (nom) say(nom + '.');
            if (!/[.!?…]$/.test(intro)) intro += '.';
            say(intro + ' On commence.');
        }
        startBtn.textContent = 'Pause';
        doneMsg.hidden = true;
        lastStep = -1;                       // relit l'étape en cours à la reprise
        update(total - remaining);
        tick = setInterval(function () {
            remaining--;
            timerEl.textContent = format(remaining);
            if (remaining <= 0) { finish(); return; }
            if (breath && remaining % 60 === 0 && !isReading()) say('Encore ' + plural(remaining / 60, 'minute') + '.');
            update(total - remaining);
        }, 1000);
    }

    function reset() {
        stop();
        silence();
        remaining = total;
        clearSteps();
        timerEl.textContent = format(remaining);
        if (breath) {
            text.textContent = 'Prêt(e) ?';
            breath.className = 'breath';
        }
        startBtn.textContent = 'Commencer';
        doneMsg.hidden = true;
    }

    /* ---------- « Écouter les étapes » ---------- */
    function restoreSteps() {
        lastStep = -1;
        if (tick || (remaining < total && remaining > 0)) setStep(total - remaining);
        else clearSteps();
    }

    /** Lit l'étape listening.i, puis marque une pause avant la suivante. */
    /** Bouton : ▶ Écouter les étapes / ⏸ Pause / ▶ Reprendre */
    function setListenBtn(state) {
        if (!listenBtn) return;
        listenBtn.textContent = state === 'playing' ? '⏸ Pause'
                              : state === 'paused'  ? '▶ Reprendre la lecture'
                              : '▶ Écouter les étapes';
        listenBtn.classList.toggle('is-playing', state === 'playing');
        listenBtn.setAttribute('aria-pressed', state === 'playing' ? 'true' : 'false');
    }

    function speakStep() {
        if (!listening || listening.id !== listenId || listening.paused) return;   // interrompu
        var l = listening;
        if (l.i >= steps.length) { listening = null; setListenBtn('idle'); restoreSteps(); return; }
        showStep(l.i);
        say('Étape ' + (l.i + 1) + '. ' + steps[l.i], function () {
            if (l !== listening || l.paused) return;
            l.i++;
            gapTimer = setTimeout(speakStep, GAP_MS / rate());
        });
    }

    function listen() {
        if (listening && !listening.paused) {          // en cours -> pause
            listening.paused = true;
            clearTimeout(gapTimer);
            synth.cancel();
            setListenBtn('paused');
            return;
        }
        if (listening && listening.paused) {           // en pause -> reprend l'étape en cours
            listening.paused = false;
            setListenBtn('playing');
            gapTimer = setTimeout(speakStep, 150);
            return;
        }
        silence();                           // le chrono continue de tourner pendant la lecture
        listening = { id: listenId, i: 0, paused: false };
        setListenBtn('playing');
        // Petit délai : Chrome ignore parfois une phrase lancée juste après cancel().
        gapTimer = setTimeout(speakStep, 150);
    }

    function stopVoice() {
        silence();
        if (!tick) restoreSteps();
    }

    startBtn.addEventListener('click', start);
    resetBtn.addEventListener('click', reset);
    if (canSpeak) {
        listenBtn.addEventListener('click', listen);
        vStopBtn.addEventListener('click', stopVoice);
    }
    timerEl.textContent = format(remaining);
})();
