Cómo funciona:

daevidgore/index.php — página pública, CSS inline, sin dependencias externas. Para añadir/quitar links: edita links.json y ya.
daevidgore/admin/index.php — panel de admin con login por contraseña. Permite editar perfil, iconos sociales y tarjetas (con drag&drop para reordenar). Guarda directamente en links.json.
Contraseña por defecto: daevidgore

Para cambiarla, en terminal:


php -r "echo password_hash('nueva-contraseña', PASSWORD_DEFAULT);"
Y pega el resultado en admin/config.php → ADMIN_PASSWORD_HASH.

Pendiente del TODO: configurar el vhost calculator.evilgrow.com (eso es infra de servidor, no código).



Para activar el feed de Instagram en producción:


cp data/instagram_config.example.php data/instagram_config.php
# Editar instagram_config.php y pegar el token
chmod 664 data/instagram_cache.json  # cuando se cree automáticamente
También necesitas añadir en el Nginx config de daevidgore.com la regla para bloquear el acceso directo a data/:


location ^~ /data/ { deny all; return 404; }