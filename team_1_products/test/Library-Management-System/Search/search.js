// Live search — debounced fetch against Search/search_ajax.php
(function () {
    const input = document.querySelector('[data-live-search]');
    if (!input) return;
    let timer = null;

    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();
        timer = setTimeout(() => {
            if (q.length < 2) return;
            fetch(`../Search/search_ajax.php?q=${encodeURIComponent(q)}`)
                .then((res) => res.json())
                .then((data) => renderResults(data))
                .catch((err) => console.error('Search failed', err));
        }, 300);
    });

    function renderResults(items) {
        const box = document.querySelector('[data-search-results]');
        if (!box) return;
        box.innerHTML = items
            .map((b) => `<div class="book-row"><div class="book-cover">Cover</div>
                <div><div class="b-title">${b.title}</div><div class="b-author">${b.author_name ?? ''}</div></div></div>`)
            .join('') || '<p style="color:var(--text-muted);">No matches.</p>';
    }
})();
