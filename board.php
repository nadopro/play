<?php
$boardTitles = [1 => '자유게시판', 2 => '학습게시판'];
$boardBid = filter_var($_GET['bid'] ?? null, FILTER_VALIDATE_INT);
$boardMode = $_GET['mode'] ?? 'list';
$boardIdx = filter_var($_GET['idx'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$boardPage = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;
$boardMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$boardDirect = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__;
$boardEscape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

if (!isset($boardTitles[$boardBid])
    || !in_array($boardMode, ['list', 'show', 'write', 'edit', 'delete', 'download', 'image'], true)) {
    http_response_code(404);
    echo '<p class="alert alert-warning">게시판 번호와 요청한 기능을 확인해 주세요.</p>';
    return;
}

$boardBase = ['cmd' => 'board', 'bid' => $boardBid];
$boardUrl = static fn (array $params = []): string => 'index.php?' . http_build_query($boardBase + $params);
$boardMediaUrl = static fn (string $mode, int $idx): string =>
    'board.php?' . http_build_query(['bid' => $boardBid, 'mode' => $mode, 'idx' => $idx]);
$boardFolder = __DIR__ . '/data/board/' . $boardBid;
$boardFilePath = static function ($name) use ($boardFolder): ?string {
    if (!is_string($name) || !preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}-[0-9]{6}\.[a-z0-9]+\z/i', $name)) {
        return null;
    }
    $path = $boardFolder . '/' . $name;
    return is_file($path) && !is_link($path) ? $path : null;
};
$boardImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp', 'image/avif'];

if ($boardDirect) {
    // 파일 응답은 공통 페이지의 HTML이 출력되기 전에 전송합니다.
    if (!in_array($boardMode, ['download', 'image'], true) || $boardIdx === false || $boardMethod !== 'GET') {
        http_response_code(404);
        exit;
    }

    try {
        require_once __DIR__ . '/db.php';
        $mediaConn = connectDB();
        try {
            $postFile = $mediaConn->execute_query(
                'SELECT file, fname FROM board WHERE bid = ? AND idx = ?',
                [$boardBid, $boardIdx]
            )->fetch_assoc();
        } finally {
            closeDB($mediaConn);
        }
        $path = $boardFilePath($postFile['file'] ?? null);
        if ($path === null || ($stream = @fopen($path, 'rb')) === false) {
            http_response_code(404);
            exit;
        }

        $originalName = (string) ($postFile['fname'] ?? basename($path));
        $originalName = str_replace(["\r", "\n", "\0"], '', basename(str_replace('\\', '/', $originalName)));
        $safeName = 'attachment.' . strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $contentType = 'application/octet-stream';
        $disposition = 'attachment';
        if ($boardMode === 'image') {
            $image = @getimagesize($path);
            if (!in_array($image['mime'] ?? null, $boardImageTypes, true)) {
                fclose($stream);
                http_response_code(404);
                exit;
            }
            $contentType = $image['mime'];
            $disposition = 'inline';
        }
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . $contentType);
        header('Content-Disposition: ' . $disposition . '; filename="' . $safeName
            . '"; filename*=UTF-8\'\'' . rawurlencode($originalName !== '' ? $originalName : $safeName));
        fpassthru($stream);
        fclose($stream);
    } catch (mysqli_sql_exception $exception) {
        error_log('Board attachment query failed: ' . $exception->getCode());
        http_response_code(500);
    }
    exit;
}

if (!isset($conn)) {
    echo '<p class="alert alert-danger">게시판 데이터베이스에 연결할 수 없습니다.</p>';
    return;
}

$boardUser = $_SESSION['user'] ?? null;
$boardLoggedIn = is_array($boardUser) && is_string($boardUser['id'] ?? null) && $boardUser['id'] !== ''
    && is_string($boardUser['name'] ?? null);
$boardToken = $_SESSION['csrf_token'] ?? '';
$boardCanManage = static fn (array $post): bool => $boardLoggedIn
    && ($boardUser['id'] === $post['id'] || ($boardUser['role'] ?? '') === 'admin');

