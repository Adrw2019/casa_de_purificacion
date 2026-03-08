<?php
function app_config(): array {
    static $config = null;
    if ($config !== null) {
        return $config;
    }
    $base = require __DIR__ . '/../config/config.php';
    $localPath = __DIR__ . '/../config/local.php';
    if (file_exists($localPath)) {
        $local = require $localPath;
        $config = array_replace_recursive($base, $local);
    } else {
        $config = $base;
    }
    date_default_timezone_set($config['timezone'] ?? 'UTC');
    return $config;
}

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function base_url(string $path = ''): string {
    $config = app_config();
    $base = rtrim($config['base_url'], '/');
    $path = ltrim($path, '/');
    return $path ? $base . '/' . $path : $base;
}

function normalize_phone(string $phone): string {
    $digits = preg_replace('/\D+/', '', $phone);
    return $digits ?? '';
}

function to_whatsapp(string $phone): string {
    $config = app_config();
    $digits = normalize_phone($phone);
    if ($digits === '') {
        return '';
    }
    if (strlen($digits) <= 10) {
        $digits = ($config['twilio']['default_country_code'] ?? '57') . $digits;
    }
    return 'whatsapp:+' . $digits;
}

function render(string $view, array $data = []): void {
    header('Content-Type: text/html; charset=utf-8');
    extract($data);
    $viewFile = __DIR__ . '/views/' . $view . '.php';
    if (!file_exists($viewFile)) {
        http_response_code(500);
        echo 'View not found';
        exit;
    }
    require __DIR__ . '/views/partials/header.php';
    require $viewFile;
    require __DIR__ . '/views/partials/footer.php';
}
