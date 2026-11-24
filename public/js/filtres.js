// Filtres durée / niveau de la page des exercices
var dureeChoisie = 'all';
var niveauChoisi = 'all';

function filtrer() {
  var cartes = document.querySelectorAll('.exercice');
  for (var i = 0; i < cartes.length; i++) {
    var okDuree  = (dureeChoisie == 'all' || cartes[i].dataset.duree == dureeChoisie);
    var okNiveau = (niveauChoisi == 'all' || cartes[i].dataset.niveau == niveauChoisi);
    cartes[i].style.display = (okDuree && okNiveau) ? 'block' : 'none';
  }
}

var boutons = document.querySelectorAll('.pastille');
for (var i = 0; i < boutons.length; i++) {
  boutons[i].addEventListener('click', function () {
    if (this.dataset.duree) {
      dureeChoisie = this.dataset.duree;
    }
    if (this.dataset.niveau) {
      niveauChoisi = this.dataset.niveau;
    }
    filtrer();
  });
}
