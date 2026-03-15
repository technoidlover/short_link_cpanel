document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('shorten-form');
    const urlInput = document.getElementById('url-input');
    const resultArea = document.getElementById('result-area');
    const shortUrlLink = document.getElementById('short-url');
    const copyBtn = document.getElementById('copy-btn');
    const message = document.getElementById('message');
    const btnText = document.querySelector('.btn-text');
    const btnLoader = document.querySelector('.btn-loader');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const url = urlInput.value.trim();
        if (!url) return;

        // Reset state
        message.textContent = '';
        message.className = '';
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';

        try {
            const formData = new FormData();
            formData.append('url', url);

            const response = await fetch('shorten.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                shortUrlLink.href = data.short_url;
                shortUrlLink.textContent = data.short_url;

                // Add stats link
                const statsUrl = data.short_url + '+';
                const statsLink = document.getElementById('stats-url');
                statsLink.href = statsUrl;
                statsLink.textContent = statsUrl;

                resultArea.style.display = 'block';
                message.textContent = data.message;
                message.className = 'success';

                // Track recent links in local storage (optional UI enhancement)
                saveToRecent(data.original_url, data.short_url);
            } else {
                message.textContent = data.message;
                message.className = 'error';
                resultArea.style.display = 'none';
            }
        } catch (err) {
            message.textContent = 'Connection error.';
            message.className = 'error';
        } finally {
            btnText.style.display = 'inline-block';
            btnLoader.style.display = 'none';
        }
    });

    copyBtn.addEventListener('click', () => {
        const text = shortUrlLink.textContent;
        navigator.clipboard.writeText(text).then(() => {
            const originalText = copyBtn.textContent;
            copyBtn.textContent = copyBtn.dataset.copiedText;
            setTimeout(() => {
                copyBtn.textContent = originalText;
            }, 2000);
        });
    });

    function saveToRecent(original, short) {
        let recent = JSON.parse(localStorage.getItem('recent_links') || '[]');
        recent.unshift({ original, short, timestamp: new Date().getTime() });
        recent = recent.slice(0, 5); // Keep last 5
        localStorage.setItem('recent_links', JSON.stringify(recent));
    }
});
