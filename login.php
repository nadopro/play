<?php
if (!defined('SITE_AUTH_ACTION')) {
    http_response_code(404);
    exit;
}

$id = $_POST['id'] ?? '';
$pass = $_POST['pass'] ?? '';
$account = null;

if (is_string($id) && is_string($pass) && $id !== '' && $pass !== '' && strlen($id) <= 200) {
    // 입력값을 16진수로 바꿔 SQL 문자열에 원문을 직접 넣지 않습니다.
    $idHex = bin2hex($id);
    $sql = "SELECT id, name, pass FROM members WHERE id = CONVERT(UNHEX('$idHex') USING utf8mb4) LIMIT 1";

    try {
        $result = mysqli_query($conn, $sql);
        $account = mysqli_fetch_assoc($result);
        mysqli_free_result($result);
    } catch (mysqli_sql_exception $exception) {
        error_log('Member login query failed (MariaDB error ' . $exception->getCode() . ').');
        http_response_code(503);
        exit('로그인 서비스를 일시적으로 사용할 수 없습니다.');
    }
}

if ($account === null || $account['id'] !== $id || !hash_equals($account['pass'], $pass)) {
    $_SESSION['login_failed'] = true;
} else {
    if (!session_regenerate_id(true)) {
        http_response_code(500);
        exit('로그인 세션을 시작할 수 없습니다.');
    }

    unset($_SESSION['login_failed']);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['user'] = [
        'id' => $account['id'],
        'name' => $account['name'],
        'role' => $account['id'] === 'admin' ? 'admin' : 'user',
    ];
}

header('Location: index.php', true, 303);
exit;
