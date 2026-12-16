/**
 * GAMECRITIC - Gestion des filtres
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    console.log("GameCritic : filtres chargés.");

    // Récupération des champs de recherche
    const recherches = document.querySelectorAll(
        "[data-filter-input]"
    );

    // Récupération des filtres par catégorie
    const categories = document.querySelectorAll(
        "[data-filter-category]"
    );

    /**
     * Applique les filtres à une liste d'éléments.
     */
    function appliquerFiltres(conteneur) {
        const recherche = conteneur.querySelector(
            "[data-filter-input]"
        );

        const categorie = conteneur.querySelector(
            "[data-filter-category]"
        );

        const terme = recherche
            ? recherche.value.trim().toLowerCase()
            : "";

        const categorieChoisie = categorie
            ? categorie.value.toLowerCase()
            : "";

        const elements = conteneur.querySelectorAll(
            "[data-filter-item]"
        );

        let nbVisibles = 0;

        elements.forEach((element) => {
            const texte = (
                element.dataset.search ||
                element.textContent
            ).toLowerCase();

            const genre = (
                element.dataset.category || ""
            ).toLowerCase();

            const correspondRecherche = texte.includes(terme);

            const correspondCategorie =
                categorieChoisie === "" ||
                categorieChoisie === "tous" ||
                genre === categorieChoisie;

            // Affichage ou masquage de l'élément
            element.hidden = !(
                correspondRecherche && correspondCategorie
            );

            if (!element.hidden) {
                nbVisibles++;
            }
        });

        // Compteur (ex : « 3 jeux »), si la page en a un
        const compteur = conteneur.querySelector("[data-filter-count]");

        if (compteur) {
            const libelle = nbVisibles > 1
                ? compteur.dataset.pluriel
                : compteur.dataset.singulier;

            compteur.textContent = nbVisibles + " " + libelle;
        }

        // Message « aucun résultat », seulement s'il y avait des éléments à filtrer
        const messageVide = conteneur.querySelector("[data-filter-empty]");

        if (messageVide) {
            messageVide.hidden = !(elements.length > 0 && nbVisibles === 0);
        }
    }

    // Recherche textuelle
    recherches.forEach((champ) => {
        champ.addEventListener("input", () => {
            const conteneur = champ.closest("[data-filter-container]");

            if (conteneur) {
                appliquerFiltres(conteneur);
            }
        });
    });

    // Filtrage par catégorie
    categories.forEach((select) => {
        select.addEventListener("change", () => {
            const conteneur = select.closest(
                "[data-filter-container]"
            );

            if (conteneur) {
                appliquerFiltres(conteneur);
            }
        });
    });
});
