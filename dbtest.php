<?php
if (session_status() !== PHP_SESSION_ACTIVE || ($_SESSION['user']['role'] ?? null) !== 'admin') {
    ?>
    <p class="alert alert-warning mb-0">관리자 계정으로 로그인해 주세요.</p>
    <?php
    return;
}

$url = 'index.php?cmd=dbtest';
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$token = $_SESSION['csrf_token'];
$validNewId = static fn (string $id): bool => preg_match('/\A[^\r\n]{4,50}\z/u', $id) === 1;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['check_id'])) {
    $inputId = $_GET['check_id'];
    $candidate = is_string($inputId) ? trim($inputId) : '';
    $availability = 'invalid';

    if ($validNewId($candidate)) {
        try {
            $check = $conn->prepare('SELECT 1 FROM members WHERE id = ? LIMIT 1');
            $check->bind_param('s', $candidate);
            $check->execute();
            $check->store_result();
            $availability = $check->num_rows > 0 ? 'taken' : 'available';
        } catch (mysqli_sql_exception $exception) {
            $availability = 'error';
        } finally {
            if (isset($check)) {
                $check->close();
            }
        }
    }

    echo '<span id="memberIdAvailability" data-status="' . $availability . '" hidden></span>';
    return;
}
$form = ['id' => '', 'name' => '', 'pass' => ''];
$editIdx = false;
$notice = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? '';
    $idx = filter_var($_POST['idx'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    if (!is_string($submittedToken) || !hash_equals($token, $submittedToken)) {
        $error = '페이지를 새로고침한 뒤 다시 시도해 주세요.';
    } elseif ($action === 'create' || $action === 'update') {
        $editIdx = $action === 'update' ? $idx : false;
        foreach ($form as $field => $default) {
            $input = $_POST[$field] ?? '';
            $form[$field] = is_string($input) ? ($field === 'pass' ? $input : trim($input)) : '';
        }

        $valid = static fn (string $value): bool => preg_match('/\A[^\r\n]{1,50}\z/u', $value) === 1;
        if ($action === 'update' && $editIdx === false) {
            $error = '수정할 회원을 선택해 주세요.';
        } elseif (!$valid($form['id']) || !$valid($form['name']) || !$valid($form['pass'])) {
            $error = '아이디, 이름, 비밀번호를 각각 1~50자로 입력해 주세요.';
        } elseif ($action === 'create' && !$validNewId($form['id'])) {
            $error = '4글자 이상입니다';
        } else {
            try {
                if ($action === 'create') {
                    $statement = $conn->prepare('INSERT INTO members (id, name, pass) VALUES (?, ?, ?)');
                    $statement->bind_param('sss', $form['id'], $form['name'], $form['pass']);
                } else {
                    $statement = $conn->prepare('UPDATE members SET id = ?, name = ?, pass = ? WHERE idx = ?');
                    $statement->bind_param('sssi', $form['id'], $form['name'], $form['pass'], $editIdx);
                }
                $statement->execute();
                $notice = $action === 'create' ? '회원을 등록했습니다.' : '수정 요청을 처리했습니다.';
                $form = ['id' => '', 'name' => '', 'pass' => ''];
                $editIdx = false;
            } catch (mysqli_sql_exception $exception) {
                $error = $exception->getCode() === 1062
                    ? '이미 사용 중인 아이디입니다.'
                    : '회원 정보를 저장하지 못했습니다.';
            } finally {
                if (isset($statement)) {
                    $statement->close();
                }
            }
        }
    } elseif ($action === 'delete' && $idx !== false) {
        try {
            $statement = $conn->prepare('DELETE FROM members WHERE idx = ?');
            $statement->bind_param('i', $idx);
            $statement->execute();
            $notice = $statement->affected_rows > 0 ? '회원을 삭제했습니다.' : '해당 회원을 찾을 수 없습니다.';
        } catch (mysqli_sql_exception $exception) {
            $error = '회원을 삭제하지 못했습니다.';
        } finally {
            if (isset($statement)) {
                $statement->close();
            }
        }
    } else {
        $error = '요청을 확인해 주세요.';
    }
}

$rawKeyword = $_GET['keyword'] ?? '';
$keyword = is_string($rawKeyword) ? trim($rawKeyword) : '';
$members = [];
$listFailed = false;
try {
    $sql = 'SELECT idx, id, name, pass FROM members';
    if ($keyword === '') {
        $result = $conn->query($sql . ' ORDER BY idx DESC');
    } else {
        // 검색어의 %, _, !는 와일드카드가 아닌 문자로 검색합니다.
        $pattern = '%' . strtr($keyword, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
        $search = $conn->prepare($sql . " WHERE id LIKE ? ESCAPE '!' OR name LIKE ? ESCAPE '!' ORDER BY idx DESC");
        $search->bind_param('ss', $pattern, $pattern);
        $search->execute();
        $result = $search->get_result();
    }
    $members = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
} catch (mysqli_sql_exception $exception) {
    $listFailed = true;
    $error = '회원 목록을 불러오지 못했습니다.';
} finally {
    if (isset($search)) {
        $search->close();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['edit'])) {
    $requestedIdx = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    foreach ($members as $member) {
        if ((int) $member['idx'] === $requestedIdx) {
            $editIdx = $requestedIdx;
            $form = ['id' => $member['id'], 'name' => $member['name'], 'pass' => $member['pass']];
            break;
        }
    }
    if ($editIdx === false && $error === '') {
        $error = '수정할 회원을 찾을 수 없습니다.';
    }
}
$isEditing = $editIdx !== false;
?>
<section class="container py-3" aria-labelledby="membersTitle">
    <h1 id="membersTitle" class="h3 mb-3">회원 관리</h1>
    <?php if ($error !== ''): ?>
        <p class="alert alert-danger" role="alert"><?= $escape($error) ?></p>
    <?php elseif ($notice !== ''): ?>
        <p class="alert alert-success" role="status"><?= $escape($notice) ?></p>
    <?php endif; ?>

    <form class="row g-2 align-items-end mb-4" method="post" action="<?= $url ?>">
        <input type="hidden" name="csrf_token" value="<?= $escape($token) ?>">
        <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
        <?php if ($isEditing): ?>
            <input type="hidden" name="idx" value="<?= $editIdx ?>">
        <?php endif; ?>
        <?php foreach (['id' => '아이디', 'name' => '이름', 'pass' => '비밀번호'] as $field => $label): ?>
            <div class="col-12 col-md">
                <label class="form-label" for="member-<?= $field ?>"><?= $label ?></label>
                <input class="form-control" id="member-<?= $field ?>" name="<?= $field ?>" type="text"
                       maxlength="50" required value="<?= $escape($form[$field]) ?>"
                       <?php if ($field === 'id' && !$isEditing): ?>aria-describedby="memberIdFeedback"<?php endif; ?>>
                <?php if ($field === 'id' && !$isEditing): ?>
                    <div id="memberIdFeedback" class="form-text" role="status" aria-live="polite"></div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-success" type="submit"><?= $isEditing ? '수정' : '등록' ?></button>
            <?php if ($isEditing): ?>
                <a class="btn btn-outline-secondary" href="<?= $url ?>">취소</a>
            <?php endif; ?>
        </div>
    </form>

    <form id="memberSearchForm" class="row g-2 align-items-end mb-3" method="get" action="index.php">
        <input type="hidden" name="cmd" value="dbtest">
        <div class="col-12 col-sm">
            <label class="form-label" for="keyword">아이디 또는 이름 검색</label>
            <input class="form-control" id="keyword" name="keyword" type="search"
                   value="<?= $escape($keyword) ?>" aria-controls="memberRows">
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-outline-success" type="submit">검색</button>
            <a id="memberSearchReset" class="btn btn-outline-secondary" href="<?= $url ?>">전체보기</a>
        </div>
    </form>
    <p id="memberSearchStatus" class="visually-hidden" role="status"></p>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">idx</th>
                    <th scope="col">id</th>
                    <th scope="col">name</th>
                    <th scope="col">pass</th>
                    <th scope="col">비고</th>
                </tr>
            </thead>
            <tbody id="memberRows" data-load-failed="<?= $listFailed ? '1' : '0' ?>">
            <?php foreach ($members as $member): ?>
                <tr>
                    <td><?= (int) $member['idx'] ?></td>
                    <td><?= $escape($member['id']) ?></td>
                    <td><?= $escape($member['name']) ?></td>
                    <td><?= $escape($member['pass']) ?></td>
                    <td class="text-nowrap">
                        <a href="<?= $url ?>&amp;edit=<?= (int) $member['idx'] ?>" class="btn btn-sm btn-outline-primary">수정</a>
                        <form class="d-inline" method="post" action="<?= $url ?>"
                              onsubmit="return confirm('정말 삭제하시겠습니까?');">
                            <input type="hidden" name="csrf_token" value="<?= $escape($token) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="idx" value="<?= (int) $member['idx'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">삭제</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($members === [] && !$listFailed): ?>
                <tr><td colspan="5" class="text-center"><?= $keyword === '' ? '등록된 회원이 없습니다.' : '검색 결과가 없습니다.' ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<script>
(() => {
    const form = document.getElementById('memberSearchForm');
    const keyword = document.getElementById('keyword');
    const rows = document.getElementById('memberRows');
    const status = document.getElementById('memberSearchStatus');
    let request;
    let timer;
    let lastValue = keyword.value;

    async function searchMembers() {
        clearTimeout(timer);
        request?.abort();
        const current = new AbortController();
        request = current;
        const url = new URL(form.action);
        url.search = new URLSearchParams(new FormData(form)).toString();
        status.classList.add('visually-hidden');
        status.textContent = '검색 중입니다.';

        try {
            const response = await fetch(url, {signal: current.signal, cache: 'no-store'});
            if (!response.ok) {
                throw new Error('검색 요청에 실패했습니다.');
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const results = page.getElementById('memberRows');
            if (current.signal.aborted) {
                return;
            }
            if (!results || results.dataset.loadFailed === '1') {
                throw new Error('검색 결과를 불러오지 못했습니다.');
            }

            rows.replaceChildren(...results.children);
            status.textContent = '회원 목록을 갱신했습니다.';
        } catch (error) {
            if (!current.signal.aborted) {
                status.classList.remove('visually-hidden');
                status.textContent = '검색 결과를 불러오지 못했습니다.';
            }
        }
    }

    function queueSearch(event) {
        if (event.isComposing || keyword.value === lastValue) {
            return;
        }
        lastValue = keyword.value;
        clearTimeout(timer);
        request?.abort();
        timer = setTimeout(searchMembers, 250);
    }

    keyword.addEventListener('keyup', queueSearch);
    keyword.addEventListener('input', queueSearch);
    keyword.addEventListener('compositionend', queueSearch);

    form.addEventListener('submit', event => {
        event.preventDefault();
        lastValue = keyword.value;
        searchMembers();
    });

    document.getElementById('memberSearchReset').addEventListener('click', event => {
        event.preventDefault();
        keyword.value = '';
        lastValue = '';
        searchMembers();
    });
})();
(() => {
    const input = document.getElementById('member-id');
    const feedback = document.getElementById('memberIdFeedback');
    if (!feedback) {
        return;
    }

    let timer;
    let request;

    function show(message, state = '') {
        feedback.textContent = message;
        feedback.classList.toggle('text-danger', state === 'danger');
        feedback.classList.toggle('text-success', state === 'success');
    }

    async function checkId(value) {
        const current = new AbortController();
        request = current;
        const url = new URL('index.php', window.location.href);
        url.search = new URLSearchParams({cmd: 'dbtest', check_id: value}).toString();

        try {
            const response = await fetch(url, {signal: current.signal, cache: 'no-store'});
            if (!response.ok) {
                throw new Error('아이디 확인 요청에 실패했습니다.');
            }

            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const status = page.getElementById('memberIdAvailability')?.dataset.status;
            if (current.signal.aborted || input.value.trim() !== value) {
                return;
            }

            if (status === 'available') {
                show('사용가능합니다.', 'success');
            } else if (status === 'taken') {
                show('사용중인 아이디입니다.', 'danger');
            } else {
                show('아이디 사용 여부를 확인하지 못했습니다.', 'danger');
            }
        } catch (error) {
            if (!current.signal.aborted) {
                show('아이디 사용 여부를 확인하지 못했습니다.', 'danger');
            }
        }
    }

    function scheduleCheck(event) {
        clearTimeout(timer);
        request?.abort();
        const value = input.value.trim();
        if (!value || event?.isComposing) {
            show('');
        } else if (Array.from(value).length < 4) {
            show('4글자 이상입니다', 'danger');
        } else {
            show('');
            timer = setTimeout(() => checkId(value), 250);
        }
    }

    input.addEventListener('input', scheduleCheck);
    input.addEventListener('compositionend', scheduleCheck);
    if (input.value) {
        scheduleCheck();
    }
})();
</script>
