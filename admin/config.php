<?php
/**
 * Admin config — daevidgore linktree
 *
 * Para cambiar la contraseña, ejecuta en terminal:
 *   php -r "echo password_hash('tu-nueva-contraseña', PASSWORD_DEFAULT);"
 * y reemplaza el valor de ADMIN_PASSWORD_HASH.
 *
 * Contraseña por defecto: daevidgore
 */

define('ADMIN_PASSWORD_HASH', '$2y$10$DzuSeIpvbVxgMNMJqOFhCeiBBYutomqMA2XSn.HF/s5d9E1SVOOd.');
define('SESSION_NAME', 'dg_admin_sess');
define('LINKS_JSON',   __DIR__ . '/../links.json');
