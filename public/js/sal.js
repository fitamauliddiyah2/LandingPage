// Jalankan sal.js setelah halaman siap
document.addEventListener("DOMContentLoaded", function () {

    // Animasi scroll (SAL)
    if (typeof sal === "function") {
        sal({
            threshold: 0.1,
            once: true
        });
    }

    // ===== HERO SLIDER =====
    const images = [
        "/images/b.jpeg",
        "/images/a.jpeg",
        "/images/c.jpeg"
    ];

    let index = 0;
    const hero = document.getElementById("hero");

    function changeBackground() {
        if (!hero) return;

        hero.style.backgroundImage =
            "linear-gradient(rgba(0,0,0,.4), rgba(0,0,0,.4)), url('" + images[index] + "')";

        index = (index + 1) % images.length;
    }

    changeBackground();
    setInterval(changeBackground, 4000);

});