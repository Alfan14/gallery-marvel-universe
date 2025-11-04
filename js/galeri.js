// js/global.js (Tambahan fungsionalitas untuk Halaman Galeri)

document.addEventListener('DOMContentLoaded', () => {
    // Pastikan fungsionalitas ini hanya dijalankan di halaman galeri
    if (document.querySelector('.gallery-page')) {
        const searchInput = document.getElementById('search-input');
        const filterType = document.getElementById('filter-type');
        const filterInitial = document.getElementById('filter-initial');
        const characterCards = document.querySelectorAll('.character-card');

        // Fungsi utama untuk memfilter dan mencari karakter
        function filterCharacters() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedType = filterType.value;
            const selectedInitial = filterInitial.value;

            characterCards.forEach(card => {
                const name = card.querySelector('h3').textContent.toLowerCase();
                const type = card.querySelector('.tag').classList.toString().match(/tag (hero|villain|anti-hero|civilian)/)?.[1] || '';
                const initial = name.charAt(0).toUpperCase();

                // Logika Filter
                const matchesSearch = name.includes(searchTerm);
                const matchesType = selectedType === 'all' || type === selectedType;
                const matchesInitial = selectedInitial === 'all' || initial === selectedInitial;

                if (matchesSearch && matchesType && matchesInitial) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Event Listener untuk semua kontrol
        searchInput.addEventListener('keyup', filterCharacters);
        filterType.addEventListener('change', filterCharacters);
        filterInitial.addEventListener('change', filterCharacters);

        console.log('Galeri Karakter siap untuk interaksi.');
    }
    
});