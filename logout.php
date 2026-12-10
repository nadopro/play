<?php
if (!defined('SITE_AUTH_ACTION')) {
    http_response_code(404);
    exit;
}

$_SESSION = [];
if (!session_destroy()) {
    http_response_code(500);
    exit('로그아웃을 처리할 수 없습니다.');
}

$cookie = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires' => time() - 3600,
    'path' => $cookie['path'],
    'domain' => $cookie['domain'],
    'secure' => $cookie['secure'],
    'httponly' => $cookie['httponly'],
    'samesite' => $cookie['samesite'],
]);

header('Location: index.php', true, 303);
exit;
