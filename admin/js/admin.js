// Admin panel JS

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('adminSidebar');
    if (!sidebar) return;
    if (sidebar.classList.contains('open') && !sidebar.contains(e.target) &&
        !e.target.classList.contains('admin-menu-toggle')) {
        sidebar.classList.remove('open');
    }
});

// Auto-dismiss alerts after 4 seconds
document.querySelectorAll('.admin-alert').forEach(el => {
    setTimeout(() => el.style.display = 'none', 4000);
});
