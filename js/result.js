document.addEventListener('DOMContentLoaded', () => {
    const circle = document.querySelector('.circle');
    setTimeout(() => {
        circle.style.strokeDasharray = '0, 100';
        setTimeout(() => {
            circle.style.strokeDasharray = '<?= $percentage ?>, 100';
        }, 300);
    }, 300);
});