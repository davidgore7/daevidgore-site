<?php
$cfg = json_decode(file_get_contents(__DIR__ . '/links.json'), true);
$profile = $cfg['profile'];
$social  = $cfg['social']  ?? [];
$links   = array_filter($cfg['links'] ?? [], fn($l) => $l['visible'] ?? true);
$ga_id   = $cfg['ga_id']   ?? '';

function icon(string $type): string {
    return match($type) {
        'booking' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/><path d="M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01"/></svg>',
        'calculator' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><rect x="7" y="6" width="10" height="3" rx="1"/><circle cx="8" cy="13" r="0.8" fill="currentColor" stroke="none"/><circle cx="12" cy="13" r="0.8" fill="currentColor" stroke="none"/><circle cx="16" cy="13" r="0.8" fill="currentColor" stroke="none"/><circle cx="8" cy="17" r="0.8" fill="currentColor" stroke="none"/><circle cx="12" cy="17" r="0.8" fill="currentColor" stroke="none"/><circle cx="16" cy="17" r="0.8" fill="currentColor" stroke="none"/></svg>',
        'blackbook' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/><path d="M8 7h8M8 11h6"/></svg>',
        'portfolio' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',
        'email' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/></svg>',
        default   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>',
    };
}

function social_icon(string $platform): string {
    return match($platform) {
        'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"/></svg>',
        'tiktok'    => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.34 6.34 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.76a4.85 4.85 0 01-1.01-.07z"/></svg>',
        default     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>',
    };
}
?><!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($profile['handle']) ?> — Links</title>
<meta name="description" content="Links de <?= htmlspecialchars($profile['handle']) ?> — <?= htmlspecialchars($profile['tagline']) ?>">
<meta name="robots" content="noindex">
<meta property="og:type"        content="profile">
<meta property="og:title"       content="<?= htmlspecialchars($profile['handle']) ?> — Links">
<meta property="og:description" content="<?= htmlspecialchars($profile['tagline']) ?>">
<?php if (!empty($profile['avatar'])): ?>
<meta property="og:image" content="<?= htmlspecialchars($profile['avatar']) ?>">
<?php endif; ?>
<style>
html { background: #111010; color-scheme: dark; }
html[data-theme="light"] { background: #eaeaea; color-scheme: light; }

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --font-display: 'Playfair Display', Georgia, serif;
    --font-ui:      'DM Sans', system-ui, sans-serif;
    --transition:   0.18s ease;
    --radius-md:    10px;
    --radius-lg:    16px;
    --radius-xl:    999px;
}

[data-theme="dark"] {
    --bg:          #111010;
    --bg-card:     #191716;
    --bg-card-hov: #1f1d1c;
    --border:      #2e2b2a;
    --border-hov:  #c94444;
    --brand:       #c94444;
    --text-primary:#f0ece8;
    --text-muted:  #7a726c;
    --text-sub:    #a09890;
}

[data-theme="light"] {
    --bg:          #eaeaea;
    --bg-card:     #f5f5f5;
    --bg-card-hov: #efefef;
    --border:      #d8d4d0;
    --border-hov:  #9e0000;
    --brand:       #9e0000;
    --text-primary:#1a1816;
    --text-muted:  #888480;
    --text-sub:    #555555;
}

body {
    font-family: var(--font-ui);
    background: var(--bg);
    color: var(--text-primary);
    min-height: 100dvh;
    display: flex;
    flex-direction: column;
}

/* ── Header ─────────────────────────────────────────────────────────────── */
.lk-header {
    display: flex;
    justify-content: flex-end;
    padding: 14px 20px;
}

.theme-toggle {
    background: none;
    border: 1px solid var(--border);
    border-radius: var(--radius-xl);
    padding: 6px 10px;
    cursor: pointer;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 4px;
    transition: border-color var(--transition), color var(--transition);
}

.theme-toggle:hover { border-color: var(--brand); color: var(--brand); }
.theme-toggle svg { width: 15px; height: 15px; }

[data-theme="dark"]  .icon-sun  { display: block; }
[data-theme="dark"]  .icon-moon { display: none;  }
[data-theme="light"] .icon-sun  { display: none;  }
[data-theme="light"] .icon-moon { display: block; }

/* ── Main ────────────────────────────────────────────────────────────────── */
.lk-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 32px 20px 60px;
    width: 100%;
}

