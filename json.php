<?php
$personFile = __DIR__ . '/person.json';
$personTypes = [
    'HAS_SON' => ['title' => '부모-자식', 'label' => '자녀', 'directed' => true],
    'HAS_STUDENT' => ['title' => '사제관계', 'label' => '제자', 'directed' => true],
    'FRIEND_OF' => ['title' => '친구관계', 'label' => '친구', 'directed' => false],
];
$personEscape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$personMessage = '';
$personError = '';
$personDraft = null;

$validatePersonGraph = static function ($graph) use ($personTypes): void {
    if (!is_object($graph) || !is_array($graph->nodes ?? null) || !is_array($graph->relationships ?? null)) {
        throw new RuntimeException('인물과 관계 데이터의 형식을 확인해 주세요.');
    }

    $nodesById = [];
    foreach ($graph->nodes as $node) {
        if (!is_string($node->id ?? null) || $node->id === '' || isset($nodesById[$node->id])
            || ($node->nodeType ?? null) !== 'Person' || !is_string($node->title ?? null) || trim($node->title) === '') {
            throw new RuntimeException('인물 데이터의 ID 또는 이름을 확인해 주세요.');
        }
        $nodesById[$node->id] = true;
    }

    $linksById = [];
    foreach ($graph->relationships as $link) {
        if (!is_string($link->id ?? null) || $link->id === '' || isset($linksById[$link->id])
            || !is_string($link->source ?? null) || !is_string($link->target ?? null)
            || !isset($nodesById[$link->source], $nodesById[$link->target]) || $link->source === $link->target
            || !is_string($link->type ?? null) || !isset($personTypes[$link->type])
            || !is_string($link->label ?? null) || ($link->directed ?? null) !== $personTypes[$link->type]['directed']) {
            throw new RuntimeException('관계의 출발 인물, 도착 인물 또는 관계 유형을 확인해 주세요.');
        }
        $linksById[$link->id] = true;
    }
};

try {
    $personRaw = @file_get_contents($personFile);
    if ($personRaw === false) {
        throw new RuntimeException('person.json 파일을 읽을 수 없습니다.');
    }
    $personGraph = json_decode($personRaw, false, 512, JSON_THROW_ON_ERROR);
    $validatePersonGraph($personGraph);
} catch (RuntimeException | JsonException $error) {
    ?>
    <p class="alert alert-danger mb-0" role="alert"><?= $personEscape($error->getMessage()) ?></p>
    <?php
    return;
}

