<?php
$ngramOptions = [
    'ngram_min' => ['label' => '최소 그램', 'default' => 1, 'min' => 1, 'step' => 1],
    'ngram_max' => ['label' => '최대 그램', 'default' => 4, 'min' => 1, 'step' => 1],
    'ngram_min_count' => ['label' => '최소 출현 횟수', 'default' => 2, 'min' => 1, 'step' => 1],
    'ngram_rows' => ['label' => '표시 줄 수', 'default' => 30, 'min' => 10, 'step' => 10],
];
$ngramSubmitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$ngramSample = <<<'TEXT'
정부는 통합 대한항공의 출범에 따른 항공 안전관리와 승객 서비스 유지에도 만전을 기한다는 방침이다.
두 항공사가 각각 운영해 온 인력과 장비, 시설, 운항관리체계 등을 하나로 통합하는 과정에서 안전관리의 공백이 발생하지 않도록 지속적인 감독에 나설 계획이다.
홍 장관은 “두 회사의 인력과 장비, 시설을 하나의 안전운항체계로 합치는 과정은 국토교통부가 항공안전법에 따라 검사했다”며 “출범한 뒤에도 안전관리에 빈틈이 없는지 계속 점검하겠다”고 강조했다.
항공사 통합이 단순한 기업 간 결합을 넘어 운항과 정비, 인력 운영 등 항공산업 전반에 걸친 변화인 만큼 안전운항체계의 안정적인 정착이 통합 항공사의 주요 과제가 될 전망이다.
▲ 17일 인천국제공항에서 열린 통합 대한항공 출범식에 참석한 주요 인사들이 행사 진행을 지켜보고 있다. 홍지선 국토교통부 장관은 이날 출범식에 참석해 안전운항체계 확립과 노사 화합, 승객 서비스 수준 유지를 당부했다. (사진, 홍지선 국토부장관 SNS 갈무리)
통합 대한항공 출범 이후에도 기존 아시아나항공의 예약·발권 시스템을 이전하는 작업은 당분간 이어질 예정이다.
이에 따라 정부는 시스템 통합 과정에서 기존 아시아나항공 이용객들이 불편을 겪지 않도록 서비스 수준을 유지해 줄 것을 대한항공 측에 당부했다.
홍 장관은 “그 과정에서 승객이 불편을 떠안지 않도록 서비스 수준을 지켜 달라고 당부했다”며 “아시아나 항공권을 갖고 계신 분들은 탑승 전에 바뀐 편명을 한 번 확인해 달라”고 안내했다.
이어 “바뀐 건 편명뿐이라고 느끼실 수 있도록, 국토부가 승객의 자리에서 계속 살피겠다”고 덧붙였다.
38년간 대한항공과 함께 대한민국 국적 항공사의 양대 축을 형성해 온 아시아나항공은 이날 통합 대한항공의 출범으로 독자적인 운항 역사를 마무리하게 됐다.
이번 통합은 국내 항공산업의 구조적 변화를 가져오는 동시에 국제 항공시장에서 국적 항공사의 경쟁력을 강화하는 계기가 될 것으로 기대된다.
다만 양사 임직원 간의 조직문화 융합과 고용 안정, 항공 안전관리, 소비자 선택권 보장, 항공 서비스 품질 유지 등은 통합 대한항공이 앞으로 해결해야 할 주요 과제로 꼽힌다.
6년에 걸친 통합 준비 끝에 공식 출범한 통합 대한항공이 대한민국 항공산업의 경쟁력을 높이고 노사와 소비자가 함께 상생하는 성공적인 통합 모델로 자리 잡을 수 있을지 주목된다.
TEXT;
$ngramInput = $ngramSubmitted ? ($_POST['ngram_text'] ?? '') : $ngramSample;
$ngramText = is_string($ngramInput) ? $ngramInput : '';
$ngramEscape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$ngramRankings = [];
$ngramRowCount = 0;
$ngramError = '';

$ngramValues = [];
foreach ($ngramOptions as $field => $option) {
    $input = $_POST[$field] ?? (string) $option['default'];
    $ngramValues[$field] = is_string($input) ? $input : '';
}

