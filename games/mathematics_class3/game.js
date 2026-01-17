document.addEventListener('DOMContentLoaded', () => {
    const cards = document.querySelectorAll('.game-card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.backgroundColor = '#f8f9fa';
        });

        card.addEventListener('mouseleave', () => {
            card.style.backgroundColor = 'white';
        });
    });
});