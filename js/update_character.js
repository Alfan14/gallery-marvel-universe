    // Tambahkan style untuk gambar lama
    document.addEventListener('DOMContentLoaded', function() {
        const currentPic = document.querySelector('.current-picture');
        if (currentPic) {
            currentPic.style.maxWidth = '100%';
            currentPic.style.maxHeight = '150px';
            currentPic.style.borderRadius = '8px';
            currentPic.style.objectFit = 'cover';
            currentPic.style.display = 'block';
        }
    });