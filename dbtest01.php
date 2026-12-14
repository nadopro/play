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

$members = [];
try {
    $result = $conn->query('SELECT idx, id, name, pass FROM members ORDER BY idx DESC');
    $members = $result->fetch_all(MYSQLI_ASSOC);
    $result->free();
} catch (mysqli_sql_exception $exception) {
    $error = '회원 목록을 불러오지 못했습니다.';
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
                       maxlength="50" required value="<?= $escape($form[$field]) ?>">
            </div>
        <?php endforeach; ?>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-success" type="submit"><?= $isEditing ? '수정' : '등록' ?></button>
            <?php if ($isEditing): ?>
                <a class="btn btn-outline-secondary" href="<?= $url ?>">취소</a>
            <?php endif; ?>
        </div>
    </form>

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
            <tbody>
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
            <?php if ($members === [] && $error === ''): ?>
                <tr><td colspan="5" class="text-center">등록된 회원이 없습니다.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
