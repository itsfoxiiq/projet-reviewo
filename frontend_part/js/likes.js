/**
 * GAMECRITIC - Gestion des likes
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    console.log("GameCritic : gestion des likes chargée.");

    const boutonsLike = document.querySelectorAll(
        "[data-like-button]"
    );

    boutonsLike.forEach((bouton) => {

        bouton.addEventListener("click", async () => {

            const url = bouton.dataset.likeUrl;
            const idCritique = bouton.dataset.critiqueId;
            const csrfToken = bouton.dataset.csrfToken;

            // Vérification des informations nécessaires
            if (!url || !idCritique || !csrfToken) {
                console.error(
                    "Informations manquantes pour envoyer le like."
                );
                return;
            }

            // Évite plusieurs clics simultanés
            if (bouton.disabled) {
                return;
            }

            bouton.disabled = true;

            const donnees = new FormData();

            donnees.append("id_critique", idCritique);
            donnees.append("csrf_token", csrfToken);

            try {
                const reponse = await fetch(url, {
                    method: "POST",
                    body: donnees,
                    headers: {
                        "Accept": "application/json"
                    },
                    credentials: "same-origin"
                });

                if (!reponse.ok) {
                    throw new Error(
                        "Erreur HTTP : " + reponse.status
                    );
                }

                const resultat = await reponse.json();

                if (!resultat.success) {
                    throw new Error(
                        resultat.message || "Impossible de modifier le like."
                    );
                }

                // Mise à jour de l'état du bouton
                bouton.setAttribute(
                    "aria-pressed",
                    String(resultat.liked)
                );

                bouton.classList.toggle(
                    "aime",
                    resultat.liked
                );

                // Mise à jour du nombre de likes
                const compteur = bouton.querySelector(
                    "[data-like-count]"
                );

                if (compteur && resultat.likes_count !== undefined) {
                    compteur.textContent = resultat.likes_count;
                }

            } catch (erreur) {
                console.error("Erreur lors du like :", erreur);
                alert("Une erreur est survenue. Réessayez.");
            } finally {
                bouton.disabled = false;
            }
        });
    });
});
