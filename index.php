<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>서시 | 윤동주</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <style>
        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            margin: 0;
            background: #f3f8ef;
            color: #243a2c;
            font-family: "Malgun Gothic", "Apple SD Gothic Neo", system-ui, sans-serif;
        }

        .site-header {
            background: #c1dbc3;
            border-bottom: 1px solid #adcbaf;
        }

        .site-header .navbar {
            --bs-navbar-color: #284635;
            --bs-navbar-hover-color: #142a1d;
            --bs-navbar-active-color: #142a1d;
        }

        .site-header .nav-link {
            padding: .55rem .85rem;
            font-weight: 600;
            border-radius: .4rem;
        }

        .site-header .nav-link:hover,
        .site-header .nav-link:focus-visible,
        .site-header .nav-link.active,
        .site-header .nav-link.show {
            background: #aecaaf;
        }

        .site-header .dropdown-menu {
            --bs-dropdown-bg: #fbfdf8;
            --bs-dropdown-border-color: #d4e3d2;
            --bs-dropdown-link-disabled-color: #526958;
        }

        main {
            flex: 1 0 auto;
            display: grid;
            place-items: center;
            padding: clamp(1.5rem, 5vw, 4rem) 1rem;
        }

        .poem {
            width: min(100%, 40rem);
            padding: clamp(1.5rem, 5vw, 3.5rem) clamp(.75rem, 4vw, 3rem);
            text-align: center;
            background: #fcfdf9;
            border: 1px solid #dbe8d7;
            border-radius: 1rem;
            box-shadow: 0 12px 36px rgba(42, 75, 52, .06);
        }

        .poem h1,
        .poem-lines {
            font-family: "Batang", "AppleMyungjo", "Noto Serif CJK KR", serif;
        }

        .poem h1 {
            margin: 0 0 .6rem;
            font-size: clamp(2.25rem, 6vw, 3.25rem);
            font-weight: 700;
            letter-spacing: .08em;
        }

        .poem-author {
            margin: 0 0 1.25rem;
            color: #4f6755;
        }

        .poem-lines {
            margin: 0;
            padding-top: 1.25rem;
            border-top: 1px solid #dbe8d7;
            font-size: clamp(.95rem, 3.5vw, 1.2rem);
            line-height: 1.95;
            word-break: keep-all;
        }

        .poem-lines p {
            margin: 0;
        }

        .poem-lines p + p {
            margin-top: .85em;
        }

        .site-footer {
            padding: 1rem;
            background: #e7f0e4;
            border-top: 1px solid #d4e3d2;
            text-align: center;
            font-size: .9rem;
        }

        .site-footer a {
            color: #284635;
        }
    </style>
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
