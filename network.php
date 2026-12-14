<style>
    .person-network { width: min(100%, 68rem); min-width: 0; color: #19342b; }
    .person-network h1 { margin: 0 0 .65rem; font-size: clamp(1.45rem, 3vw, 2.05rem); }
    .person-network-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .65rem 1rem;
        margin-bottom: .75rem;
    }
    .person-network-legend { display: flex; flex-wrap: wrap; gap: .35rem 1rem; margin: 0; padding: 0; list-style: none; }
    .person-network-legend li { display: flex; align-items: center; gap: .4rem; font-size: .875rem; }
    .person-network-legend li::before {
        content: "";
        width: 1.3rem;
        height: 3px;
        border-radius: 2px;
        background: var(--line);
    }
    .person-network-stage {
        overflow: hidden;
        position: relative;
        border: 1px solid #cddfd4;
        border-radius: 1rem;
        background: radial-gradient(circle, #d9e6de 1px, transparent 1px) 0 0 / 20px 20px #f8fcf9;
    }
    .person-network svg {
        display: block;
        width: 100%;
        height: clamp(23rem, 57vh, 35rem);
        cursor: grab;
        touch-action: none;
        user-select: none;
    }
    .person-network svg:active { cursor: grabbing; }
    .person-network-status { position: absolute; top: 1rem; left: 1rem; margin: 0; }
    .person-network-hint { margin: .65rem 0 0; color: #426255; font-size: .875rem; }
    .person-network .son { --line: #c73540; }
    .person-network .friend { --line: #2563bf; }
    .person-network .student { --line: #21834d; }
</style>

<section class="person-network" aria-labelledby="personNetworkTitle">
    <h1 id="personNetworkTitle">인물 관계망</h1>
    <div class="person-network-toolbar">
        <ul class="person-network-legend" aria-label="관계 색상">
            <li class="son">부모–자식</li>
            <li class="friend">친구</li>
            <li class="student">사제</li>
        </ul>
        <div id="personNetworkTools" class="btn-group btn-group-sm" role="group" aria-label="관계망 화면 조절">
            <button type="button" class="btn btn-outline-success" data-zoom="in" disabled>확대</button>
            <button type="button" class="btn btn-outline-success" data-zoom="out" disabled>축소</button>
            <button type="button" class="btn btn-outline-success" data-zoom="reset" disabled>초기 위치</button>
        </div>
    </div>

    <div class="person-network-stage">
        <svg id="personNetworkGraph" role="img" aria-label="인물 노드와 관계 링크"
             aria-describedby="personNetworkHint"></svg>
        <p id="personNetworkStatus" class="person-network-status" role="status">관계망을 불러오는 중입니다.</p>
    </div>
    <p id="personNetworkHint" class="person-network-hint">마우스 휠로 확대·축소하고, 배경을 드래그해 이동할 수 있습니다.</p>
</section>

<script src="https://cdn.jsdelivr.net/npm/d3@7.9.0/dist/d3.min.js"></script>
<script>
(async () => {
    const svgElement = document.getElementById('personNetworkGraph');
    const status = document.getElementById('personNetworkStatus');
    const tools = document.getElementById('personNetworkTools');
    const colors = {
        HAS_SON: '#c73540',
        FRIEND_OF: '#2563bf',
        HAS_STUDENT: '#21834d',
    };
    const otherColor = '#687d76';

    try {
        if (!window.d3) {
            throw new Error('D3를 불러오지 못했습니다. 인터넷 연결을 확인해 주세요.');
        }

        const data = await d3.json('person.json');
        if (!Array.isArray(data?.nodes) || !Array.isArray(data?.relationships) || !data.nodes.length) {
            throw new Error('person.json에서 인물 데이터를 찾을 수 없습니다.');
        }

        const nodes = data.nodes.map(node => ({
            ...node,
            width: Math.max(104, Array.from(node.title).length * 18 + 26),
            height: 42,
        }));
        const links = data.relationships.map(link => ({
            ...link,
            color: colors[link.type] ?? otherColor,
        }));
        const simulation = d3.forceSimulation(nodes)
            .force('link', d3.forceLink(links).id(node => node.id).distance(155))
            .force('charge', d3.forceManyBody().strength(-365))
            .force('collision', d3.forceCollide(node => Math.hypot(node.width, node.height) / 2 + 13))
            .force('center', d3.forceCenter(0, 0))
            .stop();

        simulation.tick(300);

        const svg = d3.select(svgElement);
        const defs = svg.append('defs');
        const markerTypes = [...new Set(links.filter(link => link.directed).map(link => link.type))];
        const markers = new Map(markerTypes.map((type, index) => [type, 'personNetworkArrow' + index]));
        for (const [type, id] of markers) {
            defs.append('marker')
                .attr('id', id)
                .attr('viewBox', '0 0 10 10')
                .attr('refX', 9)
                .attr('refY', 5)
                .attr('markerWidth', 8)
                .attr('markerHeight', 8)
                .attr('markerUnits', 'userSpaceOnUse')
                .attr('orient', 'auto')
                .append('path')
                .attr('d', 'M 0 0 L 10 5 L 0 10 Z')
                .attr('fill', colors[type] ?? otherColor);
        }

        const viewport = svg.append('g');
        const zoom = d3.zoom()
            .extent(() => [[0, 0], [svgElement.clientWidth, svgElement.clientHeight]])
            .scaleExtent([0.25, 5])
            .on('zoom', event => viewport.attr('transform', event.transform));
        svg.call(zoom);

        function edgePoint(node, other, padding) {
            const dx = other.x - node.x;
            const dy = other.y - node.y;
            const factor = 1 / Math.max(
                Math.abs(dx) / (node.width / 2 + padding),
                Math.abs(dy) / (node.height / 2 + padding),
                0.000001
            );
            return [node.x + dx * factor, node.y + dy * factor];
        }

        viewport.append('g').attr('class', 'network-links')
            .selectAll('line').data(links).join('line')
            .attr('x1', link => edgePoint(link.source, link.target, 2)[0])
            .attr('y1', link => edgePoint(link.source, link.target, 2)[1])
            .attr('x2', link => edgePoint(link.target, link.source, 3)[0])
            .attr('y2', link => edgePoint(link.target, link.source, 3)[1])
            .attr('stroke', link => link.color)
            .attr('stroke-width', 2.5)
            .attr('marker-end', link => link.directed ? 'url(#' + markers.get(link.type) + ')' : null)
            .append('title')
            .text(link => link.source.title + ' · ' + link.label + ' · ' + link.target.title);

        const node = viewport.append('g').attr('class', 'network-nodes')
            .selectAll('g').data(nodes).join('g')
            .attr('transform', item => 'translate(' + item.x + ',' + item.y + ')');

        node.append('rect')
            .attr('x', item => -item.width / 2)
            .attr('y', item => -item.height / 2)
            .attr('width', item => item.width)
            .attr('height', item => item.height)
            .attr('rx', 12)
            .attr('fill', '#fff')
            .attr('stroke', '#46705d')
            .attr('stroke-width', 1.5);

        node.append('text')
            .attr('text-anchor', 'middle')
            .attr('dominant-baseline', 'central')
            .attr('font-size', 16)
            .attr('font-weight', 600)
            .attr('fill', '#19342b')
            .text(item => item.title);

        const left = d3.min(nodes, item => item.x - item.width / 2);
        const right = d3.max(nodes, item => item.x + item.width / 2);
        const top = d3.min(nodes, item => item.y - item.height / 2);
        const bottom = d3.max(nodes, item => item.y + item.height / 2);

        function fit() {
            const {width, height} = svgElement.getBoundingClientRect();
            const scale = Math.max(0.25, Math.min(1.15, (width - 36) / (right - left), (height - 36) / (bottom - top)));
            const transform = d3.zoomIdentity
                .translate(width / 2, height / 2)
                .scale(scale)
                .translate(-(left + right) / 2, -(top + bottom) / 2);
            svg.call(zoom.transform, transform);
        }

        fit();
        new ResizeObserver(fit).observe(svgElement);
        tools.querySelectorAll('button').forEach(button => {
            button.disabled = false;
            button.addEventListener('click', () => {
                const action = button.dataset.zoom;
                if (action === 'reset') {
                    fit();
                } else {
                    svg.call(zoom.scaleBy, action === 'in' ? 1.25 : 0.8);
                }
            });
        });
        status.hidden = true;
    } catch (error) {
        status.textContent = /^(D3|person\.json)/.test(error.message)
            ? error.message
            : '관계망을 표시하지 못했습니다. person.json 파일을 확인해 주세요.';
    }
})();
</script>
