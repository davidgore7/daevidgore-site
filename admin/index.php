<?php
require __DIR__ . '/config.php';

session_name(SESSION_NAME);
session_start();

$error   = '';
$success = '';

// ── Logout ────────────────────────────────────────────────────────────────
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// ── Login ─────────────────────────────────────────────────────────────────
if (!isset($_SESSION['auth'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
        if (password_verify($_POST['password'], ADMIN_PASSWORD_HASH)) {
            session_regenerate_id(true);
            $_SESSION['auth'] = true;
            header('Location: index.php');
            exit;
        }
        $error = 'Contraseña incorrecta.';
    }
    // Show login form
    ?><!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — @daevidgore</title>
<meta name="robots" content="noindex, nofollow">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{background:#111010;color-scheme:dark}
body{font-family:system-ui,sans-serif;background:#111010;color:#f0ece8;min-height:100dvh;display:flex;align-items:center;justify-content:center;padding:20px}
.login-box{width:100%;max-width:360px;background:#191716;border:1px solid #2e2b2a;border-radius:16px;padding:40px 32px}
h1{font-size:1.1rem;font-weight:700;margin-bottom:4px}
.sub{font-size:0.8rem;color:#7a726c;margin-bottom:28px}
label{display:block;font-size:0.78rem;font-weight:600;color:#a09890;margin-bottom:6px;letter-spacing:.04em;text-transform:uppercase}
input[type=password]{width:100%;padding:10px 14px;background:#111010;border:1px solid #2e2b2a;border-radius:8px;color:#f0ece8;font-size:0.9rem;outline:none;transition:border-color .18s}
input[type=password]:focus{border-color:#c94444}
button[type=submit]{width:100%;margin-top:16px;padding:11px;background:#c94444;border:none;border-radius:8px;color:#fff;font-size:0.9rem;font-weight:700;cursor:pointer;transition:background .18s}
button[type=submit]:hover{background:#a83535}
.error{margin-top:14px;font-size:0.8rem;color:#c94444;text-align:center}
</style>
</head>
<body>
<div class="login-box">
    <h1>Admin · @daevidgore</h1>
    <p class="sub">Acceso restringido</p>
    <form method="POST">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" autofocus autocomplete="current-password">
        <button type="submit">Entrar</button>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    </form>
</div>
</body>
</html>
    <?php
    exit;
}

// ── Authenticated: handle save ────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw  = $_POST['links_json'] ?? '';
    $data = json_decode($raw, true);
    if ($data === null) {
        $error = 'JSON inválido: ' . json_last_error_msg();
    } else {
        $written = file_put_contents(LINKS_JSON, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        if ($written === false) {
            $error = 'Error al guardar el archivo. Verifica permisos en links.json.';
        } else {
            $success = 'Guardado correctamente.';
        }
    }
}

// ── Load current JSON ─────────────────────────────────────────────────────
$raw_json = file_get_contents(LINKS_JSON);
$cfg      = json_decode($raw_json, true) ?? [];

// Apply any in-memory changes (after a failed save, show posted content)
if ($error && isset($_POST['links_json'])) {
    $raw_json = $_POST['links_json'];
    $cfg      = json_decode($raw_json, true) ?? $cfg;
}

$profile = $cfg['profile'] ?? [];
$social  = $cfg['social']  ?? [];
$links   = $cfg['links']   ?? [];
$ga_id   = $cfg['ga_id']   ?? '';

$LINK_TYPES = ['booking', 'calculator', 'blackbook', 'portfolio', 'email', 'link'];
?><!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — @daevidgore</title>
<meta name="robots" content="noindex, nofollow">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{background:#111010;color-scheme:dark}
body{font-family:system-ui,sans-serif;background:#0e0d0c;color:#f0ece8;min-height:100dvh;padding:0 0 80px}

/* ── Header ── */
.adm-header{display:flex;align-items:center;justify-content:space-between;padding:16px 24px;background:#191716;border-bottom:1px solid #2e2b2a;position:sticky;top:0;z-index:10}
.adm-title{font-size:1rem;font-weight:700}
.adm-title span{color:#7a726c;font-weight:400}
.btn-logout{background:none;border:1px solid #2e2b2a;border-radius:6px;padding:5px 12px;color:#7a726c;font-size:0.8rem;cursor:pointer;text-decoration:none;transition:border-color .18s,color .18s}
.btn-logout:hover{border-color:#c94444;color:#c94444}

/* ── Layout ── */
.adm-wrap{max-width:860px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px}

/* ── Alerts ── */
.alert{padding:12px 16px;border-radius:8px;font-size:0.85rem;font-weight:500}
.alert-success{background:rgba(68,180,100,0.12);border:1px solid rgba(68,180,100,0.3);color:#6ecf8a}
.alert-error{background:rgba(201,68,68,0.12);border:1px solid rgba(201,68,68,0.3);color:#e07070}

/* ── Sections ── */
.section{background:#191716;border:1px solid #2e2b2a;border-radius:14px;overflow:hidden}
.section-head{padding:16px 20px;border-bottom:1px solid #2e2b2a;display:flex;align-items:center;justify-content:space-between}
.section-head h2{font-size:0.85rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#a09890}
.section-body{padding:20px}

/* ── Form fields ── */
.field{margin-bottom:16px}
.field:last-child{margin-bottom:0}
label.field-label{display:block;font-size:0.75rem;font-weight:600;color:#7a726c;letter-spacing:.04em;text-transform:uppercase;margin-bottom:5px}
input[type=text],input[type=url],select,textarea{width:100%;padding:9px 12px;background:#111010;border:1px solid #2e2b2a;border-radius:8px;color:#f0ece8;font-size:0.88rem;font-family:inherit;outline:none;transition:border-color .18s}
input[type=text]:focus,input[type=url]:focus,select:focus,textarea:focus{border-color:#c94444}
select{cursor:pointer}
textarea{min-height:140px;resize:vertical;font-family:'Fira Code',monospace;font-size:0.8rem;line-height:1.5}
.field-hint{font-size:0.72rem;color:#7a726c;margin-top:5px}

/* ── Grid ── */
.grid-2{display:grid;grid-template-columns:1fr 1fr;gap:16px}
@media(max-width:540px){.grid-2{grid-template-columns:1fr}}

/* ── Toggle ── */
.toggle-row{display:flex;align-items:center;gap:10px;cursor:pointer;user-select:none}
.toggle-row input[type=checkbox]{width:16px;height:16px;accent-color:#c94444;cursor:pointer}
.toggle-label{font-size:0.85rem;color:#a09890}

/* ── Link cards list ── */
.link-list{display:flex;flex-direction:column;gap:10px}
.link-item{background:#111010;border:1px solid #2e2b2a;border-radius:10px;padding:14px 16px;cursor:grab;position:relative}
.link-item:active{cursor:grabbing}
.link-item.is-dragging{opacity:.5;border-style:dashed}
.link-item.drag-over{border-color:#c94444}
.link-item-head{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.drag-handle{color:#3a3633;flex-shrink:0;cursor:grab}
.drag-handle svg{width:16px;height:16px;display:block}
.link-item-title{font-size:0.82rem;font-weight:700;flex:1;color:#a09890}
.btn-remove{background:none;border:none;color:#3a3633;cursor:pointer;padding:2px;transition:color .18s;line-height:0}
.btn-remove:hover{color:#c94444}
.btn-remove svg{width:16px;height:16px}
.link-item-fields{display:grid;grid-template-columns:1fr 1fr;gap:10px}
@media(max-width:600px){.link-item-fields{grid-template-columns:1fr}}
.link-item-bottom{margin-top:10px;display:flex;gap:20px;flex-wrap:wrap}

/* ── Add button ── */
.btn-add{width:100%;padding:10px;background:none;border:1px dashed #2e2b2a;border-radius:8px;color:#7a726c;font-size:0.83rem;cursor:pointer;transition:border-color .18s,color .18s;margin-top:8px}
.btn-add:hover{border-color:#c94444;color:#c94444}

/* ── Save bar ── */
.save-bar{position:fixed;bottom:0;left:0;right:0;background:#191716;border-top:1px solid #2e2b2a;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;gap:12px;z-index:20}
.save-bar p{font-size:0.8rem;color:#7a726c}
.btn-save{padding:10px 28px;background:#c94444;border:none;border-radius:8px;color:#fff;font-size:0.9rem;font-weight:700;cursor:pointer;transition:background .18s}
.btn-save:hover{background:#a83535}

/* ── Tabs ── */
.tabs{display:flex;gap:4px;margin-bottom:0}
.tab{padding:6px 14px;background:none;border:1px solid #2e2b2a;border-radius:6px;color:#7a726c;font-size:0.78rem;font-weight:600;cursor:pointer;transition:all .18s}
.tab.active,.tab:hover{border-color:#c94444;color:#c94444}
.tab-panel{display:none}
.tab-panel.active{display:block}
</style>
</head>
<body>

<header class="adm-header">
    <div class="adm-title">Admin <span>· @daevidgore</span></div>
    <a href="?logout" class="btn-logout">Cerrar sesión</a>
</header>

<form method="POST" id="main-form">
<input type="hidden" name="links_json" id="links_json_input">

<div class="adm-wrap">

    <?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Perfil -->
    <div class="section">
        <div class="section-head"><h2>Perfil</h2></div>
        <div class="section-body">
            <div class="grid-2">
                <div class="field">
                    <label class="field-label">Handle</label>
                    <input type="text" id="p_handle" value="<?= htmlspecialchars($profile['handle'] ?? '') ?>" placeholder="@daevidgore">
                </div>
                <div class="field">
                    <label class="field-label">Tagline</label>
                    <input type="text" id="p_tagline" value="<?= htmlspecialchars($profile['tagline'] ?? '') ?>" placeholder="Tatuador · Developer">
                </div>
            </div>
            <div class="field">
                <label class="field-label">Avatar (ruta o URL)</label>
                <input type="text" id="p_avatar" value="<?= htmlspecialchars($profile['avatar'] ?? '') ?>" placeholder="assets/img/profile.png">
                <p class="field-hint">Ruta relativa desde la raíz del proyecto, o URL absoluta.</p>
            </div>
            <div class="field">
                <label class="field-label">Email de contacto</label>
                <input type="text" id="p_email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" placeholder="daevidgore@gmail.com">
            </div>
            <div class="field">
                <label class="field-label">Google Analytics ID</label>
                <input type="text" id="ga_id_field" value="<?= htmlspecialchars($ga_id) ?>" placeholder="G-XXXXXXXXXX">
            </div>
        </div>
    </div>

    <!-- Redes sociales -->
    <div class="section">
        <div class="section-head"><h2>Redes sociales (iconos)</h2></div>
        <div class="section-body" id="social-list">
            <?php foreach ($social as $i => $s): ?>
            <div class="field social-item" data-index="<?= $i ?>">
                <div class="grid-2">
                    <div>
                        <label class="field-label">Plataforma</label>
                        <select class="soc-platform">
                            <?php foreach (['instagram','tiktok','twitter','youtube','linkedin','link'] as $p): ?>
                            <option value="<?= $p ?>" <?= ($s['platform'] ?? '') === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="field-label">URL</label>
                        <input type="url" class="soc-url" value="<?= htmlspecialchars($s['url'] ?? '') ?>">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="section-body" style="padding-top:0">
            <button type="button" class="btn-add" id="add-social">+ Añadir red social</button>
        </div>
    </div>

    <!-- Links -->
    <div class="section">
        <div class="section-head"><h2>Links (tarjetas)</h2>
            <span style="font-size:0.73rem;color:#7a726c">Arrastra para reordenar</span>
        </div>
        <div class="section-body">
            <div class="link-list" id="link-list">
                <?php foreach ($links as $i => $lk): ?>
                <div class="link-item" draggable="true" data-index="<?= $i ?>">
                    <div class="link-item-head">
                        <span class="drag-handle" aria-hidden="true"><svg viewBox="0 0 20 20" fill="currentColor"><circle cx="7" cy="5" r="1.5"/><circle cx="13" cy="5" r="1.5"/><circle cx="7" cy="10" r="1.5"/><circle cx="13" cy="10" r="1.5"/><circle cx="7" cy="15" r="1.5"/><circle cx="13" cy="15" r="1.5"/></svg></span>
                        <span class="link-item-title"><?= htmlspecialchars($lk['label'] ?? 'Link') ?></span>
                        <button type="button" class="btn-remove" aria-label="Eliminar">
                            <svg viewBox="0 0 20 20" fill="none"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </button>
                    </div>
                    <div class="link-item-fields">
                        <div class="field">
                            <label class="field-label">Título</label>
                            <input type="text" class="lk-label" value="<?= htmlspecialchars($lk['label'] ?? '') ?>">
                        </div>
                        <div class="field">
                            <label class="field-label">Subtítulo</label>
                            <input type="text" class="lk-sub" value="<?= htmlspecialchars($lk['sub'] ?? '') ?>">
                        </div>
                        <div class="field">
                            <label class="field-label">URL</label>
                            <input type="text" class="lk-url" value="<?= htmlspecialchars($lk['url'] ?? '') ?>">
                        </div>
                        <div class="field">
                            <label class="field-label">Tipo (icono)</label>
                            <select class="lk-type">
                                <?php foreach ($LINK_TYPES as $t): ?>
                                <option value="<?= $t ?>" <?= ($lk['type'] ?? 'link') === $t ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="link-item-bottom">
                        <label class="toggle-row">
                            <input type="checkbox" class="lk-accent" <?= !empty($lk['accent']) ? 'checked' : '' ?>>
                            <span class="toggle-label">Destacado (acento rojo)</span>
                        </label>
                        <label class="toggle-row">
                            <input type="checkbox" class="lk-visible" <?= ($lk['visible'] ?? true) ? 'checked' : '' ?>>
                            <span class="toggle-label">Visible</span>
                        </label>
                    </div>
                    <input type="hidden" class="lk-id" value="<?= htmlspecialchars($lk['id'] ?? '') ?>">
                </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="btn-add" id="add-link">+ Añadir link</button>
        </div>
    </div>

    <!-- Preview link -->
    <div style="text-align:center;font-size:0.8rem;color:#7a726c">
        <a href="../index.php" target="_blank" style="color:#c94444;text-decoration:none">Ver linktree →</a>
    </div>

</div><!-- /adm-wrap -->

<div class="save-bar">
    <p>Los cambios se guardan en <code>links.json</code></p>
    <button type="submit" class="btn-save">Guardar cambios</button>
</div>

</form>

<script>
// ── Build JSON from form and submit ──────────────────────────────────────
document.getElementById('main-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var data = collectData();
    document.getElementById('links_json_input').value = JSON.stringify(data, null, 2);
    this.submit();
});

function collectData() {
    var profile = {
        handle:  val('p_handle'),
        tagline: val('p_tagline'),
        avatar:  val('p_avatar'),
        email:   val('p_email')
    };

    var social = [];
    document.querySelectorAll('#social-list .social-item').forEach(function(el) {
        var platform = el.querySelector('.soc-platform').value;
        var url      = el.querySelector('.soc-url').value.trim();
        if (url) social.push({ platform: platform, url: url, label: capitalize(platform) });
    });

    var links = [];
    document.querySelectorAll('#link-list .link-item').forEach(function(el) {
        links.push({
            id:      el.querySelector('.lk-id').value || slugify(el.querySelector('.lk-label').value),
            type:    el.querySelector('.lk-type').value,
            label:   el.querySelector('.lk-label').value,
            sub:     el.querySelector('.lk-sub').value,
            url:     el.querySelector('.lk-url').value,
            accent:  el.querySelector('.lk-accent').checked,
            visible: el.querySelector('.lk-visible').checked
        });
    });

    return { profile: profile, ga_id: val('ga_id_field'), social: social, links: links };
}

function val(id) { return document.getElementById(id).value.trim(); }
function capitalize(s) { return s.charAt(0).toUpperCase() + s.slice(1); }
function slugify(s) { return s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, ''); }

// ── Add link ──────────────────────────────────────────────────────────────
document.getElementById('add-link').addEventListener('click', function() {
    var types = <?= json_encode($LINK_TYPES) ?>;
    var opts  = types.map(t => `<option value="${t}">${t}</option>`).join('');
    var item  = document.createElement('div');
    item.className   = 'link-item';
    item.draggable   = true;
    item.innerHTML   = `
        <div class="link-item-head">
            <span class="drag-handle" aria-hidden="true"><svg viewBox="0 0 20 20" fill="currentColor"><circle cx="7" cy="5" r="1.5"/><circle cx="13" cy="5" r="1.5"/><circle cx="7" cy="10" r="1.5"/><circle cx="13" cy="10" r="1.5"/><circle cx="7" cy="15" r="1.5"/><circle cx="13" cy="15" r="1.5"/></svg></span>
            <span class="link-item-title">Nuevo link</span>
            <button type="button" class="btn-remove" aria-label="Eliminar">
                <svg viewBox="0 0 20 20" fill="none"><path d="M5 5l10 10M15 5L5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            </button>
        </div>
        <div class="link-item-fields">
            <div class="field"><label class="field-label">Título</label><input type="text" class="lk-label" value=""></div>
            <div class="field"><label class="field-label">Subtítulo</label><input type="text" class="lk-sub" value=""></div>
            <div class="field"><label class="field-label">URL</label><input type="text" class="lk-url" value=""></div>
            <div class="field"><label class="field-label">Tipo (icono)</label><select class="lk-type">${opts}</select></div>
        </div>
        <div class="link-item-bottom">
            <label class="toggle-row"><input type="checkbox" class="lk-accent"><span class="toggle-label">Destacado (acento rojo)</span></label>
            <label class="toggle-row"><input type="checkbox" class="lk-visible" checked><span class="toggle-label">Visible</span></label>
        </div>
        <input type="hidden" class="lk-id" value="">`;
    bindItem(item);
    document.getElementById('link-list').appendChild(item);
    item.querySelector('.lk-label').focus();
});

// ── Add social ────────────────────────────────────────────────────────────
document.getElementById('add-social').addEventListener('click', function() {
    var platforms = ['instagram','tiktok','twitter','youtube','linkedin','link'];
    var opts = platforms.map(p => `<option value="${p}">${capitalize(p)}</option>`).join('');
    var idx  = document.querySelectorAll('#social-list .social-item').length;
    var el   = document.createElement('div');
    el.className   = 'field social-item';
    el.dataset.index = idx;
    el.innerHTML   = `<div class="grid-2">
        <div><label class="field-label">Plataforma</label><select class="soc-platform">${opts}</select></div>
        <div><label class="field-label">URL</label><input type="url" class="soc-url" placeholder="https://"></div>
    </div>`;
    document.getElementById('social-list').appendChild(el);
});

// ── Remove link ───────────────────────────────────────────────────────────
function bindItem(item) {
    item.querySelector('.btn-remove').addEventListener('click', function() {
        item.remove();
    });
    // Update title preview
    item.querySelector('.lk-label').addEventListener('input', function() {
        item.querySelector('.link-item-title').textContent = this.value || 'Link';
    });
    // Drag events
    item.addEventListener('dragstart', onDragStart);
    item.addEventListener('dragover',  onDragOver);
    item.addEventListener('dragleave', onDragLeave);
    item.addEventListener('drop',      onDrop);
    item.addEventListener('dragend',   onDragEnd);
}

document.querySelectorAll('.link-item').forEach(bindItem);
document.querySelectorAll('.btn-remove').forEach(function(btn) {
    btn.addEventListener('click', function() { btn.closest('.link-item').remove(); });
});

// ── Drag & drop reorder ───────────────────────────────────────────────────
var dragSrc = null;

function onDragStart(e) {
    dragSrc = this;
    this.classList.add('is-dragging');
    e.dataTransfer.effectAllowed = 'move';
}
function onDragOver(e) {
    if (dragSrc === this) return;
    e.preventDefault();
    e.dataTransfer.dropEffect = 'move';
    this.classList.add('drag-over');
}
function onDragLeave() { this.classList.remove('drag-over'); }
function onDrop(e) {
    e.stopPropagation();
    if (dragSrc === this) return;
    var list = document.getElementById('link-list');
    var items = Array.from(list.querySelectorAll('.link-item'));
    var srcIdx  = items.indexOf(dragSrc);
    var destIdx = items.indexOf(this);
    if (srcIdx < destIdx) {
        list.insertBefore(dragSrc, this.nextSibling);
    } else {
        list.insertBefore(dragSrc, this);
    }
    this.classList.remove('drag-over');
}
function onDragEnd() {
    this.classList.remove('is-dragging');
    document.querySelectorAll('.link-item').forEach(function(el) {
        el.classList.remove('drag-over');
    });
}

function capitalize(s) { return s.charAt(0).toUpperCase() + s.slice(1); }
</script>
</body>
</html>
