<?php
declare(strict_types=1);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self'; script-src 'self'; connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'self'");
$html = file_get_contents(__DIR__ . '/views/app.html');
$script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$base = $script === '/' ? '' : rtrim($script, '/');
$html = str_replace('<meta name="app-base" content="">', '<meta name="app-base" content="' . htmlspecialchars($base, ENT_QUOTES, 'UTF-8') . '">', $html);
header('Content-Type: text/html; charset=utf-8');
echo $html;
