document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.tes-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(60px)';
        setTimeout(() => {
            card.style.transition = 'all 0.7s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, i * 200);
    });
});