if ($ngramSubmitted) {
    $settings = [];
    foreach ($ngramOptions as $field => $option) {
        $value = filter_var($ngramValues[$field], FILTER_VALIDATE_INT, ['options' => ['min_range' => $option['min']]]);
        if ($value === false || ($value - $option['min']) % $option['step'] !== 0) {
            $ngramError = $field === 'ngram_rows'
                ? '표시 줄 수는 10 이상이며 10단위로 입력해 주세요.'
                : $option['label'] . '에 1 이상의 정수를 입력해 주세요.';
            break;
        }
        $settings[$field] = $value;
    }
    if ($ngramError === '' && $settings['ngram_min'] > $settings['ngram_max']) {
        $ngramError = '최소 그램은 최대 그램보다 클 수 없습니다.';
    }
}

if ($ngramSubmitted && $ngramError === '') {
    // 허용된 문자만 이어진 부분을 추출합니다. 기호와 공백은 조각을 나눕니다.
    $ngramPieceCount = preg_match_all('/(?:(?=\p{L})[\p{Hangul}\p{Han}]|[A-Za-z\p{Nd}])+/u', $ngramText, $ngramMatches);

    if ($ngramPieceCount === false) {
        $ngramError = '입력한 텍스트를 UTF-8로 읽을 수 없습니다.';
    } elseif ($ngramPieceCount === 0) {
        $ngramError = '분석할 글자가 있는 텍스트를 입력해 주세요.';
    } else {
        $pieces = [];
        $longest = 0;
        foreach ($ngramMatches[0] as $piece) {
            $length = preg_match_all('/\X/u', $piece, $matches);
            $longest = max($longest, $length);
            if ($length >= $settings['ngram_min']) {
                $pieces[] = ['characters' => $matches[0], 'length' => $length];
            }
        }

        $lastSize = min($settings['ngram_max'], $longest);
        for ($size = $settings['ngram_min']; $size <= $lastSize; $size++) {
            $frequencies = [];
            foreach ($pieces as $piece) {
                for ($offset = 0; $offset + $size <= $piece['length']; $offset++) {
                    $gram = implode('', array_slice($piece['characters'], $offset, $size));
                    $frequencies[$gram] = ($frequencies[$gram] ?? 0) + 1;
                }
            }

            $frequencies = array_filter(
                $frequencies,
                static fn (int $count): bool => $count >= $settings['ngram_min_count']
            );
            if ($frequencies === []) {
                // 더 긴 그램의 출현 횟수는 그 앞부분의 출현 횟수를 넘을 수 없습니다.
                break;
            }

            // PHP 8에서는 빈도가 같은 항목의 첫 등장 순서가 유지됩니다.
            arsort($frequencies, SORT_NUMERIC);
            $top = array_slice($frequencies, 0, $settings['ngram_rows'], true);
            $ngramRankings[$size] = array_map(null, array_keys($top), array_values($top));
            $ngramRowCount = max($ngramRowCount, count($top));
        }

        if ($ngramRowCount === 0) {
            $ngramError = '선택한 그램 범위와 최소 출현 횟수에 맞는 결과가 없습니다.';
        }
    }
}
$ngramGraph = [];
if ($ngramRowCount > 0) {
    $firstSize = $settings['ngram_min'];
    foreach ($ngramRankings as $size => $ranking) {
        foreach ($ranking as [$gram, $count]) {
            $gram = (string) $gram;
            preg_match_all('/\X/u', $gram, $matches);
            $characters = $matches[0];
            $prefixes = [];
            $prefix = '';
            foreach ($characters as $character) {
                $prefix .= $character;
                $prefixes[] = $prefix;
            }

            for ($level = $firstSize; $level <= $size; $level++) {
                $prefix = $prefixes[$level - 1];
                $ngramGraph[$prefix] ??= [
                    'label' => $prefix,
                    'parent' => $level === $firstSize ? null : $prefixes[$level - 2],
                    'size' => $level,
                    'count' => 0,
                ];
            }
            $ngramGraph[$gram]['count'] = $count;
        }
    }

    // 순위 밖의 접두 그램도 연결에 필요하면 원문에서 실제 빈도를 계산합니다.
    $missingBySize = [];
    foreach ($ngramGraph as $node) {
        if ($node['count'] === 0) {
            $missingBySize[$node['size']][$node['label']] = true;
        }
    }
    foreach ($missingBySize as $size => $missing) {
        foreach ($pieces as $piece) {
            for ($offset = 0; $offset + $size <= $piece['length']; $offset++) {
                $prefix = implode('', array_slice($piece['characters'], $offset, $size));
                if (isset($missing[$prefix])) {
                    $ngramGraph[$prefix]['count']++;
                }
            }
        }
    }
}
?>
<section class="w-100 py-2" style="max-width: 72rem" aria-labelledby="ngramTitle">
    <h1 id="ngramTitle" class="h3 mb-3">문자 N그램 빈도 분석</h1>

    <form action="index.php?cmd=ngram" method="post" class="mb-3">
        <div class="row g-2 mb-3">
            <?php foreach ($ngramOptions as $field => $option): ?>
                <div class="col-6 col-md-3">
                    <label for="<?= $field ?>" class="form-label"><?= $option['label'] ?></label>
                    <input type="number" id="<?= $field ?>" name="<?= $field ?>" class="form-control"
                           min="<?= $option['min'] ?>" step="<?= $option['step'] ?>"
                           value="<?= $ngramEscape($ngramValues[$field]) ?>" required>
                </div>
            <?php endforeach; ?>
        </div>
        <label for="ngramText" class="form-label">분석할 텍스트</label>
        <div class="d-flex align-items-stretch gap-2">
            <textarea id="ngramText" name="ngram_text" class="form-control" style="min-width: 0; resize: vertical"
                      rows="12" required>
