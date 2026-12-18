<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVer = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VisioClone Pro - Diagramas, BPMN &amp; Fluxogramas</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="../js/google-auth.js?v=<?= $assetVer ?>"></script>
    <script src="../js/office-cloud.js?v=<?= $assetVer ?>"></script>
    <script src="js/visio-engine.js?v=<?= $assetVer ?>"></script>
    <style>
        .visio-node:hover .visio-port { opacity: 0.9 !important; }
        @media print {
            header, aside { display: none !important; }
            #visioCanvasWrap { overflow: visible !important; }
        }
    </style>
</head>
<body class="h-full flex flex-col bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 overflow-hidden">

    <!-- Header -->
    <header class="h-12 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-3 flex items-center gap-2 flex-shrink-0 overflow-x-auto">
        <a href="../index.php" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-bold flex items-center gap-1 flex-shrink-0">
            ← OfficeClone®
        </a>
        <div class="flex items-center gap-1.5 flex-shrink-0">
            <i class="fa-solid fa-diagram-project text-indigo-600 text-base"></i>
            <span class="font-bold text-sm">VisioClone</span>
            <input id="visioTitleInput" value="Fluxograma1" onchange="VisioEngine.diagram.title=this.value;VisioEngine.saveLocal()" class="ml-1 px-2 py-0.5 text-xs font-semibold border border-transparent hover:border-slate-300 focus:border-indigo-500 rounded bg-transparent outline-none w-36">
        </div>

        <div class="h-5 w-px bg-slate-200 dark:bg-slate-700 mx-1"></div>

        <button onclick="VisioEngine.undo()" class="px-2 py-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded text-xs" title="Undo (Ctrl+Z)"><i class="fa-solid fa-rotate-left"></i></button>
        <button onclick="VisioEngine.redo()" class="px-2 py-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded text-xs" title="Redo (Ctrl+Y)"><i class="fa-solid fa-rotate-right"></i></button>

        <select onchange="if(this.value){VisioEngine.loadTemplate(this.value);this.value='';}" class="text-xs border border-slate-300 dark:border-slate-700 rounded px-2 py-1 bg-transparent cursor-pointer">
            <option value="" data-i18n="tpl_select">Modelos Prontos...</option>
            <option value="salesFlow" data-i18n="tpl_sales">Fluxograma Aprovação</option>
            <option value="orgChart" data-i18n="tpl_org">Organograma</option>
            <option value="cloudArch" data-i18n="tpl_cloud">Arquitetura Cloud</option>
            <option value="bpmnOrder" data-i18n="tpl_bpmn">BPMN Pedido</option>
        </select>

        <select onchange="VisioEngine.edgeStyle=this.value;VisioEngine.renderCanvas()" class="text-xs border border-slate-300 dark:border-slate-700 rounded px-2 py-1 bg-transparent cursor-pointer" title="Estilo de Conexão">
            <option value="orthogonal" data-i18n="edge_ortho">Conector Ortogonal</option>
            <option value="curved" data-i18n="edge_curved">Conector Curvo</option>
        </select>

        <button onclick="openMermaidModal()" class="px-2.5 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded text-xs font-bold flex items-center gap-1 flex-shrink-0">
            <i class="fa-solid fa-wand-magic-sparkles"></i> <span data-i18n="btn_mermaid">Mermaid IA</span>
        </button>

        <div class="ml-auto flex items-center gap-1.5 flex-shrink-0">
            <label class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-xs font-bold cursor-pointer" title="Importar .VSDX (página 1, formas 2D e conectores) ou .JSON">
                <i class="fa-solid fa-folder-open mr-1"></i><span data-i18n="btn_import">Abrir</span>
                <input type="file" accept=".vsdx,.json" class="hidden" onchange="if(this.files[0])VisioEngine.importFile(this.files[0]);this.value='';" />
            </label>
            <button onclick="VisioEngine.exportVsdx()" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-bold" title="Exporta página única com formas 2D e conectores 1D (.vsdx)">.VSDX</button>
            <button onclick="VisioEngine.exportSvg()" class="px-2.5 py-1 bg-slate-200 dark:bg-slate-800 rounded text-xs font-semibold">SVG</button>
            <button onclick="VisioEngine.exportPng()" class="px-2.5 py-1 bg-slate-200 dark:bg-slate-800 rounded text-xs font-semibold">PNG</button>
            <button onclick="window.print()" class="px-2.5 py-1 bg-slate-200 dark:bg-slate-800 rounded text-xs font-semibold">PDF</button>
            <button onclick="VisioEngine.openCloudManager()" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-bold flex items-center gap-1"><i class="fa-solid fa-cloud"></i> <span data-i18n="btn_cloud">Nuvem</span></button>
            <div class="flex bg-slate-200 dark:bg-slate-800 rounded p-0.5 text-[11px] font-bold">
                <button id="visLangPt" onclick="setVisioLang('pt')" class="px-1.5 py-0.5 rounded bg-white text-indigo-700">PT</button>
                <button id="visLangEn" onclick="setVisioLang('en')" class="px-1.5 py-0.5 rounded">EN</button>
            </div>
            <div id="googleAuthContainer" class="flex items-center"></div>
        </div>
    </header>

    <!-- Main 3-Pane Studio -->
    <div class="flex-1 flex overflow-hidden">
        <!-- Stencils -->
        <aside class="w-56 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 overflow-y-auto p-3 flex-shrink-0 space-y-4">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500" data-i18n="stencils_title">Formas &amp; Stencils</div>
            <div id="visioStencilsContainer" class="space-y-3 text-xs"></div>
        </aside>

        <!-- SVG Workspace -->
        <main id="visioCanvasWrap" class="flex-1 overflow-auto bg-slate-200/70 dark:bg-slate-950 p-4 relative">
            <div class="bg-white shadow-xl border border-slate-300 rounded-lg overflow-hidden mx-auto" style="width:1080px;height:700px;">
                <svg id="visioSvgCanvas" width="1080" height="700" xmlns="http://www.w3.org/2000/svg"></svg>
            </div>
        </main>

        <!-- Inspector -->
        <aside class="w-60 bg-white dark:bg-slate-900 border-l border-slate-200 dark:border-slate-800 p-3 flex-shrink-0 overflow-y-auto">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3" data-i18n="inspector_title">Propriedades</div>
            <div id="visioInspector"></div>
            <div class="mt-6 pt-3 border-t border-slate-200 dark:border-slate-800 text-[11px] text-slate-500 space-y-1">
                <div class="font-bold">Zoom:</div>
                <div class="flex items-center gap-2">
                    <button onclick="VisioEngine.zoom=Math.max(0.5,VisioEngine.zoom-0.1);VisioEngine.renderCanvas()" class="px-2 py-0.5 border rounded">-</button>
                    <button id="visioZoomLabel" onclick="VisioEngine.zoom=1;VisioEngine.renderCanvas()" class="px-2 py-0.5 border rounded">100%</button>
                    <button onclick="VisioEngine.zoom=Math.min(1.6,VisioEngine.zoom+0.1);VisioEngine.renderCanvas()" class="px-2 py-0.5 border rounded">+</button>
                </div>
            </div>
        </aside>
    </div>

    <!-- Mermaid Modal -->
    <div id="mermaidModal" class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
        <div class="bg-white dark:bg-slate-900 rounded-xl max-w-lg w-full p-5 shadow-2xl border border-slate-200 dark:border-slate-700" onclick="event.stopPropagation()">
            <h3 class="font-bold text-sm mb-2 flex items-center gap-2"><i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i> <span data-i18n="mermaid_modal_title">Gerar Diagrama por Texto (Mermaid)</span></h3>
            <textarea id="mermaidInput" rows="7" class="w-full border rounded p-2.5 text-xs font-mono dark:bg-slate-800 dark:border-slate-700">flowchart TD
