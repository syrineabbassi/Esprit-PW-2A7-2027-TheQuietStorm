document.addEventListener("DOMContentLoaded", function () {

    const formulaires = document.querySelectorAll("form");

    formulaires.forEach(function (formulaire) {

        const date = formulaire.querySelector(
            '[name="date_activite"], [name="date_debut"]'
        );

        const objectif = formulaire.querySelector(
            'textarea[name="objectif_personnel"]'
        );

        const description = formulaire.querySelector(
            '[name="description"]'
        );

        function verifierDate() {

            if (!date) return;

            date.setCustomValidity("");

            if (date.value && date.max && date.value > date.max) {

                date.setCustomValidity(
                    "La date ne peut pas être dans le futur."
                );

            }
        }

        function verifierObjectif() {

            if (!objectif) return;

            objectif.setCustomValidity("");

            if (objectif.value.trim() === "") {

                objectif.setCustomValidity(
                    "Veuillez saisir un objectif personnel."
                );

            } else if (objectif.value.length > 1000) {

                objectif.setCustomValidity(
                    "L'objectif ne doit pas dépasser 1000 caractères."
                );

            }
        }

        function verifierDescription() {

            if (!description) return;

            description.setCustomValidity("");

            if (description.value.length > 2000) {

                description.setCustomValidity(
                    "La description ne doit pas dépasser 2000 caractères."
                );

            }
        }

        if (date) {

            date.addEventListener("input", verifierDate);
            date.addEventListener("change", verifierDate);

        }

        if (objectif) {

            objectif.addEventListener("input", verifierObjectif);

        }

        if (description) {

            description.addEventListener(
                "input",
                verifierDescription
            );

        }

        formulaire.addEventListener("submit", function (event) {

            verifierDate();
            verifierObjectif();
            verifierDescription();

            if (!formulaire.checkValidity()) {

                event.preventDefault();

                formulaire.reportValidity();

            }

        });

    });

});