document.addEventListener('DOMContentLoaded', () => {
    console.log('Gallery page loaded!');
    
    // Search functionality
    const searchInput = document.getElementById('search-input');
    
    if (searchInput) {
        // Submit form on Enter key
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.target.closest('form').submit();
            }
        });
        
        // Optional: Real-time search (client-side filtering)
        // Uncomment below if you want to filter without page reload
        /*
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();
            const characterCards = document.querySelectorAll('.character-card-link');
            
            characterCards.forEach(card => {
                const name = card.querySelector('h3').textContent.toLowerCase();
                const realName = card.querySelector('p').textContent.toLowerCase();
                
                if (name.includes(searchTerm) || realName.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
        */
    }
    
    // Character card hover effects
    const characterCards = document.querySelectorAll('.character-card');
    
    characterCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Image lazy loading error handling
    const characterImages = document.querySelectorAll('.character-card img');
    
    characterImages.forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'assets/images/placeholder.png';
            this.alt = 'Image not found';
        });
    });
});

// Load more functionality (AJAX)
function loadMore() {
    const currentUrl = new URL(window.location.href);
    const currentOffset = parseInt(currentUrl.searchParams.get('offset') || '0');
    const newOffset = currentOffset + 20;
    
    // Add offset parameter
    currentUrl.searchParams.set('offset', newOffset);
    
    // Navigate to new URL
    window.location.href = currentUrl.toString();
    
    // TODO: Implement AJAX version for smoother experience
    /*
    fetch(`index.php?m=galeri&offset=${newOffset}&ajax=1`)
        .then(response => response.json())
        .then(data => {
            const container = document.querySelector('.character-grid-container');
            data.characters.forEach(char => {
                // Append new character cards
                const cardHTML = `
                    <a href="?m=character&id=${char.id}" class="character-card-link">
                        <div class="character-card">
                            <img src="assets/images/${char.image}" alt="${char.name}">
                            <div class="card-info">
                                <h3>${char.name.toUpperCase()}</h3>
                                <p>${char.real_name || '...'}</p>
                                <span class="tag ${char.type}">${char.type}</span>
                            </div>
                        </div>
                    </a>
                `;
                container.insertAdjacentHTML('beforeend', cardHTML);
            });
        })
        .catch(error => {
            console.error('Error loading more characters:', error);
            alert('Failed to load more characters. Please try again.');
        });
    */
}

// Filter change animations
document.addEventListener('DOMContentLoaded', () => {
    const filterSelects = document.querySelectorAll('.filter-controls select');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            // Add loading animation
            const container = document.querySelector('.character-grid-container');
            if (container) {
                container.style.opacity = '0.5';
                container.style.pointerEvents = 'none';
            }
        });
    });
});