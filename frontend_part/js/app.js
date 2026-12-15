
/**
 * GAMECRITIC - Application JavaScript
 * Fichier principal
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    console.log("GameCritic : JavaScript chargé.");

    // Gestion des confirmations de suppression
    const formulairesSuppression = document.querySelectorAll(
        "form[data-confirm]"
    );

    formulairesSuppression.forEach((formulaire) => {
        formulaire.addEventListener("submit", (event) => {
            const message = formulaire.dataset.confirm;

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Gestion des boutons nécessitant une confirmation
    const boutonsConfirmation = document.querySelectorAll(
        "[data-confirm-click]"
    );

    boutonsConfirmation.forEach((bouton) => {
        bouton.addEventListener("click", (event) => {
            const message = bouton.dataset.confirmClick;

            if (!confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
