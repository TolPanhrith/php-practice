// Global site JS
document.addEventListener('DOMContentLoaded', function () {
    // Confirm before any destructive delete link (fallback if inline onclick is missing)
    document.querySelectorAll('a.btn-danger').forEach((link) => {
        if (!link.hasAttribute('onclick')) {
            link.addEventListener('click', (e) => {
                if (!confirm('Are you sure?')) e.preventDefault();
            });
        }
    });
});
