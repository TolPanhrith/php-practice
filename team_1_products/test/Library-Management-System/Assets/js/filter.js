// Shared with Filter/filter.js — kept here for pages that only load Assets/js
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-auto-filter]').forEach((el) => {
        el.addEventListener('change', () => el.closest('form')?.submit());
    });
});
