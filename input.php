<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HTML5 입력 요소 예제</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
          crossorigin="anonymous">
    <style>
        body { background: #f1f7ef; color: #203a30; }
        .page-header { background: #d9ead9; border-bottom: 1px solid #c8ddca; }
        .example-section { border: 1px solid #d5e5d8; border-radius: 1rem; background: #fff; }
        .example-section h2 { color: #274c3c; }
        .form-label, legend.form-label { font-weight: 600; }
        .form-label code { margin-inline-start: .35rem; color: #3a6354; font-weight: 400; }
    </style>
</head>
<body>
    <header class="page-header">
        <div class="container py-4 py-md-5">
            <h1 class="display-6 fw-bold mb-2">HTML5 입력 요소 예제</h1>
            <p class="mb-0">각 항목을 직접 입력하거나 선택해 보세요.</p>
        </div>
    </header>

    <main class="container py-4 py-md-5">
        <form autocomplete="off">
            <section class="example-section p-3 p-md-4 mb-4" aria-labelledby="text-heading">
                <h2 class="h4 mb-4" id="text-heading">문자와 연락처</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="login-id">아이디 <code>text</code></label>
                        <input class="form-control" type="text" id="login-id" name="login_id"
                               maxlength="20" placeholder="예: student01">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="password">비밀번호 <code>password</code></label>
                        <input class="form-control" type="password" id="password" name="password"
                               placeholder="연습용 비밀번호">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">이메일 <code>email</code></label>
                        <input class="form-control" type="email" id="email" name="email"
                               placeholder="student@example.com">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="website">홈페이지 주소 <code>url</code></label>
                        <input class="form-control" type="url" id="website" name="website"
                               placeholder="https://example.com">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="phone">전화번호 <code>tel</code></label>
                        <input class="form-control" type="tel" id="phone" name="phone"
                               placeholder="010-1234-5678">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="keyword">검색어 <code>search</code></label>
                        <input class="form-control" type="search" id="keyword" name="keyword"
                               placeholder="검색어 입력">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="intro">자기소개 <code>textarea</code></label>
                        <textarea class="form-control" id="intro" name="intro" rows="10"
                                  placeholder="여러 줄을 입력해 보세요."></textarea>
                    </div>
                </div>
            </section>

            <section class="example-section p-3 p-md-4 mb-4" aria-labelledby="choice-heading">
                <h2 class="h4 mb-4" id="choice-heading">선택과 목록</h2>
                <div class="row g-4">
                    <div class="col-12 col-lg-6">
                        <fieldset>
                            <legend class="form-label fs-6">성별 <code>radio</code></legend>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="gender-m" name="gender" value="male">
                                <label class="form-check-label" for="gender-m">남성</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="gender-f" name="gender" value="female">
                                <label class="form-check-label" for="gender-f">여성</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="gender-none" name="gender" value="undisclosed">
                                <label class="form-check-label" for="gender-none">응답하지 않음</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-12 col-lg-6">
                        <fieldset>
                            <legend class="form-label fs-6">취미 <code>checkbox</code></legend>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="hobby-reading" name="hobbies[]" value="reading">
                                <label class="form-check-label" for="hobby-reading">독서</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="hobby-music" name="hobbies[]" value="music">
                                <label class="form-check-label" for="hobby-music">음악</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="hobby-sports" name="hobbies[]" value="sports">
                                <label class="form-check-label" for="hobby-sports">운동</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" id="hobby-travel" name="hobbies[]" value="travel">
                                <label class="form-check-label" for="hobby-travel">여행</label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="region">지역 <code>select</code></label>
                        <select class="form-select" id="region" name="region">
                            <option value="">지역을 선택하세요</option>
                            <option value="seoul">서울</option>
                            <option value="gyeonggi">경기</option>
                            <option value="chungcheong">충청</option>
                            <option value="gyeongsang">경상</option>
                            <option value="jeolla">전라</option>
                            <option value="jeju">제주</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="language">관심 언어 <code>datalist</code></label>
                        <input class="form-control" type="text" id="language" name="language"
                               list="language-options" placeholder="목록에서 고르거나 직접 입력">
                        <datalist id="language-options">
                            <option value="PHP"></option>
                            <option value="HTML"></option>
                            <option value="JavaScript"></option>
                            <option value="Python"></option>
                            <option value="C"></option>
                        </datalist>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="topics">관심 분야 <code>select multiple</code></label>
                        <select class="form-select" id="topics" name="topics[]" multiple size="3"
                                aria-describedby="topics-help">
                            <option value="web">웹 개발</option>
                            <option value="data">데이터 분석</option>
                            <option value="security">보안</option>
                        </select>
                        <div id="topics-help" class="form-text">Windows에서는 Ctrl 키를 누른 채 클릭하면 여러 항목을 선택할 수 있습니다.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-label">알림 설정 <code>checkbox + switch</code></div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="notifications" name="notifications" role="switch">
                            <label class="form-check-label" for="notifications">알림 받기</label>
                        </div>
                    </div>
                </div>
            </section>

            <section class="example-section p-3 p-md-4 mb-4" aria-labelledby="number-heading">
                <h2 class="h4 mb-4" id="number-heading">숫자와 날짜</h2>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="age">나이 <code>number</code></label>
                        <input class="form-control" type="number" id="age" name="age"
                               min="0" max="120" step="5" placeholder="0–120" aria-describedby="age-help">
                        <div id="age-help" class="form-text"><code>min</code>과 <code>max</code>는 범위, <code>step="1"</code>은 정수 단위를 지정합니다.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="postal-code">우편번호 <code>text + inputmode</code></label>
                        <input class="form-control" type="text" id="postal-code" name="postal_code"
                               inputmode="numeric" pattern="[0-9]{5}" maxlength="5"
                               placeholder="01234" aria-describedby="postal-help">
                        <div id="postal-help" class="form-text">모바일에서 숫자 키패드를 요청합니다. <code>pattern</code>은 형식 검사용입니다.</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="birthday">생년월일 <code>date</code></label>
                        <input class="form-control" type="date" id="birthday" name="birthday">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="meeting-time">시각 <code>time</code></label>
                        <input class="form-control" type="time" id="meeting-time" name="meeting_time">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="visit">방문 일시 <code>datetime-local</code></label>
                        <input class="form-control" type="datetime-local" id="visit" name="visit">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="start-month">시작 월 <code>month</code></label>
                        <input class="form-control" type="month" id="start-month" name="start_month">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="start-week">시작 주 <code>week</code></label>
                        <input class="form-control" type="week" id="start-week" name="start_week">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="satisfaction">만족도 0–10 <code>range</code></label>
                        <input class="form-range" type="range" id="satisfaction" name="satisfaction"
                               min="0" max="10" step="1" value="5">
                    </div>
                </div>
            </section>

            <section class="example-section p-3 p-md-4" aria-labelledby="file-heading">
                <h2 class="h4 mb-4" id="file-heading">색상과 파일</h2>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="color">선호 색상 <code>color</code></label>
                        <input class="form-control form-control-color" type="color" id="color"
                               name="color" value="#78a587">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="attachment">파일 한 개 선택 <code>file</code></label>
                        <input class="form-control" type="file" id="attachment" name="attachment">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="images">이미지 여러 개 선택 <code>file multiple</code></label>
                        <input class="form-control" type="file" id="images" name="images[]"
                               accept="image/*" multiple>
                    </div>
                </div>
            </section>
            <div class="mt-4">
                <button class="btn btn-outline-success" type="reset">입력 초기화</button>
            </div>
        </form>
    </main>
</body>
</html>
