document.addEventListener('DOMContentLoaded', function() {
    let currentIndex = 0;
    const items = document.querySelectorAll('.carousel-item');
    const totalItems = items.length;

    function moveCarousel() {
        if (currentIndex >= totalItems) currentIndex = 0;
        const offset = -currentIndex * 100;
        document.querySelector('.carousel-inner').style.transform = `translateX(${offset}%)`;
        currentIndex++;
    }

    setInterval(moveCarousel, 3000); // Cambia cada 3 segundos
});
