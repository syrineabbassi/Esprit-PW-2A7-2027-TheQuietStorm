// Séance : chronomètre + texte du cercle (Inspirez / Retenez / Expirez / Retenez)
var totalSecondes = dureeMinutes * 60;
var secondes = 0;
var enPause = false;
var phases = ['Inspirez', 'Retenez', 'Expirez', 'Retenez'];

function formater(s) {
  var m = Math.floor(s / 60);
  var r = s % 60;
  return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
}

var minuteur = setInterval(function () {
  if (enPause) { return; }
  secondes++;
  document.getElementById('temps-ecoule').textContent = formater(secondes);
  document.getElementById('progression').style.width = (secondes / totalSecondes * 100) + '%';
  document.getElementById('cercle').textContent = phases[Math.floor(secondes / 4) % 4];

  if (secondes >= totalSecondes) {
    clearInterval(minuteur);
    window.location = document.getElementById('btn-fin').href;
  }
}, 1000);

document.getElementById('btn-pause').addEventListener('click', function () {
  enPause = !enPause;
  this.textContent = enPause ? 'Reprendre' : 'Pause';
});