.lk-inner {
    width: 100%;
    max-width: 460px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

/* ── Profile ─────────────────────────────────────────────────────────────── */
.lk-profile {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
    margin-bottom: 28px;
}

.lk-avatar-wrap { position: relative; width: 88px; height: 88px; }

.lk-avatar {
    width: 88px; height: 88px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--border);
    display: block;
}

.lk-avatar-ring {
    position: absolute; inset: -4px;
    border-radius: 50%;
    border: 2px solid var(--brand);
    opacity: 0.6;
    pointer-events: none;
}

.lk-handle {
    font-family: var(--font-display);
    font-size: clamp(1.4rem, 5vw, 1.75rem);
    font-weight: 700;
    color: var(--text-primary);
    letter-spacing: -0.01em;
}

.lk-tagline {
    font-size: 0.8rem;
    color: var(--text-muted);
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-top: -8px;
}

.lk-social-icons { display: flex; gap: 10px; margin-top: 2px; }

.lk-social-btn {
    width: 36px; height: 36px;
    border-radius: 50%;
    border: 1px solid var(--border);
    background: var(--bg-card);
    color: var(--text-muted);
    display: flex; align-items: center; justify-content: center;
    text-decoration: none;
    transition: background var(--transition), border-color var(--transition), color var(--transition), transform var(--transition);
    -webkit-tap-highlight-color: transparent;
}

.lk-social-btn:hover {
    background: var(--bg-card-hov);
    border-color: var(--border-hov);
    color: var(--brand);
    transform: translateY(-2px);
}

.lk-social-btn:active { transform: scale(0.93); }
.lk-social-btn svg { width: 16px; height: 16px; }

/* ── Cards ───────────────────────────────────────────────────────────────── */
.lk-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 20px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    text-decoration: none;
    color: var(--text-primary);
    transition: background var(--transition), border-color var(--transition), transform var(--transition), box-shadow var(--transition);
    position: relative;
    overflow: hidden;
    -webkit-tap-highlight-color: transparent;
}

.lk-card::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 60% 80% at 0% 50%, rgba(158,0,0,0.06), transparent);
    opacity: 0;
    transition: opacity var(--transition);
    pointer-events: none;
}

.lk-card:hover {
    background: var(--bg-card-hov);
    border-color: var(--border-hov);
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(0,0,0,0.15);
}

.lk-card:hover::before { opacity: 1; }
.lk-card:active { transform: translateY(0) scale(0.985); box-shadow: none; }

.lk-card-icon {
    width: 38px; height: 38px;
    border-radius: var(--radius-md);
    background: var(--bg-card-hov);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    color: var(--text-sub);
    transition: color var(--transition), border-color var(--transition), background var(--transition);
}

.lk-card:hover .lk-card-icon { color: var(--brand); border-color: var(--border-hov); }
.lk-card-icon svg { width: 18px; height: 18px; }

.lk-card-body { flex: 1; min-width: 0; }

.lk-card-label { font-weight: 700; font-size: 0.9rem; letter-spacing: 0.01em; line-height: 1.2; }

.lk-card-sub { font-size: 0.73rem; color: var(--text-muted); margin-top: 2px; font-weight: 500; }

.lk-card-arrow {
    color: var(--text-muted);
    flex-shrink: 0;
    transition: color var(--transition), transform var(--transition);
}

.lk-card:hover .lk-card-arrow { color: var(--brand); transform: translateX(3px); }

/* ── Accent card ─────────────────────────────────────────────────────────── */
.lk-card--accent {
    border-color: rgba(158,0,0,0.35);
    background: linear-gradient(135deg, var(--bg-card) 70%, rgba(158,0,0,0.04));
}

[data-theme="dark"] .lk-card--accent {
    border-color: rgba(201,68,68,0.3);
    background: linear-gradient(135deg, var(--bg-card) 70%, rgba(201,68,68,0.05));
}

.lk-card--accent .lk-card-icon {
    background: rgba(158,0,0,0.1);
    border-color: rgba(158,0,0,0.25);
    color: var(--brand);
}

[data-theme="dark"] .lk-card--accent .lk-card-icon {
    background: rgba(201,68,68,0.1);
    border-color: rgba(201,68,68,0.2);
}

.lk-card--accent .lk-card-label { color: var(--brand); }
.lk-card--accent:hover { border-color: var(--border-hov); box-shadow: 0 6px 28px rgba(158,0,0,0.15); }

/* ── Divider ─────────────────────────────────────────────────────────────── */
.lk-divider {
    height: 1px;
    background: linear-gradient(to right, transparent, var(--border), transparent);
    margin: 8px 0;
}

