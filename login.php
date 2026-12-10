<?php
if (!defined('SITE_AUTH_ACTION')) {
    http_response_code(404);
    exit;
}

$accounts = [
    'test' => ['name' => '테스트', 'role' => 'user'],
    'admin' => ['name' => '관리자', 'role' => 'admin'],
];

$id = $_POST['id'] ?? '';
$pass = $_POST['pass'] ?? '';
$account = is_string($id) ? ($accounts[$id] ?? null) : null;

if ($account === null || !is_string($pass) || !hash_equals('1111', $pass)) {
    $_SESSION['login_failed'] = true;
} else {
    if (!session_regenerate_id(true)) {
        http_response_code(500);
        exit('로그인 세션을 시작할 수 없습니다.');
    }

    unset($_SESSION['login_failed']);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['user'] = ['id' => $id] + $account;
}

header('Location: index.php', true, 303);
exit;
