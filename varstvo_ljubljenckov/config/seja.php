<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,   // JS ne more prebrati piškotka seje
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

// Vse, kar izpišeš v HTML, spusti skozi e()
function e($besedilo): string {
    return htmlspecialchars((string)$besedilo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Glave proti XSS
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Security-Policy: default-src 'self'; img-src 'self' https://images.unsplash.com data:; style-src 'self'; script-src 'self'");