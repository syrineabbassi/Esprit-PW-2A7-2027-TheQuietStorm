/**
 * assets/js/safespace.js : minuteur + bulle de respiration (Sirine).
 * Cycle de respiration : inspirer 4 s, retenir 4 s, expirer 4 s.
 */
(function () {
    'use strict';

    var timerEl  = document.getElementById('timer');
    var startBtn = document.getElementById('startBtn');
    var resetBtn = document.getElementById('resetBtn');
    var breath   = document.getElementById('breath');
    var text     = document.getElementById('breathText');
    var doneMsg  = document.getElementById('doneMsg');
    if (!timerEl) return;

    var total     = parseInt(timerEl.dataset.minutes, 10) * 60;
    var remaining = total;
    var tick      = null;
    var phases    = [
        { label: 'Inspirez', cls: 'inhale' },
        { label: 'Retenez',  cls: 'hold'   },
        { label: 'Expirez',  cls: 'exhale' }
    ];

    function format(s) {
        var m = Math.floor(s / 60), r = s % 60;
        return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
    }

    function setPhase(elapsed) {
        var p = phases[Math.floor(elapsed / 4) % 3];
        text.textContent = p.label;
        breath.className = 'breath ' + p.cls;
    }

    function stop() {
        clearInterval(tick);
        tick = null;
    }

    function start() {
        if (tick) {                          // déjà en cours -> pause
            stop();
            startBtn.textContent = 'Reprendre';
            if (breath) {
                text.textContent = 'Pause';
                breath.className = 'breath';
            }
            return;
        }
        if (remaining <= 0) reset();
        startBtn.textContent = 'Pause';
        doneMsg.hidden = true;
        if (breath) setPhase(total - remaining);
        tick = setInterval(function () {
            remaining--;
            timerEl.textContent = format(remaining);
            if (remaining <= 0) {
                stop();
                if (breath) {
                    text.textContent = 'Terminé';
                    breath.className = 'breath';
                }
                startBtn.textContent = 'Commencer';
                doneMsg.hidden = false;
                return;
            }
            if (breath) setPhase(total - remaining);
        }, 1000);
    }

    function reset() {
        stop();
        remaining = total;
        timerEl.textContent = format(remaining);
        if (breath) {
            text.textContent = 'Prêt(e) ?';
            breath.className = 'breath';
        }
        startBtn.textContent = 'Commencer';
        doneMsg.hidden = true;
    }

    startBtn.addEventListener('click', start);
    resetBtn.addEventListener('click', reset);
    timerEl.textContent = format(remaining);
})();
