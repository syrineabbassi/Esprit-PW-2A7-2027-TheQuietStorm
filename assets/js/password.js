document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 1. FORMULAIRE MOT DE PASSE OUBLIE
    // ==========================================

    const forgotForm = document.getElementById("forgotForm");

    if (forgotForm) {

        const email = document.getElementById("email");
        const emailError = document.getElementById("emailError");

        forgotForm.noValidate = true;

        forgotForm.addEventListener("submit", function (event) {

            emailError.textContent = "";

            if (email.value.trim() === "") {

                event.preventDefault();

                emailError.textContent =
                    "Veuillez saisir votre adresse email.";

            } else if (!email.validity.valid) {

                event.preventDefault();

                emailError.textContent =
                    "Veuillez saisir une adresse email valide.";
            }
        });

        email.addEventListener("input", function () {
            emailError.textContent = "";
        });
    }


    // ==========================================
    // 2. FORMULAIRE NOUVEAU MOT DE PASSE
    // ==========================================

    const resetForm = document.getElementById("resetForm");

    if (resetForm) {

        const password = document.getElementById("password");

        const confirmation =
            document.getElementById("confirm_password");

        const passwordError =
            document.getElementById("passwordError");

        const confirmError =
            document.getElementById("confirmError");

        resetForm.noValidate = true;

        function validatePassword() {

            const value = password.value;

            passwordError.textContent = "";

            if (value.length < 8) {

                passwordError.textContent =
                    "Minimum 8 caractères.";

            } else if (new TextEncoder().encode(value).length > 72) {

                passwordError.textContent =
                    "Le mot de passe est trop long.";

            } else if (!/[A-Z]/.test(value)) {

                passwordError.textContent =
                    "Ajoutez une lettre majuscule.";

            } else if (!/[a-z]/.test(value)) {

                passwordError.textContent =
                    "Ajoutez une lettre minuscule.";

            } else if (!/[0-9]/.test(value)) {

                passwordError.textContent =
                    "Ajoutez un chiffre.";

            } else if (!/[^a-zA-Z0-9]/.test(value)) {

                passwordError.textContent =
                    "Ajoutez un caractère spécial.";

            } else {

                return true;
            }

            return false;
        }


        function validateConfirmation() {

            confirmError.textContent = "";

            if (confirmation.value === "") {

                confirmError.textContent =
                    "Veuillez confirmer votre mot de passe.";

                return false;
            }

            if (password.value !== confirmation.value) {

                confirmError.textContent =
                    "Les mots de passe ne correspondent pas.";

                return false;
            }

            return true;
        }


        // Verification pendant la saisie

        password.addEventListener("input", function () {

            validatePassword();

            if (confirmation.value !== "") {
                validateConfirmation();
            }
        });

        confirmation.addEventListener(
            "input",
            validateConfirmation
        );


        // Verification avant l'envoi du formulaire

        resetForm.addEventListener("submit", function (event) {

            const passwordValid = validatePassword();

            const confirmationValid =
                validateConfirmation();

            if (!passwordValid || !confirmationValid) {

                event.preventDefault();
            }
        });
    }
});