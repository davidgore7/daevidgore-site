<?php
/**
 * instagram-feed.php — daevidgore.com
 * Obtiene las últimas publicaciones de Instagram via Basic Display API.
 *
 * Configuración: crear data/instagram_config.php con el access token
 * (ver data/instagram_config.example.php para el formato)
 */

define('IG_CONFIG_FILE',     __DIR__ . '/../data/instagram_config.php');
define('IG_CACHE_FILE',      __DIR__ . '/../data/instagram_cache.json');
define('CACHE_TTL',          3600);
define('TOKEN_REFRESH_DAYS', 10);
define('IG_POSTS_LIMIT',     9);
define('IG_API_MEDIA',       'https://graph.instagram.com/me/media');
define('IG_API_REFRESH',     'https://graph.instagram.com/refresh_access_token');

if (!file_exists(IG_CONFIG_FILE)) {
    return [];
}
require_once IG_CONFIG_FILE;
if (!defined('INSTAGRAM_TOKEN') || INSTAGRAM_TOKEN === 'PEGAR_TOKEN_AQUI') {
    return [];
}

$ctx = stream_context_create([
    'http' => ['timeout' => 6, 'ignore_errors' => true, 'user_agent' => 'daevidgore/1.0'],
]);

if (file_exists(IG_CACHE_FILE)) {
    $cache = json_decode(file_get_contents(IG_CACHE_FILE), true);
    if (isset($cache['timestamp'], $cache['posts']) && (time() - $cache['timestamp']) < CACHE_TTL) {
        if (isset($cache['token_expires']) && ($cache['token_expires'] - time()) < (TOKEN_REFRESH_DAYS * 86400)) {
            igRefreshToken(INSTAGRAM_TOKEN, $ctx, $cache);
        }
        return $cache['posts'];
    }
}

$posts = igFetchPosts(INSTAGRAM_TOKEN, $ctx);

if ($posts !== null) {
    $tokenExpires = $cache['token_expires'] ?? (time() + 60 * 86400);
    if (($tokenExpires - time()) < (TOKEN_REFRESH_DAYS * 86400)) {
        $tokenExpires = igRefreshToken(INSTAGRAM_TOKEN, $ctx, $cache ?? []) ?: $tokenExpires;
    }
    @file_put_contents(IG_CACHE_FILE, json_encode([
        'timestamp'     => time(),
        'token_expires' => $tokenExpires,
        'posts'         => $posts,
    ]));
    return $posts;
}

if (isset($cache['posts']) && is_array($cache['posts'])) {
    return $cache['posts'];
}

return [];

function igFetchPosts(string $token, $ctx): ?array {
    $fields = 'id,media_type,media_url,thumbnail_url,permalink,caption';
    $url    = IG_API_MEDIA . '?fields=' . $fields . '&limit=' . IG_POSTS_LIMIT . '&access_token=' . urlencode($token);
    $raw    = @file_get_contents($url, false, $ctx);
    if ($raw === false) return null;
    $data = json_decode($raw, true);
    if (!isset($data['data']) || !is_array($data['data'])) return null;
    $posts = [];
    foreach ($data['data'] as $item) {
        $imageUrl = $item['media_type'] === 'VIDEO' ? ($item['thumbnail_url'] ?? null) : ($item['media_url'] ?? null);
        if (!$imageUrl) continue;
        $posts[] = [
            'id'        => $item['id']        ?? '',
            'type'      => $item['media_type'] ?? 'IMAGE',
            'image_url' => $imageUrl,
            'permalink' => $item['permalink']  ?? 'https://instagram.com/daevidgore',
            'caption'   => $item['caption']    ?? '',
        ];
    }
    return $posts ?: null;
}

function igRefreshToken(string $token, $ctx, array $currentCache): ?int {
    $url = IG_API_REFRESH . '?grant_type=ig_refresh_token&access_token=' . urlencode($token);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return null;
    $data = json_decode($raw, true);
    if (!isset($data['access_token'], $data['expires_in'])) return null;
    $newExpires = time() + (int)$data['expires_in'];
    if (file_exists(IG_CACHE_FILE)) {
        $currentCache['token_expires'] = $newExpires;
        @file_put_contents(IG_CACHE_FILE, json_encode($currentCache));
    }
    return $newExpires;
}
