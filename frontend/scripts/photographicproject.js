
document.addEventListener("DOMContentLoaded", () => {

    const galleries = document.querySelectorAll(".photo-gallery");

    galleries.forEach(gallery => {

        const items = [...gallery.querySelectorAll(".photo-gallery-item")];
        const gap = 12;
        const targetHeight = 240;

        function layoutGallery() {

            const availableWidth = gallery.clientWidth;
            let row = [];
            let rowWidth = 0;

            items.forEach((item, index) => {

                const img = item.querySelector("img");

                if (!img.naturalWidth || !img.naturalHeight) return;

                const ratio = img.naturalWidth / img.naturalHeight;
                const width = targetHeight * ratio;

                row.push({ item, ratio, width });
                rowWidth += width;

                const isLast = index === items.length - 1;
                const estimatedWidth = rowWidth + gap * (row.length - 1);

                if (estimatedWidth >= availableWidth || isLast) {

                    const isFinalRow = isLast && estimatedWidth < availableWidth;

                    const height = isFinalRow
                        ? targetHeight
                        : (availableWidth - gap * (row.length - 1)) /
                          row.reduce((sum, image) => sum + image.ratio, 0);

                    row.forEach(image => {
                        image.item.style.width = `${height * image.ratio}px`;
                        image.item.style.height = `${height}px`;
                    });

                    row = [];
                    rowWidth = 0;
                }

            });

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

});
