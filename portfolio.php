<?php
$page_title       = 'Portfolio — @daevidgore';
$page_description = 'Explora el trabajo de @daevidgore: tatuajes blackwork, fine line y dark art. Sigue el feed de Instagram y conecta en redes sociales.';
$page_canonical   = 'https://daevidgore.com/portfolio';
$page_og          = [
    'type'        => 'website',
    'url'         => 'https://daevidgore.com/portfolio',
    'title'       => 'Portfolio — @daevidgore',
    'description' => 'Blackwork, fine line y dark art. El trabajo de @daevidgore en imágenes.',
    'image'       => 'https://daevidgore.com/assets/img/profile.png',
];
$active_nav       = 'portfolio';

ob_start(); ?>
<style>
    [data-theme="light"] {
        --bg-page:       #f0ede8;
        --bg-panel-alt:  #eae7e2;
        --bg-input:      #ffffff;
        --border:        #e2ddd8;
        --text-primary:  #1a1614;
        --text-secondary:#5c5450;
        --text-muted:    #9a918a;
    }
    [data-theme="dark"] {
        --bg-page:       #111010;
        --bg-panel-alt:  #141312;
        --bg-input:      #1f1d1c;
        --border:        #2e2b29;
        --text-primary:  #f0ede8;
        --text-secondary:#a09890;
        --text-muted:    #5c5450;
    }

    .portfolio-page { max-width: 900px; margin: 0 auto; padding: 60px 24px 80px; }

    /* ── Hero ── */
    .portfolio-hero { text-align: center; margin-bottom: 64px; }
    .hero-eyebrow { font-family: var(--font-brand); font-size: 0.65rem; font-weight: 800; letter-spacing: 0.2em; text-transform: uppercase; color: var(--brand); margin-bottom: 14px; }
    .hero-title { font-family: var(--font-display); font-size: clamp(2.4rem, 7vw, 4rem); font-weight: 900; line-height: 1.05; letter-spacing: -0.03em; color: var(--text-primary); margin-bottom: 20px; }
    .hero-title em { font-style: italic; color: var(--brand); }
    .hero-subtitle { font-size: 1rem; line-height: 1.7; color: var(--text-secondary); max-width: 520px; margin: 0 auto 28px; }
    .hero-tags { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; }
    .hero-tag { font-family: var(--font-brand); font-size: 0.62rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--text-muted); background: var(--bg-input); border: 1px solid var(--border); border-radius: 20px; padding: 5px 12px; }

    /* ── Sections ── */
    .section-label { font-family: var(--font-brand); font-size: 0.62rem; font-weight: 800; letter-spacing: 0.18em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px; }
    .section-heading { font-family: var(--font-display); font-size: clamp(1.3rem, 3.5vw, 1.9rem); font-weight: 700; color: var(--text-primary); margin-bottom: 6px; line-height: 1.2; letter-spacing: -0.02em; }
    .section-desc { font-size: 0.88rem; line-height: 1.7; color: var(--text-secondary); margin-bottom: 28px; max-width: 580px; }
    .portfolio-section { margin-bottom: 64px; padding-bottom: 64px; border-bottom: 1px solid var(--border); }
    .portfolio-section:last-of-type { border-bottom: none; }

    /* ── Instagram grid ── */
    .insta-header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
    .insta-handle { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--text-primary); transition: color 0.2s; }
    .insta-handle:hover { color: var(--brand); }
    .insta-handle-avatar { width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .insta-handle-avatar svg { width: 20px; height: 20px; color: #fff; }
    .insta-handle-info { line-height: 1.3; }
    .insta-handle-name { font-family: var(--font-brand); font-size: 0.82rem; font-weight: 700; display: block; }
    .insta-handle-meta { font-size: 0.7rem; color: var(--text-muted); font-family: var(--font-brand); }
    .insta-follow-btn { display: inline-flex; align-items: center; gap: 7px; font-family: var(--font-brand); font-size: 0.72rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #fff; text-decoration: none; background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); border-radius: 8px; padding: 10px 20px; transition: opacity 0.2s, transform 0.15s; white-space: nowrap; }
    .insta-follow-btn:hover { opacity: 0.88; transform: translateY(-1px); }
    .insta-follow-btn svg { width: 14px; height: 14px; }

    .insta-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 4px; border-radius: 10px; overflow: hidden; }
    @media (max-width: 500px) { .insta-grid { grid-template-columns: repeat(2, 1fr); } }
    .insta-card { position: relative; aspect-ratio: 1; background: var(--bg-input); border: 1px solid var(--border); overflow: hidden; cursor: pointer; }
    .insta-card a { display: block; width: 100%; height: 100%; position: relative; text-decoration: none; color: inherit; }
    .insta-placeholder { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--bg-panel-alt) 0%, var(--bg-input) 100%); position: relative; overflow: hidden; }
    .insta-placeholder::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at 30% 30%, rgba(104,11,11,0.08) 0%, transparent 65%); }
    .insta-placeholder::after { content: ''; position: absolute; inset: 0; background-image: radial-gradient(circle, var(--border) 1px, transparent 1px); background-size: 18px 18px; opacity: 0.5; }
    .insta-placeholder-icon { position: relative; z-index: 1; color: var(--border); opacity: 0.6; }
    .insta-placeholder-icon svg { width: 28px; height: 28px; }
    .insta-card-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.72); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; opacity: 0; transition: opacity 0.22s ease; }
    .insta-card a:hover .insta-card-overlay, .insta-card a:focus .insta-card-overlay { opacity: 1; }
    .insta-card-overlay svg { width: 22px; height: 22px; color: #fff; }
    .insta-card-overlay-text { font-family: var(--font-brand); font-size: 0.6rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: rgba(255,255,255,0.75); }
    .insta-cta { margin-top: 20px; text-align: center; }
    .insta-cta-note { font-size: 0.75rem; color: var(--text-muted); margin-top: 10px; font-family: var(--font-brand); }

    /* ── Social cards ── */
    .social-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
    .social-card { display: flex; align-items: center; gap: 14px; padding: 16px 18px; background: var(--bg-input); border: 1px solid var(--border); border-radius: 12px; text-decoration: none; color: var(--text-primary); transition: border-color 0.2s, transform 0.15s, background 0.2s; }
    .social-card:hover { transform: translateY(-2px); background: var(--bg-panel-alt); }
    .social-card:hover .social-card-icon { opacity: 1; }
    .social-card-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; opacity: 0.85; transition: opacity 0.2s; }
    .social-card-icon svg { width: 20px; height: 20px; }
    .social-card-icon--instagram { background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); color: #fff; }
    .social-card-icon--tiktok    { background: #010101; color: #fff; }
    .social-card-icon--email     { background: var(--bg-panel-alt); border: 1px solid var(--border); color: var(--text-secondary); }
    .social-card-info { line-height: 1.3; }
    .social-card-platform { font-family: var(--font-brand); font-size: 0.72rem; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-muted); display: block; margin-bottom: 2px; }
    .social-card-handle { font-family: var(--font-brand); font-size: 0.88rem; font-weight: 600; color: var(--text-primary); }
    .social-card--instagram:hover { border-color: #cc2366; }
    .social-card--tiktok:hover    { border-color: #69c9d0; }
    .social-card--email:hover     { border-color: var(--brand); }

    /* ── Contact CTA ── */
    .contact-cta { background: #0f0f0f; border-radius: 18px; padding: 40px 32px; text-align: center; position: relative; overflow: hidden; margin-top: 64px; }
    .contact-cta::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse at top left, rgba(104,11,11,0.22) 0%, transparent 60%), radial-gradient(ellipse at bottom right, rgba(68,0,83,0.14) 0%, transparent 60%); pointer-events: none; }
    .contact-cta-eyebrow { font-family: var(--font-brand); font-size: 0.6rem; font-weight: 800; letter-spacing: 0.2em; text-transform: uppercase; color: #555; margin-bottom: 12px; }
    .contact-cta-title { font-family: var(--font-display); font-size: clamp(1.5rem, 4vw, 2.2rem); font-weight: 900; color: #f0ede8; margin-bottom: 12px; line-height: 1.15; letter-spacing: -0.02em; }
    .contact-cta-title em { font-style: italic; color: var(--brand); }
    .contact-cta-body { font-size: 0.85rem; color: #666; line-height: 1.65; max-width: 400px; margin: 0 auto 28px; }
    .contact-cta-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
    .cta-btn-primary { display: inline-flex; align-items: center; gap: 8px; font-family: var(--font-brand); font-size: 0.78rem; font-weight: 800; letter-spacing: 0.09em; text-transform: uppercase; color: #fff; text-decoration: none; background: var(--brand); border-radius: 8px; padding: 12px 24px; transition: background 0.2s, transform 0.15s; box-shadow: 0 4px 20px rgba(104,11,11,0.35); }
    .cta-btn-primary:hover { background: var(--brand-hover); transform: translateY(-2px); }
    .cta-btn-primary svg { width: 15px; height: 15px; }
    .cta-btn-secondary { display: inline-flex; align-items: center; gap: 8px; font-family: var(--font-brand); font-size: 0.78rem; font-weight: 800; letter-spacing: 0.09em; text-transform: uppercase; color: rgba(255,255,255,0.55); text-decoration: none; border: 1px solid rgba(255,255,255,0.14); border-radius: 8px; padding: 12px 24px; transition: border-color 0.2s, color 0.2s, transform 0.15s; }
    .cta-btn-secondary:hover { border-color: rgba(255,255,255,0.3); color: rgba(255,255,255,0.85); transform: translateY(-2px); }
    .cta-btn-secondary svg { width: 15px; height: 15px; }

    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition-duration: 0.01ms !important; } }
</style>
<?php $extra_head = ob_get_clean();

include __DIR__ . '/includes/header.php'; ?>

<main>
    <article class="portfolio-page">

        <!-- HÉROE -->
        <header class="portfolio-hero">
            <p class="hero-eyebrow">El trabajo</p>
            <h1 class="hero-title">Tinta sobre<br><em>piel</em></h1>
            <p class="hero-subtitle">
                Cada tatuaje cuenta una historia. Aquí puedes explorar el trabajo,
                seguir el proceso en tiempo real en Instagram y ponerte en contacto
                si tienes algo en mente.
            </p>
            <div class="hero-tags">
                <span class="hero-tag">Blackwork</span>
                <span class="hero-tag">Fine Line</span>
                <span class="hero-tag">Dark Art</span>
                <span class="hero-tag">Dotwork</span>
                <span class="hero-tag">Custom</span>
            </div>
        </header>

        <!-- INSTAGRAM FEED -->
        <section class="portfolio-section" aria-labelledby="insta-heading">

            <div class="insta-header">
                <div>
                    <p class="section-label">Feed</p>
                    <h2 class="section-heading" id="insta-heading">Instagram</h2>
                </div>
                <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener"
                   class="insta-handle" aria-label="Ver perfil de Instagram @daevidgore">
                    <div class="insta-handle-avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="insta-handle-info">
                        <span class="insta-handle-name">@daevidgore</span>
                        <span class="insta-handle-meta">Tarragona · EvilGrow Tattoo</span>
                    </div>
                </a>
                <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener"
                   class="insta-follow-btn" aria-label="Seguir en Instagram">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                    </svg>
                    Seguir
                </a>
            </div>

            <p class="section-desc">
                El portfolio vive en Instagram. Publico trabajos terminados, bocetos en proceso,
                flash disponibles y momentos del estudio. El mejor sitio para ver el estilo real
                y hacerte una idea de lo que puedo hacer por ti.
            </p>

            <?php $insta_posts = include __DIR__ . '/api/instagram-feed.php'; ?>
            <div class="insta-grid" role="list" aria-label="Publicaciones de Instagram">
            <?php if (!empty($insta_posts)): ?>
                <?php foreach ($insta_posts as $post): ?>
                <div class="insta-card" role="listitem">
                    <a href="<?= htmlspecialchars($post['permalink']) ?>" target="_blank" rel="noopener"
                       aria-label="Ver publicación en Instagram">
                        <img src="<?= htmlspecialchars($post['image_url']) ?>"
                             alt="<?= htmlspecialchars(mb_substr($post['caption'] ?? '', 0, 100)) ?>"
                             loading="lazy" decoding="async"
                             style="width:100%;height:100%;object-fit:cover;display:block;">
                        <div class="insta-card-overlay" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                                <circle cx="12" cy="12" r="4"/>
                                <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                            </svg>
                            <span class="insta-card-overlay-text">Ver en Instagram</span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="insta-placeholder" style="grid-column:1/-1;aspect-ratio:unset;padding:40px;flex-direction:column;gap:12px;">
                    <span class="insta-placeholder-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <span style="font-size:0.75rem;color:var(--text-muted);font-family:var(--font-body);">
                        El feed se cargará cuando se configure el token de acceso.<br>
                        Copia <code>data/instagram_config.example.php</code> → <code>data/instagram_config.php</code> y añade tu token.
                    </span>
                </div>
            <?php endif; ?>
            </div>

            <div class="insta-cta">
                <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener"
                   class="insta-follow-btn" style="font-size:0.75rem;padding:12px 28px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="width:16px;height:16px;">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                    </svg>
                    Ver portfolio completo en Instagram
                </a>
                <p class="insta-cta-note">@daevidgore · Tarragona</p>
            </div>

        </section>

        <!-- REDES SOCIALES -->
        <section class="portfolio-section" aria-labelledby="social-heading">
            <p class="section-label">Encuéntrame en</p>
            <h2 class="section-heading" id="social-heading">Redes sociales</h2>
            <p class="section-desc">
                Proceso en tiempo real en TikTok, el portfolio en Instagram,
                consultas por email. Elige el canal que prefieras.
            </p>
            <div class="social-grid">
                <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener"
                   class="social-card social-card--instagram" aria-label="Instagram: @daevidgore">
                    <div class="social-card-icon social-card-icon--instagram" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                        </svg>
                    </div>
                    <div class="social-card-info">
                        <span class="social-card-platform">Instagram</span>
                        <span class="social-card-handle">@daevidgore</span>
                    </div>
                </a>
                <a href="https://tiktok.com/@daevidgore" target="_blank" rel="noopener"
                   class="social-card social-card--tiktok" aria-label="TikTok: @daevidgore">
                    <div class="social-card-icon social-card-icon--tiktok" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/>
                        </svg>
                    </div>
                    <div class="social-card-info">
                        <span class="social-card-platform">TikTok</span>
                        <span class="social-card-handle">@daevidgore</span>
                    </div>
                </a>
                <a href="mailto:daevidgore@gmail.com"
                   class="social-card social-card--email" aria-label="Email: daevidgore@gmail.com">
                    <div class="social-card-icon social-card-icon--email" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="M2 7l10 7 10-7"/>
                        </svg>
                    </div>
                    <div class="social-card-info">
                        <span class="social-card-platform">Email</span>
                        <span class="social-card-handle">daevidgore@gmail.com</span>
                    </div>
                </a>
            </div>
        </section>

        <!-- CTA CONTACTO -->
        <div class="contact-cta" role="complementary" aria-labelledby="contact-cta-title">
            <p class="contact-cta-eyebrow">¿Tienes algo en mente?</p>
            <h2 class="contact-cta-title" id="contact-cta-title">Hablemos de<br>tu próximo <em>tatuaje</em></h2>
            <p class="contact-cta-body">
                Trabajo por cita previa en Tarragona. Si tienes una idea —
                por muy vaga o concreta que sea — escríbeme.
                Juntos le damos forma antes de que la aguja toque la piel.
            </p>
            <div class="contact-cta-actions">
                <a href="mailto:daevidgore@gmail.com" class="cta-btn-primary" aria-label="Enviar email para pedir cita">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <path d="M2 7l10 7 10-7"/>
                    </svg>
                    Pedir cita
                </a>
                <a href="https://instagram.com/daevidgore" target="_blank" rel="noopener"
                   class="cta-btn-secondary" aria-label="Contactar por Instagram DM">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <circle cx="12" cy="12" r="4"/>
                        <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/>
                    </svg>
                    DM en Instagram
                </a>
            </div>
        </div>

    </article>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