$personVersion = hash('sha256', $personRaw);
$personToken = $_SESSION['csrf_token'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $postedToken = $_POST['csrf_token'] ?? '';
        if ($personToken === '' || !is_string($postedToken) || !hash_equals($personToken, $postedToken)) {
            throw new RuntimeException('페이지를 새로고침한 뒤 다시 저장해 주세요.');
        }

        $postedVersion = $_POST['person_version'] ?? '';
        $payload = $_POST['person_graph'] ?? '';
        if (!is_string($postedVersion) || !is_string($payload) || $payload === '') {
            throw new RuntimeException('저장할 데이터를 확인해 주세요.');
        }

        $candidateGraph = json_decode($payload, false, 512, JSON_THROW_ON_ERROR);
        $validatePersonGraph($candidateGraph);
        $personDraft = $candidateGraph;
        $personVersion = $postedVersion;
        $encoded = json_encode($candidateGraph, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n";

        $lock = @fopen($personFile . '.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('저장할 수 없습니다. person.json 폴더의 쓰기 권한을 확인해 주세요.');
        }

        $temporaryFile = false;
        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('저장 잠금을 얻을 수 없습니다. 다시 시도해 주세요.');
            }
            $current = @file_get_contents($personFile);
            if ($current === false || !hash_equals(hash('sha256', $current), $postedVersion)) {
                throw new RuntimeException('다른 요청에서 파일이 변경되었습니다. 최신 내용을 다시 불러와 주세요.');
            }

            $directory = dirname($personFile);
            $temporaryFile = @tempnam($directory, '.person-');
            if ($temporaryFile === false || dirname($temporaryFile) !== $directory
                || @file_put_contents($temporaryFile, $encoded) !== strlen($encoded)) {
                throw new RuntimeException('임시 파일을 저장하지 못했습니다. 폴더의 쓰기 권한을 확인해 주세요.');
            }
            if (DIRECTORY_SEPARATOR === '/' && !@chmod($temporaryFile, fileperms($personFile) & 0777)) {
                throw new RuntimeException('임시 파일의 접근 권한을 설정하지 못했습니다.');
            }
            if (!@rename($temporaryFile, $personFile)) {
                throw new RuntimeException('person.json을 갱신하지 못했습니다. 파일의 쓰기 권한을 확인해 주세요.');
            }
            $temporaryFile = false;
        } finally {
            if ($temporaryFile !== false) {
                @unlink($temporaryFile);
            }
            fclose($lock);
        }

        $personGraph = $candidateGraph;
        $personDraft = null;
        $personVersion = hash('sha256', $encoded);
        $personMessage = 'person.json에 저장했습니다.';
    } catch (RuntimeException | JsonException $error) {
        $personError = $error->getMessage();
    }
}
$personPageData = json_encode([
    'graph' => $personDraft ?? $personGraph,
    'types' => $personTypes,
    'hasDraft' => $personDraft !== null,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
?>
<section class="container py-3" aria-labelledby="personEditorHeading">
    <h1 id="personEditorHeading" class="h3 mb-3">인물 관계 데이터</h1>
    <?php if ($personError !== ''): ?>
        <p class="alert alert-danger" role="alert"><?= $personEscape($personError) ?></p>
    <?php elseif ($personMessage !== ''): ?>
        <p class="alert alert-success" role="status"><?= $personEscape($personMessage) ?></p>
    <?php endif; ?>

    <form id="personAddForm" class="row g-2 mb-3 align-items-end">
        <div class="col-12 col-sm">
            <label for="personName" class="form-label">인물 추가</label>
            <input type="text" class="form-control" id="personName" placeholder="이름" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success" disabled>등록</button>
        </div>
    </form>

    <form id="personLinkForm" class="row g-2 mb-3 align-items-end">
        <div class="col-12 col-md">
            <label for="personSource" class="form-label">출발 인물</label>
            <select id="personSource" class="form-select" required></select>
        </div>
        <span class="col-auto pb-2 d-none d-md-block" aria-hidden="true">→</span>
        <div class="col-12 col-md">
            <label for="personTarget" class="form-label">도착 인물</label>
            <select id="personTarget" class="form-select" required></select>
        </div>
        <div class="col-12 col-md">
            <label for="personRelationType" class="form-label">관계</label>
            <select id="personRelationType" class="form-select" required>
                <option value="">관계 선택</option>
                <?php foreach ($personTypes as $type => $detail): ?>
                    <option value="<?= $personEscape($type) ?>"><?= $personEscape($detail['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-success" disabled>등록</button>
        </div>
    </form>

    <p id="personEditorStatus" class="small mb-2" role="status"></p>
    <form id="personSaveForm" class="mb-2 d-flex justify-content-end" action="index.php?cmd=json" method="post">
        <input type="hidden" name="csrf_token" value="<?= $personEscape($personToken) ?>">
        <input type="hidden" name="person_version" value="<?= $personEscape($personVersion) ?>">
        <input type="hidden" name="person_graph" id="personGraphPayload">
        <button type="submit" class="btn btn-outline-success" disabled>현재까지의 내용을 저장하기</button>
    </form>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th scope="col">출발 인물</th>
                    <th scope="col">도착 인물</th>
                    <th scope="col">관계</th>
                </tr>
            </thead>
            <tbody id="personRelationshipRows"></tbody>
        </table>
    </div>
</section>

<script type="application/json" id="personEditorData"><?= $personPageData ?></script>
<script>
(() => {
    const {graph, types, hasDraft} = JSON.parse(document.getElementById('personEditorData').textContent);
    const addForm = document.getElementById('personAddForm');
    const linkForm = document.getElementById('personLinkForm');
    const saveForm = document.getElementById('personSaveForm');
    const nameInput = document.getElementById('personName');
    const source = document.getElementById('personSource');
    const target = document.getElementById('personTarget');
    const relationType = document.getElementById('personRelationType');
    const rows = document.getElementById('personRelationshipRows');
    const status = document.getElementById('personEditorStatus');
    const saveButton = saveForm.querySelector('button');
    const sortByName = new Intl.Collator('ko');

    function nextId(items, prefix) {
        const ids = new Set(items.map(item => item.id));
        let number = items.length + 1;
        while (ids.has(prefix + number)) {
            number++;
        }
        return prefix + number;
    }

    function renderPeople() {
        const sorted = [...graph.nodes].sort((a, b) => sortByName.compare(a.title, b.title));
        const counts = new Map();
        for (const person of sorted) {
            counts.set(person.title, (counts.get(person.title) ?? 0) + 1);
        }
        for (const select of [source, target]) {
            const previous = select.value;
            select.replaceChildren(new Option('인물 선택', ''));
            for (const person of sorted) {
                const label = counts.get(person.title) > 1 ? person.title + ' (' + person.id + ')' : person.title;
                select.add(new Option(label, person.id));
            }
            select.value = previous;
            if (select.selectedIndex < 0) {
                select.selectedIndex = 0;
            }
        }
        linkForm.querySelector('button').disabled = sorted.length < 2;
    }

    function renderTable() {
        const names = new Map(graph.nodes.map(person => [person.id, person.title]));
        rows.replaceChildren();
        for (const link of graph.relationships) {
            const row = rows.insertRow();
            row.insertCell().textContent = names.get(link.source);
            row.insertCell().textContent = names.get(link.target);
            row.insertCell().textContent = types[link.type].title;
        }
        if (graph.relationships.length === 0) {
            const cell = rows.insertRow().insertCell();
            cell.colSpan = 3;
            cell.className = 'text-center';
            cell.textContent = '등록된 관계가 없습니다.';
        }
    }

    function showStatus(message, danger = false) {
        status.textContent = message;
        status.classList.toggle('text-danger', danger);
    }

    addForm.addEventListener('submit', event => {
        event.preventDefault();
        const name = nameInput.value.trim();
        if (!name) {
            showStatus('이름을 입력해 주세요.', true);
            nameInput.focus();
            return;
        }
        graph.nodes.push({id: nextId(graph.nodes, 'p'), nodeType: 'Person', title: name});
        renderPeople();
        addForm.reset();
        nameInput.focus();
        saveButton.disabled = false;
        showStatus('인물을 추가했습니다. 파일에 반영하려면 저장해 주세요.');
    });

    linkForm.addEventListener('submit', event => {
        event.preventDefault();
        const type = relationType.value;
        if (!source.value || !target.value || !Object.hasOwn(types, type)) {
            showStatus('출발 인물, 도착 인물, 관계를 선택해 주세요.', true);
            return;
        }
        if (source.value === target.value) {
            showStatus('서로 다른 두 인물을 선택해 주세요.', true);
            return;
        }
        graph.relationships.push({
            id: nextId(graph.relationships, 'r'),
            source: source.value,
            target: target.value,
            type,
            label: types[type].label,
            directed: types[type].directed,
        });
        renderTable();
        linkForm.reset();
        saveButton.disabled = false;
        showStatus('관계를 추가했습니다. 파일에 반영하려면 저장해 주세요.');
    });

    saveForm.addEventListener('submit', () => {
        document.getElementById('personGraphPayload').value = JSON.stringify(graph);
    });

    renderPeople();
    renderTable();
    addForm.querySelector('button').disabled = false;
    saveButton.disabled = !hasDraft;
})();
</script>
