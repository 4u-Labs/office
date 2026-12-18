/**
 * VisioClone Engine v2.0 — Interactive SVG Diagram Studio (Flowchart, BPMN, Org, Cloud, UML),
 * Ports & Smart Connectors, Snap Guides, Templates, Mermaid Parser, .VSDX Export & OfficeCloud.
 */
(function (global) {
    'use strict';

    const STENCILS = {
        flowchart: [
            { shape: 'rect', pt: 'Processo', en: 'Process', w: 140, h: 64, fill: '#eff6ff', stroke: '#2563eb' },
            { shape: 'diamond', pt: 'Decisão', en: 'Decision', w: 130, h: 86, fill: '#fef3c7', stroke: '#d97706' },
            { shape: 'pill', pt: 'Início / Fim', en: 'Start / End', w: 130, h: 52, fill: '#dcfce7', stroke: '#059669' },
            { shape: 'parallelogram', pt: 'Dados E/S', en: 'Data I/O', w: 140, h: 60, fill: '#f3e8ff', stroke: '#7c3aed' },
            { shape: 'document', pt: 'Documento', en: 'Document', w: 130, h: 70, fill: '#fff1f2', stroke: '#e11d48' },
            { shape: 'cylinder', pt: 'Banco Dados', en: 'Database', w: 110, h: 78, fill: '#e0f2fe', stroke: '#0284c7' }
        ],
        bpmn: [
            { shape: 'circle', pt: 'Evento Início', en: 'Start Event', w: 64, h: 64, fill: '#dcfce7', stroke: '#16a34a' },
            { shape: 'roundRect', pt: 'Tarefa BPMN', en: 'BPMN Task', w: 150, h: 68, fill: '#dbeafe', stroke: '#1d4ed8' },
            { shape: 'diamond', pt: 'Gateway (X)', en: 'Gateway', w: 84, h: 84, fill: '#fef9c3', stroke: '#ca8a04' },
            { shape: 'circleBold', pt: 'Evento Fim', en: 'End Event', w: 64, h: 64, fill: '#fee2e2', stroke: '#dc2626' }
        ],
        org: [
            { shape: 'roundRect', pt: 'Diretoria', en: 'Executive', w: 160, h: 66, fill: '#1e3a8a', stroke: '#1e40af', textColor: '#ffffff' },
            { shape: 'roundRect', pt: 'Gerência', en: 'Manager', w: 150, h: 62, fill: '#2563eb', stroke: '#1d4ed8', textColor: '#ffffff' },
            { shape: 'rect', pt: 'Equipe / Analista', en: 'Team Member', w: 140, h: 58, fill: '#f1f5f9', stroke: '#475569' }
        ],
        cloud: [
            { shape: 'cloud', pt: 'Internet / Cloud', en: 'Cloud', w: 150, h: 86, fill: '#e0f2fe', stroke: '#0284c7' },
            { shape: 'roundRect', pt: 'Servidor / API', en: 'Server / API', w: 136, h: 64, fill: '#f1f5f9', stroke: '#334155' },
            { shape: 'cylinder', pt: 'Database', en: 'Database', w: 110, h: 78, fill: '#ede9fe', stroke: '#6d28d9' },
            { shape: 'circle', pt: 'Usuário', en: 'User', w: 72, h: 72, fill: '#fef3c7', stroke: '#d97706' },
            { shape: 'diamond', pt: 'Firewall / WAF', en: 'Firewall', w: 100, h: 78, fill: '#fee2e2', stroke: '#dc2626' }
        ],
        uml: [
            { shape: 'umlClass', pt: 'Classe UML', en: 'UML Class', w: 160, h: 92, fill: '#ffffff', stroke: '#334155' },
            { shape: 'circle', pt: 'Ator / Caso', en: 'Actor', w: 76, h: 76, fill: '#f8fafc', stroke: '#475569' },
            { shape: 'pill', pt: 'Interface', en: 'Interface', w: 136, h: 52, fill: '#ecfeff', stroke: '#0891b2' },
            { shape: 'document', pt: 'Nota UML', en: 'UML Note', w: 140, h: 66, fill: '#fef9c3', stroke: '#ca8a04' }
        ]
    };

    function xmlEsc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function autoLabelLines(text, maxChars = 18) {
        const words = String(text || '').split(/\s+/);
        const lines = [];
        let cur = '';
        words.forEach(w => {
            if ((cur + ' ' + w).trim().length > maxChars && cur) {
                lines.push(cur);
                cur = w;
            } else {
                cur = (cur ? cur + ' ' : '') + w;
            }
        });
        if (cur) lines.push(cur);
        return lines.slice(0, 3);
    }

    const VisioEngine = {
        STENCILS,
        diagram: {
            title: 'Fluxograma1',
            nodes: [],
            edges: []
        },
        selectedNodeId: null,
        selectedEdgeId: null,
        pendingConnectFrom: null, // { nodeId, port }
        undoStack: [],
        redoStack: [],
        zoom: 1,
        snapGrid: 10,
        edgeStyle: 'orthogonal', // orthogonal | curved
        cloudDocId: null,

        isEn() { return localStorage.getItem('office_lang') === 'en'; },
        t(pt, en) { return this.isEn() ? en : pt; },

        init() {
            const raw = localStorage.getItem('visioclone_diagram_v1');
            if (raw) {
                try {
                    const p = JSON.parse(raw);
                    if (p && Array.isArray(p.nodes)) this.diagram = p;
                } catch (_) {}
            }
            if (!this.diagram.nodes.length) {
                this.loadTemplate('salesFlow', false);
            }
            this.pushHistory();
            this.renderAll();
        },

        saveLocal() {
            try { localStorage.setItem('visioclone_diagram_v1', JSON.stringify(this.diagram)); } catch (_) {}
        },

        pushHistory() {
            const snap = JSON.stringify(this.diagram);
            if (this.undoStack[this.undoStack.length - 1] === snap) return;
            this.undoStack.push(snap);
            if (this.undoStack.length > 40) this.undoStack.shift();
            this.redoStack = [];
            this.saveLocal();
        },

        undo() {
            if (this.undoStack.length <= 1) return;
            this.redoStack.push(this.undoStack.pop());
            this.diagram = JSON.parse(this.undoStack[this.undoStack.length - 1]);
            this.selectedNodeId = null;
            this.selectedEdgeId = null;
            this.saveLocal();
            this.renderAll();
        },

        redo() {
            if (!this.redoStack.length) return;
            const next = this.redoStack.pop();
            this.undoStack.push(next);
            this.diagram = JSON.parse(next);
            this.saveLocal();
            this.renderAll();
        },

        // ---------- Starter Templates (4) ----------
        loadTemplate(key, saveHist = true) {
            const t = (pt, en) => this.t(pt, en);
            if (key === 'orgChart') {
                this.diagram = {
                    title: t('Organograma Corporativo', 'Corporate Org Chart'),
                    nodes: [
                        { id: 'n1', shape: 'roundRect', x: 340, y: 40, w: 180, h: 64, label: 'CEO / Diretoria', fill: '#1e3a8a', stroke: '#1e40af', textColor: '#ffffff' },
                        { id: 'n2', shape: 'roundRect', x: 110, y: 170, w: 160, h: 60, label: 'Engenharia', fill: '#2563eb', stroke: '#1d4ed8', textColor: '#ffffff' },
                        { id: 'n3', shape: 'roundRect', x: 350, y: 170, w: 160, h: 60, label: 'Produto & UX', fill: '#2563eb', stroke: '#1d4ed8', textColor: '#ffffff' },
                        { id: 'n4', shape: 'roundRect', x: 590, y: 170, w: 160, h: 60, label: 'Comercial', fill: '#2563eb', stroke: '#1d4ed8', textColor: '#ffffff' }
                    ],
                    edges: [
                        { id: 'e1', from: 'n1', fromPort: 'S', to: 'n2', toPort: 'N', label: '', dashed: false },
                        { id: 'e2', from: 'n1', fromPort: 'S', to: 'n3', toPort: 'N', label: '', dashed: false },
                        { id: 'e3', from: 'n1', fromPort: 'S', to: 'n4', toPort: 'N', label: '', dashed: false }
                    ]
                };
            } else if (key === 'cloudArch') {
                this.diagram = {
                    title: t('Arquitetura Cloud', 'Cloud Architecture'),
                    nodes: [
                        { id: 'n1', shape: 'circle', x: 60, y: 160, w: 80, h: 76, label: 'Usuário', fill: '#fef3c7', stroke: '#d97706', textColor: '#0f172a' },
                        { id: 'n2', shape: 'diamond', x: 220, y: 158, w: 110, h: 80, label: 'WAF / SSL', fill: '#fee2e2', stroke: '#dc2626', textColor: '#0f172a' },
                        { id: 'n3', shape: 'cloud', x: 410, y: 155, w: 150, h: 86, label: 'API Cluster', fill: '#e0f2fe', stroke: '#0284c7', textColor: '#0f172a' },
                        { id: 'n4', shape: 'cylinder', x: 650, y: 160, w: 110, h: 80, label: 'SQLite / DB', fill: '#ede9fe', stroke: '#6d28d9', textColor: '#0f172a' }
                    ],
                    edges: [
                        { id: 'e1', from: 'n1', fromPort: 'E', to: 'n2', toPort: 'W', label: 'HTTPS', dashed: false },
                        { id: 'e2', from: 'n2', fromPort: 'E', to: 'n3', toPort: 'W', label: 'Proxy', dashed: false },
                        { id: 'e3', from: 'n3', fromPort: 'E', to: 'n4', toPort: 'W', label: 'PDO', dashed: true }
                    ]
                };
            } else if (key === 'bpmnOrder') {
                this.diagram = {
                    title: t('Processo BPMN Pedido', 'BPMN Order Flow'),
                    nodes: [
                        { id: 'n1', shape: 'circle', x: 60, y: 170, w: 64, h: 64, label: 'Pedido', fill: '#dcfce7', stroke: '#16a34a', textColor: '#0f172a' },
                        { id: 'n2', shape: 'roundRect', x: 190, y: 168, w: 150, h: 68, label: 'Validar Estoque', fill: '#dbeafe', stroke: '#1d4ed8', textColor: '#0f172a' },
                        { id: 'n3', shape: 'diamond', x: 410, y: 160, w: 84, h: 84, label: 'Disp?', fill: '#fef9c3', stroke: '#ca8a04', textColor: '#0f172a' },
                        { id: 'n4', shape: 'circleBold', x: 580, y: 170, w: 64, h: 64, label: 'Faturar', fill: '#fee2e2', stroke: '#dc2626', textColor: '#0f172a' }
                    ],
                    edges: [
                        { id: 'e1', from: 'n1', fromPort: 'E', to: 'n2', toPort: 'W', label: '', dashed: false },
                        { id: 'e2', from: 'n2', fromPort: 'E', to: 'n3', toPort: 'W', label: '', dashed: false },
                        { id: 'e3', from: 'n3', fromPort: 'E', to: 'n4', toPort: 'W', label: 'Sim', dashed: false }
                    ]
                };
            } else {
                this.diagram = {
                    title: t('Fluxograma de Aprovação', 'Approval Flowchart'),
                    nodes: [
                        { id: 'n1', shape: 'pill', x: 200, y: 36, w: 140, h: 52, label: t('Início', 'Start'), fill: '#dcfce7', stroke: '#059669', textColor: '#0f172a' },
                        { id: 'n2', shape: 'rect', x: 195, y: 130, w: 150, h: 64, label: t('Analisar Proposta', 'Review Proposal'), fill: '#eff6ff', stroke: '#2563eb', textColor: '#0f172a' },
                        { id: 'n3', shape: 'diamond', x: 205, y: 240, w: 130, h: 86, label: t('Aprovado?', 'Approved?'), fill: '#fef3c7', stroke: '#d97706', textColor: '#0f172a' },
                        { id: 'n4', shape: 'pill', x: 60, y: 375, w: 140, h: 52, label: t('Publicar', 'Publish'), fill: '#dcfce7', stroke: '#059669', textColor: '#0f172a' },
                        { id: 'n5', shape: 'document', x: 350, y: 366, w: 140, h: 68, label: t('Revisar Docs', 'Revise Docs'), fill: '#fff1f2', stroke: '#e11d48', textColor: '#0f172a' }
                    ],
                    edges: [
                        { id: 'e1', from: 'n1', fromPort: 'S', to: 'n2', toPort: 'N', label: '', dashed: false },
                        { id: 'e2', from: 'n2', fromPort: 'S', to: 'n3', toPort: 'N', label: '', dashed: false },
                        { id: 'e3', from: 'n3', fromPort: 'W', to: 'n4', toPort: 'N', label: t('Sim', 'Yes'), dashed: false },
                        { id: 'e4', from: 'n3', fromPort: 'E', to: 'n5', toPort: 'N', label: t('Não', 'No'), dashed: true }
                    ]
                };
            }
            if (saveHist) this.pushHistory();
            if (typeof document !== 'undefined') this.renderAll();
        },

        // ---------- Mermaid Parser (Pure Testable Helper) ----------
        parseMermaid(src) {
            const lines = String(src || '').split(/\r?\n/).map(l => l.trim()).filter(l => l && !l.startsWith('%%'));
            let isLR = false;
            const nodeMap = new Map();
            const rawEdges = [];

            const parseNodeToken = (tok) => {
                const t = tok.trim();
                let m;
                if ((m = t.match(/^([A-Za-z0-9_]+)\s*\(\[([^\]]+)\]\)$/))) return { id: m[1], label: m[2], shape: 'pill' };
                if ((m = t.match(/^([A-Za-z0-9_]+)\s*\(\(([^)]+)\)\)$/))) return { id: m[1], label: m[2], shape: 'circle' };
                if ((m = t.match(/^([A-Za-z0-9_]+)\s*\{([^}]+)\}$/))) return { id: m[1], label: m[2], shape: 'diamond' };
                if ((m = t.match(/^([A-Za-z0-9_]+)\s*\[([^\]]+)\]$/))) return { id: m[1], label: m[2], shape: 'rect' };
                if ((m = t.match(/^([A-Za-z0-9_]+)\s*\(([^)]+)\)$/))) return { id: m[1], label: m[2], shape: 'roundRect' };
                const cleanId = t.replace(/[^A-Za-z0-9_]/g, '') || ('N' + (nodeMap.size + 1));
                return { id: cleanId, label: t, shape: 'rect' };
            };

            const ensureNode = (spec) => {
                if (!nodeMap.has(spec.id)) {
                    const colors = {
                        rect: ['#eff6ff', '#2563eb'],
                        roundRect: ['#dbeafe', '#1d4ed8'],
                        diamond: ['#fef3c7', '#d97706'],
                        pill: ['#dcfce7', '#059669'],
                        circle: ['#e0f2fe', '#0284c7']
                    }[spec.shape] || ['#eff6ff', '#2563eb'];
                    nodeMap.set(spec.id, {
                        id: spec.id,
                        shape: spec.shape,
                        label: spec.label,
                        w: spec.shape === 'diamond' ? 130 : 145,
                        h: spec.shape === 'diamond' ? 84 : 60,
                        fill: colors[0],
                        stroke: colors[1],
                        textColor: '#0f172a',
                        x: 0,
                        y: 0
                    });
                } else if (spec.label && spec.label !== spec.id) {
                    const ex = nodeMap.get(spec.id);
                    ex.label = spec.label;
                    if (spec.shape !== 'rect') ex.shape = spec.shape;
                }
            };

            lines.forEach(line => {
                if (/^(graph|flowchart)\s+(LR|RL|TD|TB)/i.test(line)) {
                    if (/\bLR\b/i.test(line)) isLR = true;
                    return;
                }
                // Match A -->|label| B or A -.-> B or A --> B
                const m = line.match(/^(.+?)\s*(-->|-\.->|==>)\s*(?:\|([^|]+)\|)?\s*(.+)$/);
                if (m) {
                    const left = parseNodeToken(m[1]);
                    const right = parseNodeToken(m[4]);
                    ensureNode(left);
                    ensureNode(right);
                    rawEdges.push({
                        from: left.id,
                        to: right.id,
                        label: (m[3] || '').trim(),
                        dashed: m[2].includes('.')
                    });
                }
            });

            // Topological ranking for auto layout
            const nodes = Array.from(nodeMap.values());
            const rank = new Map(nodes.map(n => [n.id, 0]));
            for (let iter = 0; iter < nodes.length; iter++) {
                rawEdges.forEach(e => {
                    rank.set(e.to, Math.max(rank.get(e.to) || 0, (rank.get(e.from) || 0) + 1));
                });
            }
            const groups = new Map();
            nodes.forEach(n => {
                const r = rank.get(n.id) || 0;
                if (!groups.has(r)) groups.set(r, []);
                groups.get(r).push(n);
            });
            groups.forEach((arr, r) => {
                arr.forEach((n, idx) => {
                    if (isLR) {
                        n.x = 40 + r * 185;
                        n.y = 40 + idx * 110;
                    } else {
                        n.x = 40 + idx * 185;
                        n.y = 40 + r * 115;
                    }
                });
            });

            const edges = rawEdges.map((e, i) => ({
                id: 'me_' + (i + 1),
                from: e.from,
                fromPort: isLR ? 'E' : 'S',
                to: e.to,
                toPort: isLR ? 'W' : 'N',
                label: e.label,
                dashed: e.dashed
            }));

            return { nodes, edges };
        },

        importFromMermaid(src) {
            const parsed = this.parseMermaid(src);
            if (!parsed.nodes.length) return alert(this.t('Nenhuma conexão Mermaid encontrada.', 'No Mermaid nodes found.'));
            this.diagram.nodes = parsed.nodes;
            this.diagram.edges = parsed.edges;
            this.selectedNodeId = null;
            this.selectedEdgeId = null;
            this.pushHistory();
            this.renderAll();
        },

        // ---------- Node & Edge Manipulation ----------
        addNodeFromStencil(def, x = 260, y = 160) {
            const id = 'n_' + Date.now().toString(36) + '_' + Math.floor(Math.random() * 999);
            const gx = Math.round(x / this.snapGrid) * this.snapGrid;
            const gy = Math.round(y / this.snapGrid) * this.snapGrid;
            this.diagram.nodes.push({
                id,
                shape: def.shape,
                x: gx,
                y: gy,
                w: def.w || 140,
                h: def.h || 64,
                label: this.t(def.pt, def.en),
                fill: def.fill || '#eff6ff',
                stroke: def.stroke || '#2563eb',
                textColor: def.textColor || '#0f172a'
            });
            this.selectedNodeId = id;
            this.selectedEdgeId = null;
            this.pushHistory();
            this.renderAll();
        },

        getPortXY(node, port) {
            if (!node) return { x: 0, y: 0 };
            if (port === 'N') return { x: node.x + node.w / 2, y: node.y };
            if (port === 'S') return { x: node.x + node.w / 2, y: node.y + node.h };
            if (port === 'W') return { x: node.x, y: node.y + node.h / 2 };
            return { x: node.x + node.w, y: node.y + node.h / 2 }; // E
        },

        buildNodeShapeSvg(n, selected) {
            const f = xmlEsc(n.fill || '#ffffff');
            const st = selected ? '#ef4444' : xmlEsc(n.stroke || '#2563eb');
            const sw = selected ? 3 : 2;
            const w = n.w, h = n.h;
            switch (n.shape) {
                case 'diamond':
                    return `<polygon points="${w / 2},2 ${w - 2},${h / 2} ${w / 2},${h - 2} 2,${h / 2}" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'pill':
                    return `<rect x="2" y="2" width="${w - 4}" height="${h - 4}" rx="${h / 2}" ry="${h / 2}" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'roundRect':
                    return `<rect x="2" y="2" width="${w - 4}" height="${h - 4}" rx="12" ry="12" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'circle':
                case 'circleBold':
                    return `<ellipse cx="${w / 2}" cy="${h / 2}" rx="${w / 2 - 2}" ry="${h / 2 - 2}" fill="${f}" stroke="${st}" stroke-width="${n.shape === 'circleBold' ? 4 : sw}"/>`;
                case 'parallelogram':
                    return `<polygon points="${w * 0.16},2 ${w - 2},2 ${w * 0.84},${h - 2} 2,${h - 2}" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'document':
                    return `<path d="M2,2 H${w - 2} V${h - 12} Q${w * 0.75},${h - 22} ${w / 2},${h - 10} T2,${h - 8} Z" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'cylinder':
                    return `<path d="M2,14 A${w / 2 - 2},10 0 0 1 ${w - 2},14 V${h - 14} A${w / 2 - 2},10 0 0 1 2,${h - 14} Z" fill="${f}" stroke="${st}" stroke-width="${sw}"/><ellipse cx="${w / 2}" cy="14" rx="${w / 2 - 2}" ry="10" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'cloud':
                    return `<path d="M${w * 0.25},${h * 0.78} C${w * 0.08},${h * 0.78} 4,${h * 0.62} ${w * 0.14},${h * 0.45} C${w * 0.14},${h * 0.22} ${w * 0.35},${h * 0.12} ${w * 0.52},${h * 0.2} C${w * 0.65},${h * 0.08} ${w * 0.88},${h * 0.18} ${w * 0.86},${h * 0.42} C${w * 0.98},${h * 0.52} ${w * 0.94},${h * 0.78} ${w * 0.76},${h * 0.78} Z" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
                case 'umlClass':
                    return `<rect x="2" y="2" width="${w - 4}" height="${h - 4}" fill="${f}" stroke="${st}" stroke-width="${sw}"/><line x1="2" y1="26" x2="${w - 2}" y2="26" stroke="${st}" stroke-width="1.5"/><line x1="2" y1="${h * 0.6}" x2="${w - 2}" y2="${h * 0.6}" stroke="${st}" stroke-width="1"/>`;
                case 'rect':
                default:
                    return `<rect x="2" y="2" width="${w - 4}" height="${h - 4}" rx="3" fill="${f}" stroke="${st}" stroke-width="${sw}"/>`;
            }
        },

        renderAll() {
            this.renderCanvas();
            this.renderInspector();
            const titleEl = document.getElementById('visioTitleInput');
            if (titleEl && this.diagram.title && document.activeElement !== titleEl) {
                titleEl.value = this.diagram.title;
            }
        },

        renderCanvas() {
            const svg = document.getElementById('visioSvgCanvas');
            if (!svg) return;
            const nodeMap = new Map(this.diagram.nodes.map(n => [n.id, n]));

            // Edges
            let edgesHtml = '';
            this.diagram.edges.forEach(e => {
                const fn = nodeMap.get(e.from);
                const tn = nodeMap.get(e.to);
                if (!fn || !tn) return;
                const p1 = this.getPortXY(fn, e.fromPort || 'S');
                const p2 = this.getPortXY(tn, e.toPort || 'N');
                let d;
                if (this.edgeStyle === 'curved') {
                    const cx = (p1.x + p2.x) / 2;
                    d = `M${p1.x},${p1.y} C${cx},${p1.y} ${cx},${p2.y} ${p2.x},${p2.y}`;
                } else {
                    const midY = (p1.y + p2.y) / 2;
                    d = (e.fromPort === 'E' || e.fromPort === 'W')
                        ? `M${p1.x},${p1.y} L${(p1.x + p2.x) / 2},${p1.y} L${(p1.x + p2.x) / 2},${p2.y} L${p2.x},${p2.y}`
                        : `M${p1.x},${p1.y} L${p1.x},${midY} L${p2.x},${midY} L${p2.x},${p2.y}`;
                }
                const isSel = e.id === this.selectedEdgeId;
                const mx = (p1.x + p2.x) / 2;
                const my = (p1.y + p2.y) / 2;
                edgesHtml += `<g class="visio-edge" data-edge-id="${e.id}" style="cursor:pointer;">
                    <path d="${d}" fill="none" stroke="transparent" stroke-width="14"/>
                    <path d="${d}" fill="none" stroke="${isSel ? '#ef4444' : '#475569'}" stroke-width="${isSel ? 3 : 2}" ${e.dashed ? 'stroke-dasharray="6,4"' : ''} marker-end="url(#${isSel ? 'visArrowSel' : 'visArrow'})"/>
                    ${e.label ? `<rect x="${mx - 28}" y="${my - 11}" width="56" height="20" rx="4" fill="#ffffff" stroke="#cbd5e1"/><text x="${mx}" y="${my + 3}" text-anchor="middle" font-size="11" fill="#0f172a" font-weight="600">${xmlEsc(e.label)}</text>` : ''}
                </g>`;
            });

            // Nodes
            let nodesHtml = '';
            this.diagram.nodes.forEach(n => {
                const sel = n.id === this.selectedNodeId;
                const lines = autoLabelLines(n.label, Math.max(10, Math.floor(n.w / 9)));
                const lineH = 15;
                const startY = n.h / 2 - ((lines.length - 1) * lineH) / 2 + 4;
                const textSvg = lines.map((ln, idx) =>
                    `<text x="${n.w / 2}" y="${startY + idx * lineH}" text-anchor="middle" font-size="12.5" font-weight="600" fill="${xmlEsc(n.textColor || '#0f172a')}" style="pointer-events:none;">${xmlEsc(ln)}</text>`
                ).join('');

                const ports = [
                    { k: 'N', cx: n.w / 2, cy: 0 },
                    { k: 'E', cx: n.w, cy: n.h / 2 },
                    { k: 'S', cx: n.w / 2, cy: n.h },
                    { k: 'W', cx: 0, cy: n.h / 2 }
                ].map(pt => `<circle class="visio-port" data-node-id="${n.id}" data-port="${pt.k}" cx="${pt.cx}" cy="${pt.cy}" r="5" fill="#ffffff" stroke="#2563eb" stroke-width="2" style="cursor:crosshair;opacity:${sel || this.pendingConnectFrom ? 1 : 0};"/>`).join('');

                const resizeHandle = sel
                    ? `<rect class="visio-resize" data-node-id="${n.id}" x="${n.w - 8}" y="${n.h - 8}" width="10" height="10" rx="2" fill="#ef4444" stroke="#ffffff" stroke-width="1.5" style="cursor:nwse-resize;"/>`
                    : '';

                nodesHtml += `<g class="visio-node" data-node-id="${n.id}" transform="translate(${n.x},${n.y})" style="cursor:move;">
                    ${this.buildNodeShapeSvg(n, sel)}
                    ${textSvg}
                    ${ports}
                    ${resizeHandle}
                </g>`;
            });

            svg.innerHTML = `
                <defs>
                    <pattern id="visGrid" width="20" height="20" patternUnits="userSpaceOnUse">
                        <path d="M 20 0 L 0 0 0 20" fill="none" stroke="#e2e8f0" stroke-width="0.8"/>
                    </pattern>
                    <marker id="visArrow" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0, 10 3.5, 0 7" fill="#475569"/></marker>
                    <marker id="visArrowSel" markerWidth="10" markerHeight="7" refX="9" refY="3.5" orient="auto"><polygon points="0 0, 10 3.5, 0 7" fill="#ef4444"/></marker>
                </defs>
                <rect x="0" y="0" width="1080" height="700" fill="url(#visGrid)" id="visioBgRect"/>
                <g id="visioViewport" transform="scale(${this.zoom})">
                    ${edgesHtml}
                    ${nodesHtml}
                    <line id="visioTempConn" x1="0" y1="0" x2="0" y2="0" stroke="#2563eb" stroke-width="2" stroke-dasharray="5,4" style="display:none;pointer-events:none;"/>
                </g>`;

            const zoomLbl = document.getElementById('visioZoomLabel');
            if (zoomLbl) zoomLbl.textContent = Math.round(this.zoom * 100) + '%';

            this._bindSvgInteractions(svg);
        },

        _svgPoint(svg, clientX, clientY) {
            const rect = svg.getBoundingClientRect();
            return {
                x: (clientX - rect.left) / this.zoom,
                y: (clientY - rect.top) / this.zoom
            };
        },

        _bindSvgInteractions(svg) {
            svg.onmousedown = (ev) => {
                const portEl = ev.target.closest('.visio-port');
                if (portEl) {
                    ev.stopPropagation();
                    const fromNode = this.diagram.nodes.find(n => n.id === portEl.dataset.nodeId);
                    const fromPort = portEl.dataset.port;
                    if (!fromNode) return;
                    const p1 = this.getPortXY(fromNode, fromPort);
                    const tempLine = document.getElementById('visioTempConn');
                    tempLine.setAttribute('x1', p1.x);
                    tempLine.setAttribute('y1', p1.y);
                    tempLine.setAttribute('x2', p1.x);
                    tempLine.setAttribute('y2', p1.y);
                    tempLine.style.display = 'block';

                    const onMove = (m) => {
                        const pt = this._svgPoint(svg, m.clientX, m.clientY);
                        tempLine.setAttribute('x2', pt.x);
                        tempLine.setAttribute('y2', pt.y);
                    };
                    const onUp = (u) => {
                        window.removeEventListener('mousemove', onMove);
                        window.removeEventListener('mouseup', onUp);
                        tempLine.style.display = 'none';
                        const targetEl = document.elementFromPoint(u.clientX, u.clientY);
                        const targetPort = targetEl && targetEl.closest && targetEl.closest('.visio-port');
                        const targetNodeEl = targetEl && targetEl.closest && targetEl.closest('.visio-node');
                        const toId = targetPort ? targetPort.dataset.nodeId : (targetNodeEl ? targetNodeEl.dataset.nodeId : null);
                        const toPort = targetPort ? targetPort.dataset.port : 'N';
                        if (toId && toId !== fromNode.id) {
                            this.diagram.edges.push({
                                id: 'e_' + Date.now().toString(36),
                                from: fromNode.id,
                                fromPort,
                                to: toId,
                                toPort,
                                label: '',
                                dashed: false
                            });
                            this.pushHistory();
                            this.renderAll();
                        }
                    };
                    window.addEventListener('mousemove', onMove);
                    window.addEventListener('mouseup', onUp);
                    return;
                }

                const resizeEl = ev.target.closest('.visio-resize');
                if (resizeEl) {
                    ev.stopPropagation();
                    const node = this.diagram.nodes.find(n => n.id === resizeEl.dataset.nodeId);
                    if (!node) return;
                    const start = this._svgPoint(svg, ev.clientX, ev.clientY);
                    const w0 = node.w, h0 = node.h;
                    const onMove = (m) => {
                        const cur = this._svgPoint(svg, m.clientX, m.clientY);
                        node.w = Math.max(50, Math.round((w0 + cur.x - start.x) / this.snapGrid) * this.snapGrid);
                        node.h = Math.max(40, Math.round((h0 + cur.y - start.y) / this.snapGrid) * this.snapGrid);
                        this.renderAll();
                    };
                    const onUp = () => {
                        window.removeEventListener('mousemove', onMove);
                        window.removeEventListener('mouseup', onUp);
                        this.pushHistory();
                    };
                    window.addEventListener('mousemove', onMove);
                    window.addEventListener('mouseup', onUp);
                    return;
                }

                const nodeEl = ev.target.closest('.visio-node');
                if (nodeEl) {
                    const node = this.diagram.nodes.find(n => n.id === nodeEl.dataset.nodeId);
                    if (!node) return;
                    this.selectedNodeId = node.id;
                    this.selectedEdgeId = null;
                    this.renderInspector();
                    const start = this._svgPoint(svg, ev.clientX, ev.clientY);
                    const x0 = node.x, y0 = node.y;
                    let moved = false;
                    const onMove = (m) => {
                        const cur = this._svgPoint(svg, m.clientX, m.clientY);
                        if (Math.abs(cur.x - start.x) > 2 || Math.abs(cur.y - start.y) > 2) moved = true;
                        node.x = Math.max(0, Math.round((x0 + cur.x - start.x) / this.snapGrid) * this.snapGrid);
                        node.y = Math.max(0, Math.round((y0 + cur.y - start.y) / this.snapGrid) * this.snapGrid);
                        this.renderCanvas();
                    };
                    const onUp = () => {
                        window.removeEventListener('mousemove', onMove);
                        window.removeEventListener('mouseup', onUp);
                        if (moved) this.pushHistory();
                        this.renderAll();
                    };
                    window.addEventListener('mousemove', onMove);
                    window.addEventListener('mouseup', onUp);
                    return;
                }

                const edgeEl = ev.target.closest('.visio-edge');
                if (edgeEl) {
                    this.selectedEdgeId = edgeEl.dataset.edgeId;
                    this.selectedNodeId = null;
                    this.renderAll();
                    return;
                }

                this.selectedNodeId = null;
                this.selectedEdgeId = null;
                this.renderAll();
            };

            svg.ondblclick = (ev) => {
                const nodeEl = ev.target.closest('.visio-node');
                if (nodeEl) {
                    const node = this.diagram.nodes.find(n => n.id === nodeEl.dataset.nodeId);
                    if (!node) return;
                    const next = prompt(this.t('Texto da forma:', 'Shape label:'), node.label);
                    if (next !== null) {
                        node.label = next;
                        this.pushHistory();
                        this.renderAll();
                    }
                    return;
                }
                const edgeEl = ev.target.closest('.visio-edge');
                if (edgeEl) {
                    const edge = this.diagram.edges.find(e => e.id === edgeEl.dataset.edgeId);
                    if (!edge) return;
                    const next = prompt(this.t('Rótulo da conexão:', 'Connector label:'), edge.label || '');
                    if (next !== null) {
                        edge.label = next;
                        this.pushHistory();
                        this.renderAll();
                    }
                }
            };
        },

        renderInspector() {
            const box = document.getElementById('visioInspector');
            if (!box) return;
            const node = this.diagram.nodes.find(n => n.id === this.selectedNodeId);
            if (node) {
                box.innerHTML = `
                    <div class="space-y-2.5 text-xs">
                        <div>
                            <label class="block font-semibold mb-1">${this.t('Rótulo', 'Label')}</label>
                            <input value="${xmlEsc(node.label)}" oninput="VisioEngine.updateSelectedNode('label', this.value)" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Preenchimento', 'Fill')}</label>
                                <input type="color" value="${xmlEsc(node.fill || '#eff6ff')}" oninput="VisioEngine.updateSelectedNode('fill', this.value)" class="w-full h-7 rounded border cursor-pointer">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Borda', 'Stroke')}</label>
                                <input type="color" value="${xmlEsc(node.stroke || '#2563eb')}" oninput="VisioEngine.updateSelectedNode('stroke', this.value)" class="w-full h-7 rounded border cursor-pointer">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Largura', 'Width')}</label>
                                <input type="number" value="${node.w}" min="50" onchange="VisioEngine.updateSelectedNode('w', parseInt(this.value)||120)" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Altura', 'Height')}</label>
                                <input type="number" value="${node.h}" min="40" onchange="VisioEngine.updateSelectedNode('h', parseInt(this.value)||60)" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700">
                            </div>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button onclick="VisioEngine.duplicateSelected()" class="flex-1 py-1.5 bg-blue-600 text-white rounded font-bold">${this.t('Duplicar', 'Duplicate')}</button>
                            <button onclick="VisioEngine.deleteSelected()" class="flex-1 py-1.5 bg-red-600 text-white rounded font-bold">${this.t('Excluir', 'Delete')}</button>
                        </div>
                    </div>`;
                return;
            }
            const edge = this.diagram.edges.find(e => e.id === this.selectedEdgeId);
            if (edge) {
                box.innerHTML = `
                    <div class="space-y-2.5 text-xs">
                        <div>
                            <label class="block font-semibold mb-1">${this.t('Rótulo da Linha', 'Connector Label')}</label>
                            <input value="${xmlEsc(edge.label || '')}" oninput="VisioEngine.updateSelectedEdge('label', this.value)" class="w-full border rounded px-2 py-1 dark:bg-gray-800 dark:border-gray-700">
                        </div>
                        <label class="flex items-center gap-2 font-semibold">
                            <input type="checkbox" ${edge.dashed ? 'checked' : ''} onchange="VisioEngine.updateSelectedEdge('dashed', this.checked)"> ${this.t('Linha Tracejada', 'Dashed Line')}
                        </label>
                        <button onclick="VisioEngine.deleteSelected()" class="w-full py-1.5 bg-red-600 text-white rounded font-bold">${this.t('Excluir Conexão', 'Delete Connector')}</button>
                    </div>`;
                return;
            }
            box.innerHTML = `<div class="text-xs text-gray-500">${this.t('Clique em uma forma ou conexão para editar. Arraste das bolinhas azuis para conectar.', 'Click a shape or connector to inspect. Drag from blue port circles to connect.')}</div>`;
        },

        updateSelectedNode(prop, val) {
            const n = this.diagram.nodes.find(x => x.id === this.selectedNodeId);
            if (!n) return;
            n[prop] = val;
            this.pushHistory();
            this.renderCanvas();
        },
        updateSelectedEdge(prop, val) {
            const e = this.diagram.edges.find(x => x.id === this.selectedEdgeId);
            if (!e) return;
            e[prop] = val;
            this.pushHistory();
            this.renderCanvas();
        },
        duplicateSelected() {
            const n = this.diagram.nodes.find(x => x.id === this.selectedNodeId);
            if (!n) return;
            const copy = Object.assign({}, n, { id: 'n_' + Date.now().toString(36), x: n.x + 30, y: n.y + 30 });
            this.diagram.nodes.push(copy);
            this.selectedNodeId = copy.id;
            this.pushHistory();
            this.renderAll();
        },
        deleteSelected() {
            if (this.selectedNodeId) {
                const id = this.selectedNodeId;
                this.diagram.nodes = this.diagram.nodes.filter(n => n.id !== id);
                this.diagram.edges = this.diagram.edges.filter(e => e.from !== id && e.to !== id);
                this.selectedNodeId = null;
            } else if (this.selectedEdgeId) {
                const id = this.selectedEdgeId;
                this.diagram.edges = this.diagram.edges.filter(e => e.id !== id);
                this.selectedEdgeId = null;
            }
            this.pushHistory();
            this.renderAll();
        },

        // ---------- Grouping & Clean Exports: SVG, PNG, JSON & .VSDX ZIP ----------
        groupNodes(nodeIds, label = '') {
            const ids = Array.isArray(nodeIds) ? nodeIds.filter(Boolean) : [];
            if (ids.length < 2) return null;
            const gid = 'grp_' + Date.now();
            if (!Array.isArray(this.diagram.groups)) this.diagram.groups = [];
            this.diagram.groups.push({ id: gid, label, nodeIds: ids });
            (this.diagram.nodes || []).forEach(n => {
                if (ids.includes(n.id)) n.groupId = gid;
            });
            this.pushHistory();
            this.renderAll();
            return gid;
        },

        ungroupNodes(groupId) {
            if (!groupId) return;
            if (Array.isArray(this.diagram.groups)) {
                this.diagram.groups = this.diagram.groups.filter(g => g.id !== groupId);
            }
            (this.diagram.nodes || []).forEach(n => {
                if (n.groupId === groupId) delete n.groupId;
            });
            this.pushHistory();
            this.renderAll();
        },

        _buildCleanSvgString() {
            const svg = document.getElementById('visioSvgCanvas');
            if (!svg) return '';
            const clone = svg.cloneNode(true);
            const bg = clone.querySelector('#visioBgRect');
            if (bg) bg.setAttribute('fill', '#ffffff');
            clone.querySelectorAll('.visio-port, [data-handle], .visio-snap-guide, .visio-sel-ring').forEach(el => el.remove());
            return new XMLSerializer().serializeToString(clone);
        },

        exportSvg() {
            const str = this._buildCleanSvgString();
            if (!str) return;
            const blob = new Blob([str], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${this.diagram.title || 'diagrama'}.svg`;
            a.click();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        },

        exportPng() {
            const str = this._buildCleanSvgString();
            if (!str) return;
            const img = new Image();
            const blob = new Blob([str], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            img.onload = () => {
                const c = document.createElement('canvas');
                c.width = 1080; c.height = 700;
                const ctx = c.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, c.width, c.height);
                ctx.drawImage(img, 0, 0);
                URL.revokeObjectURL(url);
                const a = document.createElement('a');
                a.href = c.toDataURL('image/png');
                a.download = `${this.diagram.title || 'diagrama'}.png`;
                a.click();
            };
            img.src = url;
        },

        async exportVsdx(diagramInput, titleInput) {
            if (typeof JSZip === 'undefined') throw new Error('JSZip required for .vsdx export');
            const diag = diagramInput || this.diagram;
            const title = (titleInput || diag.title || 'Diagram').trim();
            const zip = new JSZip();

            const PX_TO_IN = 1 / 96;
            const PAGE_W_PX = 1080;
            const PAGE_H_PX = 700;
            const PAGE_W_IN = (PAGE_W_PX * PX_TO_IN).toFixed(4);
            const PAGE_H_IN = (PAGE_H_PX * PX_TO_IN).toFixed(4);
            let spSeq = 1;
            const idMap = new Map();
            const nodeMap = new Map();
            (diag.nodes || []).forEach(n => nodeMap.set(n.id, n));

            const buildGeometryXml = (shape, wIn, hIn) => {
                const w = parseFloat(wIn);
                const h = parseFloat(hIn);
                const s = String(shape || 'rect').toLowerCase();
                if (s === 'diamond' || s === 'decision') {
                    return `<Section N="Geometry" IX="0">
    <Cell N="NoFill" V="0"/><Cell N="NoLine" V="0"/>
    <Row T="MoveTo" IX="1"><Cell N="X" V="${(w / 2).toFixed(4)}"/><Cell N="Y" V="${h.toFixed(4)}"/></Row>
    <Row T="LineTo" IX="2"><Cell N="X" V="${w.toFixed(4)}"/><Cell N="Y" V="${(h / 2).toFixed(4)}"/></Row>
    <Row T="LineTo" IX="3"><Cell N="X" V="${(w / 2).toFixed(4)}"/><Cell N="Y" V="0"/></Row>
    <Row T="LineTo" IX="4"><Cell N="X" V="0"/><Cell N="Y" V="${(h / 2).toFixed(4)}"/></Row>
    <Row T="LineTo" IX="5"><Cell N="X" V="${(w / 2).toFixed(4)}"/><Cell N="Y" V="${h.toFixed(4)}"/></Row>
  </Section>`;
                }
                if (s === 'circle' || s === 'ellipse' || s === 'start' || s === 'end') {
                    return `<Section N="Geometry" IX="0">
    <Cell N="NoFill" V="0"/><Cell N="NoLine" V="0"/>
    <Row T="Ellipse" IX="1"><Cell N="X" V="${(w / 2).toFixed(4)}"/><Cell N="Y" V="${(h / 2).toFixed(4)}"/><Cell N="A" V="${w.toFixed(4)}"/><Cell N="B" V="${(h / 2).toFixed(4)}"/><Cell N="C" V="${(w / 2).toFixed(4)}"/><Cell N="D" V="${h.toFixed(4)}"/></Row>
  </Section>`;
                }
                return `<Section N="Geometry" IX="0">
    <Cell N="NoFill" V="0"/><Cell N="NoLine" V="0"/>
    <Row T="MoveTo" IX="1"><Cell N="X" V="0"/><Cell N="Y" V="0"/></Row>
    <Row T="LineTo" IX="2"><Cell N="X" V="${w.toFixed(4)}"/><Cell N="Y" V="0"/></Row>
    <Row T="LineTo" IX="3"><Cell N="X" V="${w.toFixed(4)}"/><Cell N="Y" V="${h.toFixed(4)}"/></Row>
    <Row T="LineTo" IX="4"><Cell N="X" V="0"/><Cell N="Y" V="${h.toFixed(4)}"/></Row>
    <Row T="LineTo" IX="5"><Cell N="X" V="0"/><Cell N="Y" V="0"/></Row>
  </Section>`;
            };

            const nodeShapesXml = (diag.nodes || []).map(n => {
                const sid = spSeq++;
                idMap.set(n.id, sid);
                const pinX = ((n.x + n.w / 2) * PX_TO_IN).toFixed(4);
                const pinY = ((PAGE_H_PX - (n.y + n.h / 2)) * PX_TO_IN).toFixed(4);
                const wIn = (n.w * PX_TO_IN).toFixed(4);
                const hIn = (n.h * PX_TO_IN).toFixed(4);
                const locPinX = ((n.w / 2) * PX_TO_IN).toFixed(4);
                const locPinY = ((n.h / 2) * PX_TO_IN).toFixed(4);
                const textClr = n.textColor || '#0F172A';
                return `<Shape ID="${sid}" Type="Shape" NameU="${xmlEsc(n.shape || 'rect')}">
  <Cell N="PinX" V="${pinX}"/>
  <Cell N="PinY" V="${pinY}"/>
  <Cell N="Width" V="${wIn}"/>
  <Cell N="Height" V="${hIn}"/>
  <Cell N="LocPinX" V="${locPinX}" F="Width*0.5"/>
  <Cell N="LocPinY" V="${locPinY}" F="Height*0.5"/>
  <Cell N="Angle" V="0"/>
  <Cell N="FillForegnd" V="${xmlEsc(n.fill || '#EFF6FF')}"/>
  <Cell N="LineColor" V="${xmlEsc(n.stroke || '#2563EB')}"/>
  <Section N="Character"><Row IX="0"><Cell N="Color" V="${xmlEsc(textClr)}"/><Cell N="Size" V="0.1667"/></Row></Section>
  ${buildGeometryXml(n.shape, wIn, hIn)}
  <Text>${xmlEsc(n.label || '')}</Text>
</Shape>`;
            });

            const connectorShapesXml = [];
            const connectsList = [];
            (diag.edges || []).forEach(e => {
                const cid = spSeq++;
                const fNode = nodeMap.get(e.from);
                const tNode = nodeMap.get(e.to);
                const fSid = idMap.get(e.from) || 1;
                const tSid = idMap.get(e.to) || 1;
                const bx = fNode ? ((fNode.x + fNode.w / 2) * PX_TO_IN) : 1;
                const by = fNode ? ((PAGE_H_PX - (fNode.y + fNode.h / 2)) * PX_TO_IN) : 1;
                const ex = tNode ? ((tNode.x + tNode.w / 2) * PX_TO_IN) : 2;
                const ey = tNode ? ((PAGE_H_PX - (tNode.y + tNode.h / 2)) * PX_TO_IN) : 2;
                const wConn = Math.max(0.05, Math.abs(ex - bx));
                const hConn = Math.max(0.05, Math.abs(ey - by));

                connectorShapesXml.push(`<Shape ID="${cid}" Type="Shape" NameU="Dynamic connector">
  <Cell N="ObjType" V="2"/>
  <Cell N="PinX" V="${((bx + ex) / 2).toFixed(4)}"/>
  <Cell N="PinY" V="${((by + ey) / 2).toFixed(4)}"/>
  <Cell N="Width" V="${wConn.toFixed(4)}"/>
  <Cell N="Height" V="${hConn.toFixed(4)}"/>
  <Cell N="BeginX" V="${bx.toFixed(4)}"/>
  <Cell N="BeginY" V="${by.toFixed(4)}"/>
  <Cell N="EndX" V="${ex.toFixed(4)}"/>
  <Cell N="EndY" V="${ey.toFixed(4)}"/>
  <Cell N="LineColor" V="${xmlEsc(e.stroke || '#475569')}"/>
  <Cell N="EndArrow" V="4"/>
  <Section N="Geometry" IX="0">
    <Cell N="NoFill" V="1"/><Cell N="NoLine" V="0"/>
    <Row T="MoveTo" IX="1"><Cell N="X" V="0"/><Cell N="Y" V="0"/></Row>
    <Row T="LineTo" IX="2"><Cell N="X" V="${(ex - bx).toFixed(4)}"/><Cell N="Y" V="${(ey - by).toFixed(4)}"/></Row>
  </Section>
  <Text>${xmlEsc(e.label || '')}</Text>
</Shape>`);
                connectsList.push(`<Connect FromSheet="${cid}" FromCell="BeginX" ToSheet="${fSid}" ToCell="PinX"/>`);
                connectsList.push(`<Connect FromSheet="${cid}" FromCell="EndX" ToSheet="${tSid}" ToCell="PinX"/>`);
            });

            const shapesXml = nodeShapesXml.concat(connectorShapesXml).join('\n');
            const connectsXml = connectsList.join('\n');

            zip.file('[Content_Types].xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/visio/document.xml" ContentType="application/vnd.ms-visio.drawing.main+xml"/>
  <Override PartName="/visio/pages/pages.xml" ContentType="application/vnd.ms-visio.pages+xml"/>
  <Override PartName="/visio/pages/page1.xml" ContentType="application/vnd.ms-visio.page+xml"/>
</Types>`);

            zip.file('_rels/.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.microsoft.com/visio/2010/relationships/document" Target="visio/document.xml"/>
</Relationships>`);

            zip.file('visio/document.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<VisioDocument xmlns="http://schemas.microsoft.com/office/visio/2012/main" xml:space="preserve">
  <DocumentSettings/><Colors/>
</VisioDocument>`);

            zip.file('visio/_rels/document.xml.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.microsoft.com/visio/2010/relationships/pages" Target="pages/pages.xml"/>
</Relationships>`);

            zip.file('visio/pages/pages.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Pages xmlns="http://schemas.microsoft.com/office/visio/2012/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <Page ID="0" Name="Page-1"><PageSheet><Cell N="PageWidth" V="${PAGE_W_IN}"/><Cell N="PageHeight" V="${PAGE_H_IN}"/></PageSheet><Rel r:id="rId1"/></Page>
</Pages>`);

            zip.file('visio/pages/_rels/pages.xml.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.microsoft.com/visio/2010/relationships/page" Target="page1.xml"/>
</Relationships>`);

            zip.file('visio/pages/page1.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<PageContents xmlns="http://schemas.microsoft.com/office/visio/2012/main">
  <Shapes>${shapesXml}</Shapes>
  <Connects>${connectsXml}</Connects>
</PageContents>`);

            const blob = await zip.generateAsync({ type: 'blob', mimeType: 'application/vnd.ms-visio.drawing' });
            if (typeof document !== 'undefined' && !diagramInput) {
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${title}.vsdx`;
                a.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            }
            return blob;
        },

        async importVsdxBuffer(arrayBuffer, titleFallback = 'Diagrama Importado') {
            if (typeof JSZip === 'undefined') throw new Error('JSZip required for .vsdx import');
            const zip = await JSZip.loadAsync(arrayBuffer);
            const pageFile = zip.file('visio/pages/page1.xml');
            if (!pageFile) throw new Error('visio/pages/page1.xml not found in .vsdx');
            const xml = await pageFile.async('string');
            const parser = new DOMParser();
            const doc = parser.parseFromString(xml, 'text/xml');
            const IN_TO_PX = 96;
            const PAGE_H_PX = 700;

            const nodes = [];
            const shapeIdToNodeId = new Map();
            const rawShapes = Array.from(doc.getElementsByTagName('Shape'));

            const getCellVal = (shapeEl, name) => {
                const cells = Array.from(shapeEl.children).filter(c => c.tagName === 'Cell');
                const hit = cells.find(c => c.getAttribute('N') === name);
                return hit ? hit.getAttribute('V') : null;
            };

            rawShapes.forEach((sh, idx) => {
                const objType = getCellVal(sh, 'ObjType');
                const nameU = sh.getAttribute('NameU') || 'rect';
                if (objType === '2' || /connector/i.test(nameU)) return;
                const sid = sh.getAttribute('ID') || String(idx + 1);
                const pinX = parseFloat(getCellVal(sh, 'PinX') || '2') * IN_TO_PX;
                const pinY = PAGE_H_PX - (parseFloat(getCellVal(sh, 'PinY') || '3') * IN_TO_PX);
                const w = Math.max(40, parseFloat(getCellVal(sh, 'Width') || '1.5') * IN_TO_PX);
                const h = Math.max(30, parseFloat(getCellVal(sh, 'Height') || '0.75') * IN_TO_PX);
                const fill = getCellVal(sh, 'FillForegnd') || '#EFF6FF';
                const stroke = getCellVal(sh, 'LineColor') || '#2563EB';
                const textEl = Array.from(sh.children).find(c => c.tagName === 'Text');
                const label = textEl ? textEl.textContent.trim() : '';
                const nid = 'n_' + sid;
                shapeIdToNodeId.set(sid, nid);
                nodes.push({
                    id: nid,
                    shape: nameU.toLowerCase(),
                    x: Math.round(pinX - w / 2),
                    y: Math.round(pinY - h / 2),
                    w: Math.round(w),
                    h: Math.round(h),
                    fill,
                    stroke,
                    label
                });
            });

            const edges = [];
            const connects = Array.from(doc.getElementsByTagName('Connect'));
            const connGroups = new Map();
            connects.forEach(c => {
                const fromSheet = c.getAttribute('FromSheet');
                const fromCell = c.getAttribute('FromCell');
                const toSheet = c.getAttribute('ToSheet');
                if (!fromSheet || !toSheet) return;
                if (!connGroups.has(fromSheet)) connGroups.set(fromSheet, {});
                const entry = connGroups.get(fromSheet);
                if (fromCell === 'BeginX' || fromCell === 'BeginY') entry.from = shapeIdToNodeId.get(toSheet);
                if (fromCell === 'EndX' || fromCell === 'EndY') entry.to = shapeIdToNodeId.get(toSheet);
            });
            let eIdx = 1;
            connGroups.forEach((pair, cid) => {
                if (pair.from && pair.to) {
                    const connShape = rawShapes.find(s => s.getAttribute('ID') === cid);
                    const textEl = connShape ? Array.from(connShape.children).find(c => c.tagName === 'Text') : null;
                    edges.push({
                        id: 'e_' + (eIdx++),
                        from: pair.from,
                        to: pair.to,
                        fromPort: 'right',
                        toPort: 'left',
                        style: 'ortho',
                        label: textEl ? textEl.textContent.trim() : ''
                    });
                }
            });

            this.diagram = {
                title: titleFallback,
                nodes,
                edges,
                groups: []
            };
            this.pushHistory();
            this.renderAll();
            return this.diagram;
        },

        async importFile(file) {
            if (!file) return;
            const name = file.name.toLowerCase();
            if (name.endsWith('.json')) {
                const data = JSON.parse(await file.text());
                this.loadCloudPayload(data);
            } else if (name.endsWith('.vsdx')) {
                const buf = await file.arrayBuffer();
                await this.importVsdxBuffer(buf, file.name.replace(/\.vsdx$/i, ''));
            }
        },

        // ---------- OfficeCloud Sync ----------
        loadCloudPayload(data, id = null) {
            if (!data || !Array.isArray(data.nodes)) return;
            if (id) this.cloudDocId = id;
            this.diagram = data;
            this.pushHistory();
            this.renderAll();
        },

        openCloudManager() {
            if (!global.OfficeCloud) return;
            global.OfficeCloud.openManagerModal({
                appType: 'visio',
                getCurrentTitle: () => this.diagram.title || 'Diagrama',
                getCurrentData: () => this.diagram,
                onSaveComplete: (doc) => { if (doc && doc.id) this.cloudDocId = doc.id; },
                onOpenDoc: (doc) => this.loadCloudPayload(doc.data, doc.id)
            });
        }
    };

    if (typeof module !== 'undefined' && module.exports) module.exports = VisioEngine;
    global.VisioEngine = VisioEngine;
})(typeof window !== 'undefined' ? window : globalThis);
