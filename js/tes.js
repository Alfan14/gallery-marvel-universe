
document.addEventListener('DOMContentLoaded', () => {
    const PRIMARY_COLOR = '#e3051b';
    
    const tesCards = document.querySelectorAll('.tes-card');
    const startQuizButtons = document.querySelectorAll('.start-quiz-btn');
    const tesCardContainer = document.querySelector('.tes-card-container');
    const quizActiveArea = document.querySelector('.quiz-active-area');
    const quizTitle = document.getElementById('quiz-title');

    // --- Fungsionalitas Memulai Tes ---
    startQuizButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const quizType = e.currentTarget.getAttribute('data-quiz');
            let titleText = "";

            // Menentukan judul berdasarkan jenis tes
            switch (quizType) {
                case 'karakter':
                    titleText = "Tes Kepribadian Karakter Marvel";
                    break;
                case 'pengetahuan':
                    titleText = "Tes Pengetahuan Semesta Marvel";
                    break;
                case 'kekuatan':
                    titleText = "Tes Identifikasi Kekuatan Super";
                    break;
                default:
                    titleText = "Tes Marvel";
            }

            // 1. Sembunyikan daftar kartu tes
            tesCardContainer.style.display = 'none';

            // 2. Tampilkan area kuis aktif
            quizActiveArea.style.display = 'block';
            
            // 3. Atur judul
            quizTitle.textContent = titleText;

            console.log(`Memulai tes: ${titleText}`);
            
            // Contoh sederhana memuat konten
            document.getElementById('quiz-content').innerHTML = `
                <div class="question-box">
                    <h3>Pertanyaan 1: Pahlawan mana yang paling Anda kagumi?</h3>
                    <label><input type="radio" name="q1" value="A"> Selalu punya rencana cadangan.</label><br>
                    <label><input type="radio" name="q1" value="B"> Lebih mengandalkan kecerdasan daripada kekuatan.</label><br>
                    <label><input type="radio" name="q1" value="C"> Rela berkorban untuk yang lemah.</label>
                </div>
            `;
            
            // Atur tombol
            document.getElementById('next-btn').style.display = 'inline-block';
            document.getElementById('submit-btn').style.display = 'none';
            document.getElementById('prev-btn').style.display = 'none';
        });
    });

    // --- Fungsionalitas Tombol Navigasi (Next/Submit) ---
    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    
    nextBtn.addEventListener('click', () => {
        // Logika untuk memuat Pertanyaan 2, 3, dst.
        // Untuk demo ini, kita langsung pindah ke tombol Selesai
        nextBtn.style.display = 'none';
        submitBtn.style.display = 'inline-block';
        document.getElementById('quiz-content').innerHTML = `
            <div class="question-box">
                <h3>Pertanyaan Terakhir: Jika Anda memiliki kekuatan, apa yang akan Anda lakukan?</h3>
                <textarea rows="4" placeholder="Tulis jawaban Anda di sini..."></textarea>
            </div>
        `;
    });
    
    submitBtn.addEventListener('click', () => {
        alert("Tes Selesai! Terima kasih telah berpartisipasi dalam Marvel Expert System.");
        
        // Reset tampilan setelah selesai
        quizActiveArea.style.display = 'none';
        tesCardContainer.style.display = 'flex';
    });
});