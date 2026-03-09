
<footer class="app-footer">
    <div class="app-footer-inner">
        <a href="/" class="footer-logo-link" aria-label="Inicio">
            <img src="/assets/img/logo.png" alt="@daevidgore" class="footer-logo-img">
        </a>

        <nav class="footer-nav" aria-label="Navegación de pie de página">
            <a href="/portfolio" class="footer-link">Portfolio</a>
        </nav>

        <div class="footer-social" role="list" aria-label="Redes sociales">
            <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener" class="footer-social-btn" aria-label="Instagram" role="listitem">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" width="15" height="15">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                    <circle cx="12" cy="12" r="4"/>
                    <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                </svg>
            </a>
            <a href="https://tiktok.com/@daevidgore" target="_blank" rel="noopener" class="footer-social-btn" aria-label="TikTok" role="listitem">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="15" height="15">
                    <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/>
                </svg>
            </a>
            <a href="mailto:daevidgore@gmail.com" class="footer-social-btn" aria-label="Email" role="listitem">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" width="15" height="15">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="M2 7l10 7 10-7"/>
                </svg>
            </a>
        </div>

        <p class="footer-copy">&copy; <?= date('Y') ?> @daevidgore &middot; Tarragona</p>
    </div>
</footer>

<?= $extra_scripts ?? '' ?>

<script>
(function(){
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function(){
        var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('tattoo-theme', next);
    });
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e){
        if (!localStorage.getItem('tattoo-theme'))
            document.documentElement.setAttribute('data-theme', e.matches ? 'dark' : 'light');
    });
})();
</script>

</body>
</html>
