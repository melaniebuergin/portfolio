
document.addEventListener("DOMContentLoaded", () => {

    /* =====================================
       PHOTO GALLERY LAYOUT
    ===================================== */

    const galleries = document.querySelectorAll(".photo-gallery");

    galleries.forEach(gallery => {

        const items = [...gallery.querySelectorAll(".photo-gallery-item")];
        const gap = window.innerWidth <= 640 ? 6 : 12;
        const targetHeight = 240;

        function layoutGallery() {

            const availableWidth = gallery.clientWidth;

            if (!availableWidth) return;

            let row = [];
            let rowWidth = 0;

            function finishRow(isLastRow = false) {

                if (!row.length) return;

                const ratioSum = row.reduce(
                    (sum, image) => sum + image.ratio,
                    0
                );

                let height = isLastRow
                    ? targetHeight
                    : (availableWidth - gap * (row.length - 1)) / ratioSum;

                row.forEach(image => {
                    image.item.style.width = `${height * image.ratio}px`;
                    image.item.style.height = `${height}px`;
                });

                row = [];
                rowWidth = 0;
            }

            items.forEach((item, index) => {

                const img = item.querySelector("img");

                if (!img.naturalWidth || !img.naturalHeight) return;

                const ratio = img.naturalWidth / img.naturalHeight;
                const width = targetHeight * ratio;

                row.push({ item, ratio, width });
                rowWidth += width;

                const estimatedWidth = rowWidth + gap * (row.length - 1);
                const isLast = index === items.length - 1;

                if (estimatedWidth >= availableWidth) {
                    finishRow(false);
                } else if (isLast) {
                    finishRow(true);
                }

            });

            // Falls das letzte Bild nicht verarbeitet wurde
            if (row.length) {
                finishRow(true);
            }
        }

        Promise.all(
            items.map(item => {
                const img = item.querySelector("img");

                return img.complete
                    ? Promise.resolve()
                    : new Promise(resolve => {
                        img.addEventListener("load", resolve, { once: true });
                        img.addEventListener("error", resolve, { once: true });
                    });
            })
        ).then(layoutGallery);

        window.addEventListener("resize", layoutGallery);

    });


    /* =====================================
       PHOTO LIGHTBOX
    ===================================== */

    const lightbox = document.querySelector("#photo-gallery-lightbox");

    if (!lightbox) return;

    const lightboxImage = document.querySelector("#photo-lightbox-image");
    const closeButton = lightbox.querySelector(".photo-lightbox-close");
    const prevButton = lightbox.querySelector(".photo-lightbox-prev");
    const nextButton = lightbox.querySelector(".photo-lightbox-next");

    const galleryItems = [
        ...document.querySelectorAll(".photo-gallery-item")
    ];

    let currentIndex = 0;
    let previousFocus = null;

    // Bild in der Lightbox anzeigen

    function showImage(index) {

        currentIndex = (index + galleryItems.length) % galleryItems.length;

        const item = galleryItems[currentIndex];

        lightboxImage.src = item.dataset.full;
        lightboxImage.alt = item.dataset.alt || "";

    }

    // Lightbox öffnen

    function openLightbox(index) {

        if (!galleryItems.length) return;

        previousFocus = document.activeElement;

        showImage(index);

        lightbox.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";

        closeButton.focus();

    }

    // Lightbox schliessen

    function closeLightbox() {

        lightbox.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";

        lightboxImage.src = "";
        lightboxImage.alt = "";

        if (previousFocus) {
            previousFocus.focus();
        }

    }

    // Vorheriges Bild

    function showPrevious() {
        showImage(currentIndex - 1);
    }

    // Nächstes Bild

    function showNext() {
        showImage(currentIndex + 1);
    }

    // Klick auf ein Galeriebild

    galleryItems.forEach((item, index) => {

        item.addEventListener("click", () => {
            openLightbox(index);
        });

    });

    // Buttons

    closeButton.addEventListener("click", closeLightbox);
    prevButton.addEventListener("click", showPrevious);
    nextButton.addEventListener("click", showNext);

    // Tastatursteuerung

    document.addEventListener("keydown", event => {

        if (lightbox.getAttribute("aria-hidden") !== "false") return;

        if (event.key === "Escape") {
            closeLightbox();
        }

        if (event.key === "ArrowLeft") {
            showPrevious();
        }

        if (event.key === "ArrowRight") {
            showNext();
        }

    });

    // Klick auf den weissen Hintergrund schliesst die Lightbox

    lightbox.addEventListener("click", event => {

        if (event.target === lightbox) {
            closeLightbox();
        }

    });

});