$boardUpload = static function ($upload) use ($boardFolder): array {
    if ($upload === null || ($upload['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    if (($upload['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($upload['name'] ?? null)
        || !is_string($upload['tmp_name'] ?? null)) {
        throw new RuntimeException('첨부파일을 올리지 못했습니다. 파일 크기와 업로드 설정을 확인해 주세요.');
    }

    $original = basename(str_replace('\\', '/', $upload['name']));
    $extension = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'avif', 'pdf', 'txt', 'csv', 'zip', '7z',
        'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'hwp', 'hwpx'];
    if (!in_array($extension, $allowed, true)
        || !preg_match('/\A[^\x00-\x1F\x7F]{1,255}\z/u', $original)) {
        throw new RuntimeException('지원하는 첨부파일 형식과 파일 이름을 확인해 주세요.');
    }
    if (!is_dir($boardFolder) && !@mkdir($boardFolder, 0755, true) && !is_dir($boardFolder)) {
        throw new RuntimeException('첨부파일 폴더를 만들지 못했습니다. 쓰기 권한을 확인해 주세요.');
    }
    // Apache는 게시판을 거치지 않는 첨부파일 접근을 차단합니다.
    $accessFile = $boardFolder . '/.htaccess';
    if (!is_file($accessFile) && @file_put_contents($accessFile, "Require all denied\n", LOCK_EX) === false) {
        throw new RuntimeException('첨부파일 폴더에 접근 제한을 설정하지 못했습니다.');
    }

    $timestamp = time();
    for ($offset = 0; ; $offset++) {
        $filename = date('Y-m-d-His', $timestamp + $offset) . '.' . $extension;
        $destination = $boardFolder . '/' . $filename;
        $handle = @fopen($destination, 'x');
        if ($handle !== false) {
            fclose($handle);
            break;
        }
        clearstatcache(true, $destination);
        if (!file_exists($destination)) {
            throw new RuntimeException('첨부파일을 저장할 위치에 쓸 수 없습니다.');
        }
    }
    if (!move_uploaded_file($upload['tmp_name'], $destination)) {
        @unlink($destination);
        throw new RuntimeException('첨부파일을 저장하지 못했습니다.');
    }
    return [$filename, $original];
};

$boardFind = static fn (int $idx, bool $lock = false): ?array => $conn->execute_query(
    'SELECT * FROM board WHERE bid = ? AND idx = ?' . ($lock ? ' FOR UPDATE' : ''),
    [$boardBid, $idx]
)->fetch_assoc();

$boardRedirect = static function (string $url) use ($boardEscape): void {
    if (!headers_sent()) {
        header('Location: ' . $url, true, 303);
        return;
    }
    echo '<p><a href="' . $boardEscape($url) . '">계속</a></p>';
    echo '<script>location.replace(' . json_encode($url, JSON_HEX_TAG | JSON_HEX_AMP) . ');</script>';
};

$boardError = '';
$boardTitleInput = '';
$boardBodyInput = '';
$boardPost = null;

if ($boardMethod === 'POST') {
    $newFile = null;
    $archivedFile = null;
    $oldPath = null;
    $inTransaction = false;

    try {
        if (!in_array($boardMode, ['write', 'edit', 'delete'], true)) {
            throw new RuntimeException('요청한 작업을 확인해 주세요.');
        }
        if (!$boardLoggedIn) {
            throw new RuntimeException('로그인한 뒤 이용해 주세요.');
        }
        $submitted = $_POST['csrf_token'] ?? null;
        if ($boardToken === '' || !is_string($submitted) || !hash_equals($boardToken, $submitted)) {
            throw new RuntimeException('페이지를 새로고침한 뒤 다시 시도해 주세요.');
        }
        if ($boardMode !== 'delete') {
            $title = $_POST['title'] ?? '';
            $body = $_POST['html'] ?? '';
            $boardTitleInput = is_string($title) ? trim($title) : '';
            $boardBodyInput = is_string($body) ? $body : '';
            if (!preg_match('/\A[^\r\n]{1,255}\z/u', $boardTitleInput) || trim($boardBodyInput) === '') {
                throw new RuntimeException('제목은 255자 이내로 작성하고 내용을 입력해 주세요.');
            }
        }

        if ($boardMode === 'write') {
            $draft = $_POST['board_draft'] ?? '';
            if (!is_string($draft) || !isset($_SESSION['board_drafts'][$draft])
                || $_SESSION['board_drafts'][$draft] !== $boardBid) {
                throw new RuntimeException('등록 요청이 이미 처리되었거나 만료되었습니다. 글쓰기 화면에서 다시 시도해 주세요.');
            }
            [$newFile, $originalName] = $boardUpload($_FILES['attachment'] ?? null);
            $conn->execute_query(
                'INSERT INTO board (bid, title, html, id, name, file, fname) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$boardBid, $boardTitleInput, $boardBodyInput, $boardUser['id'], $boardUser['name'], $newFile, $originalName]
            );
            $newFile = null;
            unset($_SESSION['board_drafts'][$draft]);
            $boardRedirect($boardUrl(['mode' => 'show', 'idx' => $conn->insert_id]));
            return;
        }

        $conn->begin_transaction();
        $inTransaction = true;
        $boardPost = $boardIdx === false ? null : $boardFind($boardIdx, true);
        if ($boardPost === null || !$boardCanManage($boardPost)) {
            throw new RuntimeException('게시글을 찾을 수 없거나 작업 권한이 없습니다.');
        }

        if ($boardMode === 'edit') {
            [$newFile, $originalName] = $boardUpload($_FILES['attachment'] ?? null);
        }
        if ($boardMode === 'delete' || $newFile !== null) {
            $oldPath = $boardFilePath($boardPost['file']);
            if ($oldPath !== null) {
                $backup = $oldPath . '.pending-' . bin2hex(random_bytes(8));
                if (!@rename($oldPath, $backup)) {
                    throw new RuntimeException('첨부파일을 이동하지 못했습니다. 잠시 뒤 다시 시도해 주세요.');
                }
                $archivedFile = $backup;
            }
        }
        if ($boardMode === 'delete') {
            $conn->execute_query('DELETE FROM board WHERE bid = ? AND idx = ?', [$boardBid, $boardIdx]);
        } else {
            $conn->execute_query(
                'UPDATE board SET title = ?, html = ?, file = ?, fname = ? WHERE bid = ? AND idx = ?',
                [$boardTitleInput, $boardBodyInput, $newFile ?? $boardPost['file'],
                    $originalName ?? $boardPost['fname'], $boardBid, $boardIdx]
            );
        }
        $conn->commit();
        $inTransaction = false;
        $newFile = null;
        if ($archivedFile !== null && !@unlink($archivedFile)) {
            error_log('Board attachment cleanup failed: ' . basename($archivedFile));
        }

        $destination = $boardMode === 'delete'
            ? $boardUrl(['page' => $boardPage])
            : $boardUrl(['mode' => 'show', 'idx' => $boardIdx, 'page' => $boardPage]);
        $boardRedirect($destination);
        return;
    } catch (mysqli_sql_exception | RuntimeException $exception) {
        if ($inTransaction) {
            $conn->rollback();
        }
        if ($archivedFile !== null && !@rename($archivedFile, $oldPath)) {
            error_log('Board attachment restoration failed: ' . basename($archivedFile));
        }
        if ($newFile !== null) {
            @unlink($boardFolder . '/' . $newFile);
        }
        if ($exception instanceof mysqli_sql_exception) {
            error_log('Board write query failed: ' . $exception->getCode());
            $boardError = '게시글을 처리하지 못했습니다. 잠시 뒤 다시 시도해 주세요.';
        } else {
            $boardError = $exception->getMessage();
        }
        if ($boardMode === 'delete') {
            $boardMode = 'show';
        }
    }
} elseif ($boardMode === 'delete') {
    http_response_code(405);
    echo '<p class="alert alert-warning">게시글 화면에서 삭제 버튼을 사용해 주세요.</p>';
    return;
}

try {
    if ($boardMode === 'list') {
        $pageSize = 10;
        $total = (int) $conn->execute_query('SELECT COUNT(*) FROM board WHERE bid = ?', [$boardBid])->fetch_row()[0];
        $pageCount = max(1, (int) ceil($total / $pageSize));
        $boardPage = min($boardPage, $pageCount);
        $offset = ($boardPage - 1) * $pageSize;
        $posts = $conn->execute_query(
            'SELECT idx, title, name, file, time, hit, notice FROM board WHERE bid = ?
             ORDER BY notice DESC, idx DESC LIMIT ? OFFSET ?',
            [$boardBid, $pageSize, $offset]
        )->fetch_all(MYSQLI_ASSOC);
    } elseif (in_array($boardMode, ['show', 'edit'], true)) {
        $boardPost = $boardIdx === false ? null : $boardFind($boardIdx);
        if ($boardPost !== null && $boardMode === 'show') {
            if ($boardMethod === 'GET') {
                $conn->execute_query('UPDATE board SET hit = hit + 1 WHERE bid = ? AND idx = ?', [$boardBid, $boardIdx]);
                $boardPost = $boardFind($boardIdx);
            }
            if ($boardPost !== null) {
                $neighborArgs = [$boardBid, $boardPost['notice'], $boardPost['notice'], $boardIdx];
                $older = $conn->execute_query(
                    'SELECT idx, title FROM board WHERE bid = ? AND (notice < ? OR (notice = ? AND idx < ?))
                     ORDER BY notice DESC, idx DESC LIMIT 1',
                    $neighborArgs
                )->fetch_assoc();
                $newer = $conn->execute_query(
                    'SELECT idx, title FROM board WHERE bid = ? AND (notice > ? OR (notice = ? AND idx > ?))
                     ORDER BY notice ASC, idx ASC LIMIT 1',
                    $neighborArgs
                )->fetch_assoc();
            }
        }
    }
} catch (mysqli_sql_exception $exception) {
    error_log('Board read query failed: ' . $exception->getCode());
    echo '<p class="alert alert-danger">게시판을 불러오지 못했습니다.</p>';
    return;
}

$boardListLink = $boardUrl(['page' => $boardPage]);
$boardShowLink = $boardUrl(['mode' => 'show', 'idx' => $boardIdx, 'page' => $boardPage]);
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<style>
    .board-page a:not(.btn) {
        color: inherit;
        text-decoration: none;
    }
    .board-page .board-download-icon {
        font-size: 20px;
        vertical-align: middle;
    }
</style>
<section class="board-page container py-3" aria-labelledby="boardHeading">
    <h1 id="boardHeading" class="h3 mb-3"><?= $boardEscape($boardTitles[$boardBid]) ?></h1>
    <?php if ($boardError !== ''): ?>
        <p class="alert alert-danger" role="alert"><?= $boardEscape($boardError) ?></p>
    <?php endif; ?>

    <?php if ($boardMode === 'list'): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th scope="col" class="d-none d-md-table-cell">순서</th>
                        <th scope="col">제목</th>
                        <th scope="col">작성자</th>
                        <th scope="col" class="d-none d-md-table-cell">첨부</th>
                        <th scope="col" class="d-none d-md-table-cell">작성일</th>
                        <th scope="col" class="d-none d-md-table-cell text-end">읽음</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $position => $post): ?>
                        <tr>
                            <td class="d-none d-md-table-cell"><?= $total - $offset - $position ?></td>
                            <td>
                                <?php if ((int) $post['notice'] === 1): ?><span class="badge text-bg-success">공지</span><?php endif; ?>
                                <a href="<?= $boardEscape($boardUrl(['mode' => 'show', 'idx' => $post['idx'], 'page' => $boardPage])) ?>">
                                    <?= $boardEscape($post['title']) ?>
                                </a>
                            </td>
                            <td class="text-nowrap"><?= $boardEscape($post['name']) ?></td>
                            <td class="d-none d-md-table-cell">
                                <?php if ($boardFilePath($post['file']) !== null): ?>
                                    <a href="<?= $boardEscape($boardMediaUrl('download', (int) $post['idx'])) ?>"
                                       aria-label="첨부파일 다운로드" title="첨부파일 다운로드">
                                        <span class="material-icons board-download-icon" aria-hidden="true">download</span>
                                    </a>
                                <?php endif; ?>
                            </td>
                            <td class="d-none d-md-table-cell text-nowrap"><?= $boardEscape(substr($post['time'], 0, 10)) ?></td>
                            <td class="d-none d-md-table-cell text-end"><?= number_format((int) $post['hit']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($posts === []): ?>
                        <tr><td colspan="6" class="text-center py-4">등록된 글이 없습니다.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-end">
            <a class="btn btn-success" href="<?= $boardEscape($boardUrl(['mode' => 'write', 'page' => $boardPage])) ?>">글쓰기</a>
        </div>
        <?php if ($pageCount > 1): ?>
            <nav class="mt-3" aria-label="게시판 페이지">
                <ul class="pagination pagination-sm flex-wrap justify-content-center">
                    <?php if ($boardPage > 1): ?>
                        <li class="page-item"><a class="page-link" href="<?= $boardEscape($boardUrl(['page' => $boardPage - 1])) ?>">이전</a></li>
                    <?php endif; ?>
                    <?php foreach (range(max(1, $boardPage - 2), min($pageCount, $boardPage + 2)) as $number): ?>
                        <?php if ($number === $boardPage): ?>
                            <li class="page-item active"><span class="page-link" aria-current="page"><?= $number ?></span></li>
                        <?php else: ?>
                            <li class="page-item"><a class="page-link" href="<?= $boardEscape($boardUrl(['page' => $number])) ?>"><?= $number ?></a></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if ($boardPage < $pageCount): ?>
                        <li class="page-item"><a class="page-link" href="<?= $boardEscape($boardUrl(['page' => $boardPage + 1])) ?>">다음</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>

    <?php elseif (in_array($boardMode, ['write', 'edit'], true)): ?>
        <?php if (!$boardLoggedIn || ($boardMode === 'edit' && ($boardPost === null || !$boardCanManage($boardPost)))): ?>
            <p class="alert alert-warning"><?= $boardLoggedIn ? '게시글을 찾을 수 없거나 수정 권한이 없습니다.' : '글을 쓰려면 로그인해 주세요.' ?></p>
            <a class="btn btn-outline-secondary" href="<?= $boardEscape($boardListLink) ?>">목록보기</a>
        <?php else: ?>
            <?php
            $editing = $boardMode === 'edit';
            $author = $editing ? $boardPost : $boardUser;
            if ($editing && $boardMethod === 'GET') {
                $boardTitleInput = $boardPost['title'];
                $boardBodyInput = $boardPost['html'];
            }
            $params = ['mode' => $boardMode, 'page' => $boardPage];
            if ($editing) {
                $params['idx'] = $boardIdx;
            } else {
                $draftId = bin2hex(random_bytes(16));
                $_SESSION['board_drafts'] ??= [];
                $_SESSION['board_drafts'][$draftId] = $boardBid;
                $_SESSION['board_drafts'] = array_slice($_SESSION['board_drafts'], -12, null, true);
            }
            ?>
            <form method="post" enctype="multipart/form-data" action="<?= $boardEscape($boardUrl($params)) ?>">
                <input type="hidden" name="csrf_token" value="<?= $boardEscape($boardToken) ?>">
                <?php if (!$editing): ?><input type="hidden" name="board_draft" value="<?= $boardEscape($draftId) ?>"><?php endif; ?>
                <p class="small mb-3">작성자 <?= $boardEscape($author['name']) ?> (<?= $boardEscape($author['id']) ?>)</p>
                <div class="mb-3">
                    <label for="boardTitle" class="form-label">제목</label>
                    <input class="form-control" type="text" id="boardTitle" name="title" maxlength="255" required
                           value="<?= $boardEscape($boardTitleInput) ?>">
                </div>
                <div class="mb-3">
                    <label for="boardBody" class="form-label">내용</label>
                    <textarea class="form-control" id="boardBody" name="html" rows="10" required>
<?= $boardEscape($boardBodyInput) ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="boardAttachment" class="form-label">첨부파일</label>
                    <input class="form-control" type="file" id="boardAttachment" name="attachment"
                           accept=".jpg,.jpeg,.png,.gif,.webp,.bmp,.avif,.pdf,.txt,.csv,.zip,.7z,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.hwp,.hwpx">
                    <?php if ($editing && $boardPost['fname']): ?>
                        <div class="form-text">현재 첨부파일 <?= $boardEscape($boardPost['fname']) ?>. 새 파일을 선택하면 교체됩니다.</div>
                    <?php endif; ?>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success" type="submit"><?= $editing ? '수정 저장' : '등록' ?></button>
                    <a class="btn btn-outline-secondary" href="<?= $boardEscape($boardListLink) ?>">목록보기</a>
                </div>
            </form>
        <?php endif; ?>

    <?php elseif ($boardMode === 'show'): ?>
        <?php if ($boardPost === null): ?>
            <p class="alert alert-warning">게시글을 찾을 수 없습니다.</p>
            <a class="btn btn-outline-secondary" href="<?= $boardEscape($boardListLink) ?>">목록</a>
        <?php else: ?>
            <?php
            $attachment = $boardFilePath($boardPost['file']);
            $isImage = $attachment !== null
                && in_array((@getimagesize($attachment))['mime'] ?? null, $boardImageTypes, true);
            ?>
            <article class="border rounded-3 bg-white p-3">
                <h2 class="h4 text-break">제목 <span class="fw-normal"><?= $boardEscape($boardPost['title']) ?></span></h2>
                <p class="d-flex flex-wrap gap-3 small text-body-secondary mb-3">
                    <span>작성자 <?= $boardEscape($boardPost['name']) ?></span>
                    <span>작성일 <?= $boardEscape($boardPost['time']) ?></span>
                    <span>읽음 <?= number_format((int) $boardPost['hit']) ?></span>
                </p>
                <div class="border-top pt-3" style="min-height: 300px">
                    <div class="visually-hidden">내용</div>
                    <div class="text-break" style="white-space: pre-wrap"><?= $boardEscape($boardPost['html']) ?></div>
                    <?php if ($isImage): ?>
                        <img class="img-fluid rounded mt-3" loading="lazy"
                             src="<?= $boardEscape($boardMediaUrl('image', $boardIdx)) ?>"
                             alt="<?= $boardEscape($boardPost['fname']) ?>">
                    <?php endif; ?>
                </div>
                <div class="border-top pt-3 mt-3">
                    <strong>첨부파일</strong>
                    <?php if ($attachment !== null): ?>
                        <a href="<?= $boardEscape($boardMediaUrl('download', $boardIdx)) ?>"><?= $boardEscape($boardPost['fname'] ?: $boardPost['file']) ?></a>
                    <?php else: ?>
                        <span class="text-body-secondary">없음</span>
                    <?php endif; ?>
                </div>
            </article>

            <nav class="my-3" aria-label="이전 및 다음 게시글">
                <dl class="d-grid gap-1 mb-0">
                    <?php foreach (['이전글' => $older ?? null, '다음글' => $newer ?? null] as $label => $neighbor): ?>
                        <div class="d-flex align-items-baseline gap-2">
                            <dt class="flex-shrink-0 fw-normal"><?= $label ?> :</dt>
                            <dd class="mb-0 text-break">
                                <?php if ($neighbor): ?>
                                    <a href="<?= $boardEscape($boardUrl(['mode' => 'show', 'idx' => $neighbor['idx'], 'page' => $boardPage])) ?>">
                                        <?= $boardEscape($neighbor['title']) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-body-secondary">없음</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </nav>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-secondary" href="<?= $boardEscape($boardListLink) ?>">목록</a>
                <?php if ($boardCanManage($boardPost)): ?>
                    <a class="btn btn-outline-primary"
                       href="<?= $boardEscape($boardUrl(['mode' => 'edit', 'idx' => $boardIdx, 'page' => $boardPage])) ?>">수정</a>
                    <form method="post" onsubmit="return confirm('정말로 삭제하시겠습니까?');"
                          action="<?= $boardEscape($boardUrl(['mode' => 'delete', 'idx' => $boardIdx, 'page' => $boardPage])) ?>">
                        <input type="hidden" name="csrf_token" value="<?= $boardEscape($boardToken) ?>">
                        <button type="submit" class="btn btn-outline-danger">삭제</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
