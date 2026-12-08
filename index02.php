<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>서시 | 윤동주</title>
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
                            <a class="nav-link active" href="index.php" aria-current="page">홈</a>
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
        <article class="poem" aria-labelledby="poemTitle">
            <header>
                <h1 id="poemTitle">서시</h1>
                <p class="poem-author">윤동주</p>
            </header>
            <div class="poem-lines">
                <p>
                    죽는 날까지 하늘을 우러러<br>
                    한 점 부끄럼이 없기를,<br>
                    잎새에 이는 바람에도<br>
                    나는 괴로워했다.<br>
                    별을 노래하는 마음으로<br>
                    모든 죽어 가는 것을 사랑해야지<br>
                    그리고 나한테 주어진 길을<br>
                    걸어가야겠다.
                </p>
                <p>오늘 밤에도 별이 바람에 스치운다.</p>
            </div>
        </article>
    </main>

    <footer class="site-footer">
        정보보호책임자: 홍길동(<a href="mailto:user@test.com">user@test.com</a>)
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"></script>
</body>
</html>
