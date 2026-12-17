<?php
require_once __DIR__ . '/db.php';

try {
    $conn = connectDB();
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(503);
    exit('데이터베이스에 연결할 수 없습니다.');
}

register_shutdown_function('closeDB', $conn);

$sessionDirectory = __DIR__ . '/sess';
if (!is_dir($sessionDirectory) || !is_writable($sessionDirectory)) {
    http_response_code(500);
    exit('sess 폴더가 있는지와 PHP 쓰기 권한을 확인하세요.');
}

$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!session_start([
    'save_path' => $sessionDirectory,
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_httponly' => 1,
    'cookie_secure' => $https,
    'cookie_samesite' => 'Lax',
])) {
    http_response_code(500);
    exit('세션을 시작할 수 없습니다.');
}
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

$cmd = $_GET['cmd'] ?? 'init';
$cmd = $cmd === '' ? 'init' : $cmd;
$isHome = $cmd === 'init';

// cmd에는 경로 없이 파일명만 입력받습니다.
$pagePath = is_string($cmd) && preg_match('/\A[A-Za-z0-9_-]+\z/', $cmd)
    ? realpath(__DIR__ . '/' . $cmd . '.php')
    : false;
$pageNotFound = $pagePath === false
    || dirname($pagePath) !== __DIR__
    || strcasecmp($pagePath, __FILE__) === 0
    || strtolower(pathinfo($pagePath, PATHINFO_EXTENSION)) !== 'php'
    || !is_file($pagePath)
    || !is_readable($pagePath);

if ($pageNotFound) {
    http_response_code(404);
} elseif (in_array(strtolower(basename($pagePath)), ['login.php', 'logout.php'], true)) {
    // 로그인과 로그아웃은 HTML 출력 전에 처리합니다.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit;
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('페이지를 새로고침한 뒤 다시 시도하세요.');
    }

    define('SITE_AUTH_ACTION', true);
    require $pagePath;
    exit;
}

$user = $_SESSION['user'] ?? null;
$loginFailed = $_SESSION['login_failed'] ?? false;
unset($_SESSION['login_failed']);
$csrfToken = htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageNotFound ? '페이지를 찾을 수 없습니다' : ($isHome ? '서시 | 윤동주' : htmlspecialchars($cmd, ENT_QUOTES, 'UTF-8')) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar navbar-expand-md" aria-label="주 메뉴">
            <div class="container">
                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainMenu"
                        aria-controls="mainMenu" aria-expanded="false" aria-label="메뉴 열기 또는 닫기">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav gap-1 pt-2 pt-md-0">
                        <li class="nav-item">
                            <a class="nav-link<?= $isHome ? ' active' : '' ?>" href="index.php"<?= $isHome ? ' aria-current="page"' : '' ?>>홈</a>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" id="programmingMenu" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                프로그래밍
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="programmingMenu">
                                <li><a class="dropdown-item" href="index.php?cmd=php">PHP</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=c">C</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=dbtest">DB 테스트</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=json">JSON</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=network">관계망</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=ngram">N그램분석</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=board&bid=1">자유게시판</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=board&bid=2">학습게시판</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" id="securityMenu" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                보안
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="securityMenu">
                                <li><a class="dropdown-item" href="index.php?cmd=infosec">보안개요</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=network">네트워크보안</a></li>
                                <li><a class="dropdown-item" href="index.php?cmd=system">시스템보안</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container py-2 d-flex justify-content-end">
        <?php if ($user === null): ?>
        <form class="row gx-2 gy-2 align-items-center justify-content-end" action="index.php?cmd=login" method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <div class="col-auto d-flex align-items-center gap-2">
                <label class="small" for="loginId">ID</label>
                <input class="form-control form-control-sm" id="loginId" name="id"
                       type="text" size="12" autocomplete="username" required>
            </div>
            <div class="col-auto d-flex align-items-center gap-2">
                <label class="small" for="loginPass">PW</label>
                <input class="form-control form-control-sm" id="loginPass" name="pass"
                       type="password" size="12" autocomplete="current-password" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-success btn-sm" type="submit">로그인</button>
            </div>
        </form>
        <?php else: ?>
        <form class="d-flex align-items-center gap-2" action="index.php?cmd=logout" method="post">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
            <span><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>님 사용중</span>
            <button class="btn btn-outline-success btn-sm" type="submit">로그아웃</button>
        </form>
        <?php endif; ?>
    </div>

    <main>
        <?php if ($pageNotFound): ?>
        <section class="container text-center" aria-labelledby="not-found-title">
            <h1 class="h3" id="not-found-title">페이지를 찾을 수 없습니다</h1>
            <p><a href="index.php">홈으로 돌아가기</a></p>
        </section>
        <?php else: ?>
            <?php include $pagePath; ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        정보보호책임자: 홍길동(<a href="mailto:user@test.com">user@test.com</a>)
    </footer>

    <?php if ($loginFailed): ?>
    <script>
        alert('아이디와 비밀번호를 확인하세요');
    </script>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>
