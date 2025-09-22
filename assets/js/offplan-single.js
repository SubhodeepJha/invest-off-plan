 document.addEventListener("DOMContentLoaded", function () {
            const desc = document.querySelector(".description-text");
            const btn = document.querySelector(".read-more-btn");

            if (desc && btn) {
                btn.addEventListener("click", function () {
                desc.classList.toggle("expanded");
                desc.classList.toggle("collapsed");
                btn.textContent = desc.classList.contains("expanded") ? "Read Less" : "Read More";
                });
            }
            });




            document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll(".gallery-tabs .tab");
            const galleries = document.querySelectorAll(".gallery-grid");

            // Tab switching
            tabs.forEach(tab => {
                tab.addEventListener("click", () => {
                    tabs.forEach(t => t.classList.remove("active"));
                    tab.classList.add("active");

                    const target = tab.getAttribute("data-tab");
                    galleries.forEach(g => {
                        g.classList.add("hidden");
                        if (g.id === target) g.classList.remove("hidden");
                    });
                });
            });

            // Lightbox slider
            const lightbox = document.getElementById("lightbox");
            const lightboxImg = document.getElementById("lightbox-img");
            const closeBtn = lightbox.querySelector(".close");
            const prevBtn = lightbox.querySelector(".prev");
            const nextBtn = lightbox.querySelector(".next");

            let images = [];
            let currentIndex = 0;

            function showImage(index) {
                if (index >= 0 && index < images.length) {
                    lightboxImg.src = images[index];
                    currentIndex = index;
                }
            }

            document.querySelectorAll(".show-all").forEach(btn => {
                btn.addEventListener("click", () => {
                    const galleryId = btn.getAttribute("data-gallery");
                    const gallery = document.getElementById(galleryId);
                    images = Array.from(gallery.querySelectorAll("img")).map(img => img.src);

                    showImage(0);
                    lightbox.classList.remove("hidden");
                });
            });

                closeBtn.addEventListener("click", () => {
                    lightbox.classList.add("hidden");
                });

                prevBtn.addEventListener("click", () => {
                    showImage((currentIndex - 1 + images.length) % images.length);
                });

                nextBtn.addEventListener("click", () => {
                    showImage((currentIndex + 1) % images.length);
                });
            });
  



document.querySelectorAll('.accordion-title').forEach(button => {
    button.addEventListener('click', () => {
        const content = button.nextElementSibling;
        const iconImg = button.querySelector('.accordion-icon img');

        // Close all other accordions first
        document.querySelectorAll('.accordion-content').forEach(c => {
            if (c !== content) {
                c.classList.remove("open");
                const otherIcon = c.previousElementSibling.querySelector('.accordion-icon img');
                if (otherIcon) {
                    otherIcon.src = "https://investoffplan.com/wp-content/uploads/2025/09/plus.png";
                }
            }
        });

        // Toggle clicked accordion
        content.classList.toggle("open");
        if (content.classList.contains("open")) {
            iconImg.src = "https://investoffplan.com/wp-content/uploads/2025/09/cross.png";
        } else {
            iconImg.src = "https://investoffplan.com/wp-content/uploads/2025/09/plus.png";
        }
    });
});
