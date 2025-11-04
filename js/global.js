
document.addEventListener('DOMContentLoaded', () => {
    console.log('Marvel Expert System Landing Page loaded!');
    
    // tombol 'Eksplorasi'
    const exploreButton = document.querySelector('.btn.primary');
    if (exploreButton) {
        exploreButton.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('.characters-section').scrollIntoView({ 
                behavior: 'smooth' 
            });
        });
    }
});