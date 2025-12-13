document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const mobileBtn = document.getElementById('mobileToggle');
    const closeBtn = document.getElementById('sidebarToggle');

    const toggleSidebar = () => {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    };

    mobileBtn?.addEventListener('click', toggleSidebar);
    closeBtn?.addEventListener('click', toggleSidebar);
    overlay?.addEventListener('click', toggleSidebar);

    // Auto highlight active menu
    document.querySelectorAll('.nav-item').forEach(link => {
        if (link.href === window.location.href) {
            link.classList.add('active');
        }
    });
});
