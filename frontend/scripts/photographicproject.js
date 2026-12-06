
document.addEventListener('DOMContentLoaded', () => {

    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('gallery-lightbox');
    const lightboxImage = document.getElementById('lightbox-image');

    const closeButton = document.querySelector('.lightbox-close');
    const prevButton = document.querySelector('.lightbox-prev');
    const nextButton = document.querySelector('.lightbox-next');

    let currentIndex = 0;

    const images = Array.from(galleryItems).map(item => ({
        src: item.dataset.full,
        alt: item.dataset.alt
    }));

    // Lightbox öffnen
    function openLightbox(index) {
        currentIndex = index;
        showImage();

        lightbox.classList.add('active');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        closeButton.focus();
    }

    // Bild anzeigen
    function showImage() {
        lightboxImage.src = images[currentIndex].src;
        lightboxImage.alt = images[currentIndex].alt;
    }

    // Lightbox schliessen
    function closeLightbox() {
        lightbox.classList.remove('active');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        lightboxImage.src = '';

        if (galleryItems[currentIndex]) {
            galleryItems[currentIndex].focus();
        }
    }

    // Vorheriges Bild
    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        showImage();
    }

    // Nächstes Bild
    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        showImage();
    }

    // Klick auf Galerie-Bild
    galleryItems.forEach((item, index) => {
        item.addEventListener('click', () => {
            openLightbox(index);
        });
    });

    // Buttons
    closeButton.addEventListener('click', closeLightbox);
    prevButton.addEventListener('click', prevImage);
    nextButton.addEventListener('click', nextImage);

    // Klick auf Hintergrund schliesst Lightbox
    lightbox.addEventListener('click', (event) => {
        if (event.target === lightbox) {
            closeLightbox();
        }
    });

    // Tastatursteuerung
    document.addEventListener('keydown', (event) => {

        if (!lightbox.classList.contains('active')) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') prevImage();
        if (event.key === 'ArrowRight') nextImage();

    });

});
