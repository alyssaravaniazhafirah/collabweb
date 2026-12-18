           </section>
    </main>
</div>
<script>
(() => {
    const dateElement = document.getElementById('currentDate');
    const timeElement = document.getElementById('currentTime');
    if (dateElement && timeElement) {
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
        const pad = (value) => String(value).padStart(2, '0');
        const updateDateTime = () => {
            const now = new Date();
            dateElement.textContent = dateFormatter.format(now);
            timeElement.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        };

        updateDateTime();
        window.setInterval(updateDateTime, 1000);
    }

    // Memuat ulang tampilan secara berkala agar perubahan dari pengguna lain terlihat.
    // Pengisian form yang belum disimpan tidak akan dihapus.
    const refreshInterval = 15000;
    let hasUnsavedChanges = false;

    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('input', () => { hasUnsavedChanges = true; });
        form.addEventListener('change', () => { hasUnsavedChanges = true; });
        form.addEventListener('submit', () => { hasUnsavedChanges = false; });
    });

    window.setInterval(() => {
        if (document.visibilityState !== 'visible') return;
        const active = document.activeElement;
        const editing = active && /^(INPUT|TEXTAREA|SELECT)$/.test(active.tagName);
        if (!hasUnsavedChanges && !editing) {
            window.location.reload();
        }
    }, refreshInterval);
})();
</script>
</body>
</html>
 