/* ── Footer ──────────────────────────────────────────────────────────────── */
.lk-footer {
    text-align: center;
    padding: 0 20px 32px;
    font-size: 0.7rem;
    color: var(--text-muted);
}

@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after { transition-duration: 0.01ms !important; }
}
</style>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<?php if ($ga_id): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= htmlspecialchars($ga_id) ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', <?= json_encode($ga_id) ?>, { page_title: 'Links', page_location: location.href });
</script>
<?php endif; ?>
<script>
(function(){
    var s = localStorage.getItem('tattoo-theme');
    var sys = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', s || sys);
})();
</script>
</head>
<body>

<header class="lk-header">
    <button class="theme-toggle" id="theme-toggle" aria-label="Cambiar tema">
        <svg class="icon-sun" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="3.5" stroke="currentColor" stroke-width="1.5"/><path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.22 4.22l1.42 1.42M14.36 14.36l1.42 1.42M14.36 5.64l-1.42 1.42M5.64 14.36l-1.42 1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
        <svg class="icon-moon" viewBox="0 0 20 20" fill="none"><path d="M17.5 11.5A7.5 7.5 0 018.5 2.5a7.5 7.5 0 100 15 7.5 7.5 0 009-6z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    </button>
</header>

<main class="lk-main" id="main">
    <div class="lk-inner">

        <!-- Profile -->
        <div class="lk-profile">
            <div class="lk-avatar-wrap">
                <img src="<?= htmlspecialchars($profile['avatar']) ?>" alt="Foto de <?= htmlspecialchars($profile['handle']) ?>" class="lk-avatar" width="88" height="88">
                <div class="lk-avatar-ring" aria-hidden="true"></div>
            </div>
            <h1 class="lk-handle"><?= htmlspecialchars($profile['handle']) ?></h1>
            <p class="lk-tagline"><?= htmlspecialchars($profile['tagline']) ?></p>
            <?php if ($social): ?>
            <div class="lk-social-icons" role="list">
                <?php foreach ($social as $s): ?>
                <a href="<?= htmlspecialchars($s['url']) ?>"
                   target="_blank" rel="noopener"
                   class="lk-social-btn"
                   aria-label="<?= htmlspecialchars($s['label'] ?? $s['platform']) ?>"
                   role="listitem"
                   <?php if ($ga_id): ?>onclick="gtag('event','social_click',{destination:<?= json_encode($s['platform']) ?>,location:'links_icon'})"<?php endif; ?>>
                    <?= social_icon($s['platform']) ?>
                </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Link cards -->
        <?php
        $prev_accent = null;
        foreach ($links as $link):
            $is_accent = !empty($link['accent']);
            // Add divider when switching from accent→normal
            if ($prev_accent === true && !$is_accent):
        ?>
        <div class="lk-divider" aria-hidden="true"></div>
        <?php
            endif;
            $prev_accent = $is_accent;
            $card_class  = 'lk-card' . ($is_accent ? ' lk-card--accent' : '');
            $ga_event    = htmlspecialchars($link['id'] ?? $link['type'] ?? 'link');
        ?>
        <a href="<?= htmlspecialchars($link['url']) ?>"
           class="<?= $card_class ?>"
           <?php if (!str_starts_with($link['url'], 'mailto:')): ?>target="_blank" rel="noopener"<?php endif; ?>
           aria-label="<?= htmlspecialchars($link['label']) ?>"
           <?php if ($ga_id): ?>onclick="gtag('event','link_click',{link_id:<?= json_encode($link['id'] ?? '') ?>,location:'links_card'})"<?php endif; ?>>
            <div class="lk-card-icon" aria-hidden="true">
                <?= icon($link['type'] ?? 'link') ?>
            </div>
            <div class="lk-card-body">
                <div class="lk-card-label"><?= htmlspecialchars($link['label']) ?></div>
                <?php if (!empty($link['sub'])): ?>
                <div class="lk-card-sub"><?= htmlspecialchars($link['sub']) ?></div>
                <?php endif; ?>
            </div>
            <svg class="lk-card-arrow" viewBox="0 0 16 16" fill="none" width="14" height="14" aria-hidden="true">
                <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
        <?php endforeach; ?>

    </div>
</main>

<footer class="lk-footer">
    &copy; <?= date('Y') ?> <?= htmlspecialchars($profile['handle']) ?>
</footer>

<script>
(function(){
    var btn = document.getElementById('theme-toggle');
    if (!btn) return;
    btn.addEventListener('click', function(){
        var next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('tattoo-theme', next);
    });
})();
</script>

</body>
</html>
