
/**
 * GAMECRITIC - Gestion des formulaires
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    console.log("GameCritic : gestion des formulaires chargée.");

    const formulaires = document.querySelectorAll(
        "form[data-validate]"
    );

    formulaires.forEach((formulaire) => {

        formulaire.addEventListener("submit", (event) => {

            // Vérification des champs obligatoires,
            // formats email, longueurs, etc.
            if (!formulaire.checkValidity()) {
                event.preventDefault();
                formulaire.reportValidity();
                return;
            }

            // Vérification des champs de confirmation
            const champsConfirmation = formulaire.querySelectorAll(
                "[data-match]"
            );

            let correspondanceValide = true;

            champsConfirmation.forEach((champ) => {
                const selecteur = champ.dataset.match;
                const champOriginal = formulaire.querySelector(selecteur);

                if (
                    !champOriginal ||
                    champ.value !== champOriginal.value
                ) {
                    champ.setCustomValidity(
                        "Les deux champs ne correspondent pas."
                    );

                    correspondanceValide = false;
                } else {
                    champ.setCustomValidity("");
                }
            });

            if (!correspondanceValide) {
                event.preventDefault();
                formulaire.reportValidity();
            }
        });

        // Réinitialisation des erreurs lors de la saisie
        formulaire.addEventListener("input", (event) => {
            if (event.target.matches("[data-match]")) {
                event.target.setCustomValidity("");
            }
        });
    });
});