<?= $ngramEscape($ngramText) ?></textarea>
            <button type="submit" class="btn btn-success flex-shrink-0">분석</button>
        </div>
    </form>

    <?php if ($ngramError !== ''): ?>
        <p class="alert alert-warning" role="alert"><?= $ngramEscape($ngramError) ?></p>
    <?php elseif ($ngramRowCount > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle border">
                <caption class="caption-top">그램별 빈도 순위 (<?= number_format($ngramRowCount) ?>줄)</caption>
                <thead class="table-success">
                    <tr>
                        <th scope="col" class="text-end text-nowrap">순서</th>
                        <?php foreach (array_keys($ngramRankings) as $size): ?>
                            <th scope="col" class="text-nowrap"><?= $size ?>그램</th>
                            <th scope="col" class="text-end text-nowrap"><?= $size ?>그램 횟수</th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($rank = 0; $rank < $ngramRowCount; $rank++): ?>
                        <tr>
                            <th scope="row" class="text-end"><?= $rank + 1 ?></th>
                            <?php foreach ($ngramRankings as $ranking): ?>
                                <?php $entry = $ranking[$rank] ?? null; ?>
                                <td style="overflow-wrap: anywhere"><?= $entry === null ? '' : $ngramEscape((string) $entry[0]) ?></td>
                                <td class="text-end"><?= $entry === null ? '' : number_format($entry[1]) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>

        <section class="mt-4" aria-labelledby="ngramGraphTitle">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h4 mb-0" id="ngramGraphTitle">N그램 확장 관계망</h2>
                <button type="button" class="btn btn-outline-success btn-sm" id="ngramGraphFit" disabled>전체 맞춤</button>
            </div>
            <p class="small text-body-secondary mb-2" id="ngramGraphHint">오른쪽으로 갈수록 한 글자씩 늘어납니다. 오른쪽 그램이 자주 나올수록 연결선이 두껍습니다.</p>
            <div class="border rounded-3 bg-white overflow-hidden">
                <svg id="ngramGraph" role="img" aria-labelledby="ngramGraphTitle ngramGraphHint"
                     style="display: block; width: 100%; height: clamp(22rem, 62vh, 38rem); cursor: grab; touch-action: none"></svg>
            </div>
            <p id="ngramGraphStatus" class="small text-danger mt-2 mb-0" role="status" hidden></p>
        </section>
        <script type="application/json" id="ngramGraphData"><?= json_encode(array_values($ngramGraph), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) ?></script>
        <script src="https://cdn.jsdelivr.net/npm/d3@7.9.0/dist/d3.min.js"></script>
        <script>
        (() => {
            const graphElement = document.getElementById('ngramGraph');
            const fitButton = document.getElementById('ngramGraphFit');
            const status = document.getElementById('ngramGraphStatus');
            if (!window.d3) {
                status.textContent = '관계망을 표시하려면 D3.js를 불러올 수 있어야 합니다.';
                status.hidden = false;
                return;
            }

            const data = JSON.parse(document.getElementById('ngramGraphData').textContent);
            const rootId = 'root';
            const root = d3.stratify()
                .id(node => node.id)
                .parentId(node => node.parentId)([
                    {id: rootId},
                    ...data.map(node => ({
                        ...node,
                        id: 'gram:' + node.label,
                        parentId: node.parent === null ? rootId : 'gram:' + node.parent,
                    })),
                ]);

            d3.tree().nodeSize([42, 1])(root);
            const nodes = root.descendants().slice(1);
            const links = root.links().filter(link => link.source.depth > 0);

            const columnWidths = [];
            for (const node of nodes) {
                node.boxWidth = Math.max(42, 26 + node.data.size * 15);
                columnWidths[node.depth] = Math.max(columnWidths[node.depth] ?? 0, node.boxWidth);
            }
            const columnOffsets = [0, 0];
            for (let depth = 2; depth < columnWidths.length; depth++) {
                columnOffsets[depth] = columnOffsets[depth - 1] + columnWidths[depth - 1] + 50;
            }
            for (const node of nodes) {
                node.y = columnOffsets[node.depth] + columnWidths[node.depth] / 2;
            }

            const svg = d3.select(graphElement);
            const viewport = svg.append('g');
            const greatestCount = d3.max(links, link => link.target.data.count) ?? 1;
            const linkWidth = count => 1 + 7 * Math.sqrt(count / greatestCount);
            const path = d3.linkHorizontal().x(point => point[0]).y(point => point[1]);
            const format = new Intl.NumberFormat('ko-KR');

            viewport.append('g').attr('class', 'ngram-graph-links')
                .selectAll('path').data(links).join('path')
                .attr('d', link => path({
                    source: [link.source.y + link.source.boxWidth / 2, link.source.x],
                    target: [link.target.y - link.target.boxWidth / 2, link.target.x],
                }))
                .attr('fill', 'none').attr('stroke', '#4b9a77').attr('stroke-opacity', 0.78)
                .attr('stroke-width', link => linkWidth(link.target.data.count))
                .append('title')
                .text(link => link.source.data.label + ' → ' + link.target.data.label + ' · '
                    + format.format(link.target.data.count) + '회');

            const boxes = viewport.append('g').attr('class', 'ngram-graph-nodes')
                .selectAll('g').data(nodes).join('g')
                .attr('transform', node => 'translate(' + node.y + ',' + node.x + ')');

            boxes.append('rect')
                .attr('x', node => -node.boxWidth / 2).attr('y', -15)
                .attr('width', node => node.boxWidth).attr('height', 30).attr('rx', 8)
                .attr('fill', '#f0faf4').attr('stroke', '#45886a');
            boxes.append('text')
                .attr('text-anchor', 'middle').attr('dominant-baseline', 'central')
                .attr('font-size', 14).attr('fill', '#214638')
                .text(node => node.data.label);
            boxes.append('title')
                .text(node => node.data.label + ' · ' + format.format(node.data.count) + '회');

            const zoom = d3.zoom()
                .extent(() => [[0, 0], [graphElement.clientWidth, graphElement.clientHeight]])
                .scaleExtent([0.001, 5])
                .on('zoom', event => viewport.attr('transform', event.transform));
            svg.call(zoom);

            const left = d3.min(nodes, node => node.y - node.boxWidth / 2);
            const right = d3.max(nodes, node => node.y + node.boxWidth / 2);
            const top = d3.min(nodes, node => node.x - 15);
            const bottom = d3.max(nodes, node => node.x + 15);
            function fit() {
                const width = graphElement.clientWidth;
                const height = graphElement.clientHeight;
                const scale = Math.min(1.35, Math.max(1, width - 36) / (right - left),
                    Math.max(1, height - 36) / (bottom - top));
                svg.call(zoom.transform, d3.zoomIdentity.translate(width / 2, height / 2).scale(scale)
                    .translate(-(left + right) / 2, -(top + bottom) / 2));
            }

            fit();
            fitButton.disabled = false;
            fitButton.addEventListener('click', fit);
        })();
        </script>
    <?php endif; ?>
</section>
