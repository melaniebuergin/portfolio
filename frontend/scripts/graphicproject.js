document.addEventListener('DOMContentLoaded', () => {

    const galleries = document.querySelectorAll('.project-gallery');

    galleries.forEach((gallery) => {

        let isAnimating = false;

        gallery.addEventListener('click', (event) => {

            const clickedItem = event.target.closest('.gallery-item');

            if (!clickedItem || isAnimating) {
                return;
            }

            const items = gallery.querySelectorAll('.gallery-item');

            if (items.length <= 1) {
                return;
            }

            // Immer das vorderste Bild bewegen
            const firstItem = items[0];

            isAnimating = true;

            // Bild aus dem Stapel herausbewegen
            firstItem.classList.add('is-leaving');

            firstItem.addEventListener('transitionend', function handleTransition(e) {

                if (e.propertyName !== 'transform') {
                    return;
                }

                firstItem.removeEventListener('transitionend', handleTransition);

                // Animation beim Neuordnen deaktivieren
                gallery.classList.add('is-reordering');

                // Vorderstes Bild ans Ende des Stapels setzen
                gallery.appendChild(firstItem);

                firstItem.classList.remove('is-leaving');

                // Animation im nächsten Frame wieder aktivieren
                requestAnimationFrame(() => {
                    gallery.classList.remove('is-reordering');
                    isAnimating = false;
                });

            });

        });

    });

});