document.addEventListener("DOMContentLoaded", function () {
    let carouselRow = document.getElementById("carouselRow");

    // Image list (Replace with actual paths)
    let images = [
        "images/img1.jpg",
        "images/img2.jpg",
        "images/img3.jpg",
        "images/img4.jpg",
        "images/img11.jpg",
        "images/img13.jpg",
        "images/img17.jpg",
        "images/img15.jpg"
    ];

    let index = 0; // Start index
    let visibleImages = 4; // 4 images visible at a time

    function updateCarousel() {
        carouselRow.innerHTML = ""; // Clear images

        for (let i = 0; i < visibleImages; i++) { // Show 4 images at a time
            let imgIndex = (index + i) % images.length;
            let colDiv = document.createElement("div");
            colDiv.className = "col-md-3"; // 4 images in a row
            colDiv.innerHTML = `<img src="${images[imgIndex]}" class="img-fluid rounded shadow" alt="Item ${imgIndex + 1}">`;
            carouselRow.appendChild(colDiv);
        }
    }

    function moveNext() {
        index = (index + 1) % images.length; // Move forward one image
        updateCarousel();
    }

    function movePrev() {
        index = (index - 1 + images.length) % images.length; // Move backward one image
        updateCarousel();
    }

    // Auto-slide every 3 seconds
    let autoSlide = setInterval(moveNext, 2500);

    // Buttons for manual scrolling
    document.getElementById("nextBtn").addEventListener("click", function () {
        clearInterval(autoSlide); // Stop auto-scroll when manually clicked
        moveNext();
        autoSlide = setInterval(moveNext, 3000); // Restart auto-scroll
    });

    document.getElementById("prevBtn").addEventListener("click", function () {
        clearInterval(autoSlide);
        movePrev();
        autoSlide = setInterval(moveNext, 3000);
    });

    // Initialize first view
    updateCarousel();
});
document.addEventListener("DOMContentLoaded", function () {
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
    });
});
