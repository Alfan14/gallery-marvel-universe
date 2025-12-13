document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('nextBtn');
    const form = document.getElementById('quizForm');

    const check = () => {
        const radio = form.querySelector('input[name="answer"]:checked');
        const textarea = form.querySelector('textarea[name="answer"]');
        const ok = radio || (textarea && textarea.value.trim() !== '');
        btn.disabled = !ok;
    };

    form.addEventListener('change', check);
    form.addEventListener('input', check);
    check();

    document.querySelectorAll('.option').forEach(label => {
        label.addEventListener('click', function() {
            this.parentNode.querySelectorAll('.option').forEach(o => o.classList.remove('selected'));
            this.classList.add('selected');
            this.querySelector('input').checked = true;
            check();
        });
    });
});