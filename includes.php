<?php
require_once __DIR__ . '/config.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void {
    if (!user()) { header('Location: login.php'); exit; }
}
function require_admin(): void {
    require_login();
    if (user()['role'] !== 'admin') { http_response_code(403); exit('Access denied.'); }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid form token. Refresh and try again.');
    }
}
function upload_images(array $files): array {
    $saved = [];
    if (empty($files['name'][0])) return $saved;
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $allowed = ['image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'];
    foreach ($files['tmp_name'] as $i => $tmp) {
        if (!$tmp || count($saved) >= 5) continue;
        if ($files['error'][$i] !== UPLOAD_ERR_OK || $files['size'][$i] > 4*1024*1024) continue;
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!isset($allowed[$mime])) continue;
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (move_uploaded_file($tmp, $dir . '/' . $name)) $saved[] = 'uploads/' . $name;
    }
    return $saved;
}
function pet_image(?string $path): string {
    return $path ?: 'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=900';
}
