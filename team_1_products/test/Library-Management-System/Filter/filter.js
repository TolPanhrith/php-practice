// Client-side helper: auto-submits the filter form on change (progressive enhancement)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-auto-filter]').forEach((el) => {
        el.addEventListener('change', () => el.closest('form')?.submit());
    });
});
