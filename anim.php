<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kido - Kids Fashion</title>
    <link rel="stylesheet" href="anim.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <!-- Advertisement Slider -->
    <section class="ad-slider">
        <div class="slides">

            <!-- Slide 1 -->
            <div class="slide active" style="background-image: url('images/m.png');">
                <!-- <div class="ad-content">
                    <h2>Spring Social Sale</h2>
                    <h1>UP TO 50% OFF</h1>
                    <p>Dresses from ₹499 | Tops from Just ₹399 | Pants from ₹799</p>
                    <a href="shop.php" class="btn">Shop Now</a>
                </div> -->
            </div>

            <!-- Slide 2 -->
            <div class="slide" style="background-image: url('images/banner2.jpg');">
                <!-- <div class="ad-content">
                    <h2>New Winter Collection</h2>
                    <h1>Stay Warm & Stylish</h1>
                    <p>Jackets from ₹1599 | Sweaters from ₹999</p>
                    <a href="shop.php" class="btn">Explore</a>
                </div> -->
            </div>

            <!-- Slide 3 -->
            <div class="slide" style="background-image: url('images/banner3.jpg');">
                <!-- <div class="ad-content">
                    <h2>Trendy Kids Fashion</h2>
                    <h1>Best Sellers</h1>
                    <p>Top picks loved by parents & kids</p>
                    <a href="shop.php" class="btn">View Collection</a>
                </div> -->
            </div>

        </div>

        <!-- Navigation Dots -->
        <div class="dots"></div>
    </section>
    <script>
        // animation on advertisement
        let currentSlide = 0;
        const slides = document.querySelectorAll(".slide");
        const dotsContainer = document.querySelector(".dots");

        // Create dots dynamically
        slides.forEach((_, index) => {
            const dot = document.createElement("span");
            if (index === 0) dot.classList.add("active");
            dot.addEventListener("click", () => goToSlide(index));
            dotsContainer.appendChild(dot);
        });
        const dots = document.querySelectorAll(".dots span");

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove("active");
                dots[i].classList.remove("active");
                if (i === index) {
                    slide.classList.add("active");
                    dots[i].classList.add("active");
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function goToSlide(index) {
            currentSlide = index;
            showSlide(currentSlide);
        }

        // Auto-slide every 5 seconds
        setInterval(nextSlide, 5000);

        // Show first slide
        showSlide(currentSlide);

    </script>
</body>

</html>