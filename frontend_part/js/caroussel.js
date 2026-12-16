
const carrousel = document.querySelector('.carrousel-jeux');

if (carrousel) {
    let vitesse = 0.7;
    let pause = false;

    function defiler() {
        if (!pause) {
            carrousel.scrollLeft += vitesse;

            // Recommencer au début pour créer une boucle
            if (carrousel.scrollLeft >= carrousel.scrollWidth / 2) {
                carrousel.scrollLeft = 0;
            }
        }

        requestAnimationFrame(defiler);
    }

    carrousel.addEventListener('mouseenter', () => {
        pause = true;
    });

    carrousel.addEventListener('mouseleave', () => {
        pause = false;
    });

    defiler();
}
