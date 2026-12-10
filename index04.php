<?php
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
}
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
                                <li><span class="dropdown-item disabled" aria-disabled="true">PHP</span></li>
                                <li><span class="dropdown-item disabled" aria-disabled="true">HTML</span></li>
                                <li><span class="dropdown-item disabled" aria-disabled="true">C</span></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" id="securityMenu" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                보안
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="securityMenu">
                                <li><span class="dropdown-item disabled" aria-disabled="true">보안개요</span></li>
                                <li><span class="dropdown-item disabled" aria-disabled="true">네트워크보안</span></li>
                                <li><span class="dropdown-item disabled" aria-disabled="true">시스템보안</span></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>