A([Pedido Recebido]) --> B{Estoque OK?}
B -->|Sim| C[Separar Produto]
B -->|Não| D[Avisar Compras]
C --> E([Enviar ao Cliente])</textarea>
            <div class="mt-3 flex justify-end gap-2">
                <button onclick="document.getElementById('mermaidModal').classList.add('hidden')" class="px-3 py-1.5 text-xs border rounded" data-i18n="btn_cancel">Cancelar</button>
                <button onclick="VisioEngine.importFromMermaid(document.getElementById('mermaidInput').value);document.getElementById('mermaidModal').classList.add('hidden')" class="px-4 py-1.5 text-xs font-bold bg-purple-600 text-white rounded" data-i18n="btn_generate">Gerar Diagrama</button>
            </div>
        </div>
    </div>

    <script>
        const visI18n = {
            pt: {
                tpl_select: "Modelos Prontos...", tpl_sales: "Fluxograma Aprovação", tpl_org: "Organograma",
                tpl_cloud: "Arquitetura Cloud", tpl_bpmn: "BPMN Pedido", edge_ortho: "Conector Ortogonal",
                edge_curved: "Conector Curvo", btn_mermaid: "Mermaid Texto", btn_cloud: "Nuvem",
                stencils_title: "Formas & Stencils", inspector_title: "Propriedades",
                mermaid_modal_title: "Gerar Diagrama por Texto (Mermaid)", btn_cancel: "Cancelar", btn_generate: "Gerar Diagrama"
            },
            en: {
                tpl_select: "Templates...", tpl_sales: "Approval Flowchart", tpl_org: "Org Chart",
                tpl_cloud: "Cloud Architecture", tpl_bpmn: "BPMN Order Flow", edge_ortho: "Orthogonal Connector",
                edge_curved: "Curved Connector", btn_mermaid: "Text-to-Diagram", btn_cloud: "Cloud",
                stencils_title: "Shapes & Stencils", inspector_title: "Inspector",
                mermaid_modal_title: "Generate Diagram from Mermaid", btn_cancel: "Cancel", btn_generate: "Generate Diagram"
            }
        };

        let curLang = localStorage.getItem('officeclone_lang') || localStorage.getItem('office_lang') || localStorage.getItem('4u_lang') || ((navigator.language || '').toLowerCase().startsWith('pt') ? 'pt' : 'en');
        function setVisioLang(lang) {
            curLang = lang;
            localStorage.setItem('officeclone_lang', lang);
            localStorage.setItem('office_lang', lang);
            localStorage.setItem('4u_lang', lang);
            applyVisioLang();
        }
        function applyVisioLang() {
            const dict = visI18n[curLang] || visI18n.pt;
            dict.btn_import = curLang === 'en' ? 'Open' : 'Abrir';
            document.documentElement.setAttribute('data-office-lang', curLang);
            document.documentElement.lang = curLang === 'en' ? 'en' : 'pt-BR';
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const k = el.getAttribute('data-i18n');
                if (dict[k]) el.textContent = dict[k];
            });
            document.getElementById('visLangPt').className = 'px-1.5 py-0.5 rounded cursor-pointer ' + (curLang === 'pt' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500');
            document.getElementById('visLangEn').className = 'px-1.5 py-0.5 rounded cursor-pointer ' + (curLang === 'en' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-500');
            renderStencilSidebar();
            if (window.VisioEngine && typeof VisioEngine.renderInspector === 'function') {
                VisioEngine.renderInspector();
            }
            if (window.GoogleAuth && typeof GoogleAuth.renderAuthUI === 'function') {
                GoogleAuth.renderAuthUI();
            }
        }

        function renderStencilSidebar() {
            const box = document.getElementById('visioStencilsContainer');
            if (!box || !window.VisioEngine) return;
            const catNames = {
                flowchart: curLang === 'en' ? 'Flowchart' : 'Fluxograma',
                bpmn: 'BPMN',
                org: curLang === 'en' ? 'Org Chart' : 'Organograma',
                cloud: 'Cloud / Rede',
                uml: 'UML'
            };
            box.innerHTML = '';
            Object.entries(VisioEngine.STENCILS).forEach(([cat, items]) => {
                const grp = document.createElement('div');
                grp.innerHTML = `<div class="font-bold text-slate-600 dark:text-slate-300 mb-1.5">${catNames[cat] || cat}</div>`;
                const grid = document.createElement('div');
                grid.className = 'grid grid-cols-2 gap-1.5';
                items.forEach(def => {
                    const btn = document.createElement('button');
                    btn.className = 'p-2 border border-slate-200 dark:border-slate-700 hover:border-indigo-500 rounded-lg bg-slate-50 dark:bg-slate-800 text-[11px] font-medium text-center transition cursor-pointer';
                    btn.textContent = curLang === 'en' ? def.en : def.pt;
                    btn.onclick = () => VisioEngine.addNodeFromStencil(def);
                    grid.appendChild(btn);
                });
                grp.appendChild(grid);
                box.appendChild(grp);
            });
        }

        function openMermaidModal() {
            document.getElementById('mermaidModal').classList.remove('hidden');
        }

        document.addEventListener('keydown', (e) => {
            const tag = (e.target.tagName || '').toLowerCase();
            if (tag === 'input' || tag === 'textarea') return;
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') { e.preventDefault(); VisioEngine.undo(); }
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y') { e.preventDefault(); VisioEngine.redo(); }
            if (e.key === 'Delete' || e.key === 'Backspace') { VisioEngine.deleteSelected(); }
        });

        document.addEventListener('DOMContentLoaded', () => {
            applyVisioLang();
            VisioEngine.init();
            if (window.GoogleAuth) GoogleAuth.init();
            if (window.OfficeCloud && typeof OfficeCloud.autoLoadFromUrl === 'function') {
                OfficeCloud.autoLoadFromUrl('visio', (doc) => {
                    if (doc && doc.data) VisioEngine.loadCloudPayload(doc.data, doc.id);
                });
            }
        });
    </script>
</body>
</html>
