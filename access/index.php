<?php
header("Cache-Control: no-cache, no-store, must-revalidate");
$assetVer = time();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AccessClone Pro - Banco de Dados Relacional &amp; SQL</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=20261120-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <script src="../js/google-auth.js?v=<?= $assetVer ?>"></script>
    <script src="../js/office-cloud.js?v=<?= $assetVer ?>"></script>
    <script src="js/access-engine.js?v=<?= $assetVer ?>"></script>
    <style>
        @media print {
            header, aside { display: none !important; }
            #accReportToolbar { display: none !important; }
        }
    </style>
</head>
<body class="h-full flex flex-col bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 overflow-hidden">

    <header class="h-12 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 px-3 flex items-center gap-2 flex-shrink-0 overflow-x-auto">
        <a href="../index.php" class="px-2.5 py-1 bg-rose-700 hover:bg-rose-800 text-white rounded text-xs font-bold flex items-center gap-1 flex-shrink-0">← OfficeClone®</a>
        <div class="flex items-center gap-1.5 font-bold text-sm flex-shrink-0">
            <i class="fa-solid fa-database text-rose-600"></i>
            <span>AccessClone</span>
            <input id="accDbNameInput" value="Loja_4U" onchange="db.name=this.value;saveDb()" class="ml-1 px-2 py-0.5 text-xs font-semibold border border-transparent hover:border-slate-300 focus:border-rose-500 rounded bg-transparent outline-none w-28">
        </div>

        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 p-1 rounded-lg text-xs font-semibold ml-2">
            <button data-atab="datasheet" onclick="switchAccessTab('datasheet')" class="atab-btn px-2.5 py-1 rounded bg-white dark:bg-slate-700 text-rose-700 shadow-sm" data-i18n="tab_data">Folha de Dados</button>
            <button data-atab="design" onclick="switchAccessTab('design')" class="atab-btn px-2.5 py-1 rounded" data-i18n="tab_design">Modo Design</button>
            <button data-atab="relations" onclick="switchAccessTab('relations')" class="atab-btn px-2.5 py-1 rounded" data-i18n="tab_er">Relacionamentos</button>
            <button data-atab="sql" onclick="switchAccessTab('sql')" class="atab-btn px-2.5 py-1 rounded" data-i18n="tab_sql">Consultas SQL</button>
            <button data-atab="forms" onclick="switchAccessTab('forms')" class="atab-btn px-2.5 py-1 rounded" data-i18n="tab_forms">Formulário</button>
            <button data-atab="reports" onclick="switchAccessTab('reports')" class="atab-btn px-2.5 py-1 rounded" data-i18n="tab_reports">Relatório</button>
        </div>

        <div class="ml-auto flex items-center gap-1.5 flex-shrink-0">
            <button onclick="exportSqlFile()" class="px-2 py-1 bg-slate-200 dark:bg-slate-800 rounded text-xs font-bold">.SQL</button>
            <button onclick="exportTableXlsx()" class="px-2 py-1 bg-emerald-600 text-white rounded text-xs font-bold">.XLSX</button>
            <label class="px-2 py-1 bg-amber-600 text-white rounded text-xs font-bold cursor-pointer">
                Importar CSV/XLSX
                <input type="file" accept=".csv,.xlsx,.json" class="hidden" onchange="importDataFile(event)">
            </label>
            <button onclick="openAccessCloud()" class="px-2.5 py-1 bg-sky-600 hover:bg-sky-700 text-white rounded text-xs font-bold flex items-center gap-1"><i class="fa-solid fa-cloud"></i> <span data-i18n="btn_cloud">Nuvem</span></button>
            <div class="flex bg-slate-200 dark:bg-slate-800 rounded p-0.5 text-[11px] font-bold">
                <button id="accLangPt" onclick="setAccessLang('pt')" class="px-1.5 py-0.5 rounded bg-white text-rose-700">PT</button>
                <button id="accLangEn" onclick="setAccessLang('en')" class="px-1.5 py-0.5 rounded">EN</button>
            </div>
            <div id="googleAuthContainer" class="flex items-center"></div>
        </div>
    </header>

    <div class="flex-1 flex overflow-hidden">
        <!-- Object Explorer -->
        <aside class="w-56 bg-white dark:bg-slate-900 border-r border-slate-200 dark:border-slate-800 p-3 overflow-y-auto flex-shrink-0 space-y-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold uppercase text-slate-500" data-i18n="explorer_tables">Tabelas</span>
                    <button onclick="createNewTable()" class="px-2 py-0.5 bg-rose-600 text-white rounded text-[11px] font-bold">+ Nova</button>
                </div>
                <div id="accTablesList" class="space-y-1 text-xs"></div>
            </div>
            <div class="pt-3 border-t border-slate-200 dark:border-slate-800">
                <div class="text-xs font-bold uppercase text-slate-500 mb-2" data-i18n="explorer_queries">Consultas Salvas</div>
                <div id="accSavedQueriesList" class="space-y-1 text-xs"></div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-auto p-5">
            <!-- 1. Datasheet -->
            <section id="apanel-datasheet" class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                    <div class="font-bold text-sm flex items-center gap-2"><i class="fa-solid fa-table text-rose-600"></i> <span id="accActiveTableLabel">clientes</span></div>
                    <div class="flex items-center gap-2 text-xs">
                        <input id="accFilterInput" oninput="renderDatasheet()" placeholder="Filtrar registros..." class="border rounded px-2.5 py-1 dark:bg-slate-800 dark:border-slate-700">
                        <button onclick="addDatasheetRow()" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded font-bold">+ Novo Registro</button>
                    </div>
                </div>
                <div id="accDatasheetWrap" class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-x-auto"></div>
            </section>

            <!-- 2. Design View -->
            <section id="apanel-design" class="hidden space-y-3">
                <div class="flex items-center justify-between bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                    <div class="font-bold text-sm">Estrutura da Tabela: <span id="accDesignTableName"></span></div>
                    <button onclick="addDesignField()" class="px-3 py-1 bg-rose-600 text-white rounded text-xs font-bold">+ Adicionar Campo</button>
                </div>
                <div id="accDesignWrap" class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-x-auto"></div>
            </section>

            <!-- 3. ER Diagram -->
            <section id="apanel-relations" class="hidden space-y-3">
                <div class="flex flex-wrap items-center gap-2 bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200 dark:border-slate-800 text-xs">
                    <strong class="mr-2">🔗 Criar Relacionamento (FK):</strong>
                    <select id="erFromSel" class="border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700"></select>
                    <span>→</span>
                    <select id="erToSel" class="border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700"></select>
                    <button onclick="addRelationship()" class="px-3 py-1 bg-rose-600 text-white rounded font-bold">Vincular FK</button>
                </div>
                <div id="accErCanvasWrap" class="relative bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-hidden" style="height:480px;">
                    <svg id="accErLines" width="100%" height="100%" class="absolute inset-0 pointer-events-none"></svg>
                    <div id="accErCards" class="absolute inset-0"></div>
                </div>
            </section>

            <!-- 4. SQL Query Console -->
            <section id="apanel-sql" class="hidden space-y-3">
                <div class="bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold">Console SQL (SELECT, INNER/LEFT JOIN, WHERE, GROUP BY, ORDER BY, INSERT, UPDATE, DELETE)</span>
                        <div class="flex gap-2">
                            <button onclick="saveCurrentQuery()" class="px-2.5 py-1 border rounded font-semibold">💾 Salvar Consulta</button>
                            <button onclick="runSqlConsole()" class="px-4 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded font-bold">▶ Executar SQL</button>
                        </div>
                    </div>
                    <textarea id="accSqlInput" rows="4" class="w-full border rounded-lg p-3 font-mono text-xs bg-slate-50 dark:bg-slate-800 dark:border-slate-700">SELECT c.nome AS cliente, c.cidade, SUM(p.qtd * pr.preco) AS total_vendas FROM pedidos p INNER JOIN clientes c ON p.cliente_id = c.id INNER JOIN produtos pr ON p.produto_id = pr.id GROUP BY c.nome, c.cidade ORDER BY total_vendas DESC</textarea>
                </div>
                <div id="accSqlOutput" class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-x-auto p-3 text-xs"></div>
            </section>

            <!-- 5. Auto CRUD Form -->
            <section id="apanel-forms" class="hidden max-w-xl mx-auto space-y-3">
                <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-sm">📋 Formulário Automático: <span id="accFormTblName"></span></h3>
                        <span id="accFormCounter" class="text-xs text-slate-500">Registro 1 de 1</span>
                    </div>
                    <div id="accFormFields" class="space-y-3 text-xs"></div>
                    <div class="flex items-center justify-between pt-3 border-t border-slate-200 dark:border-slate-800 text-xs">
                        <div class="flex gap-1">
                            <button onclick="formNav('first')" class="px-2.5 py-1 border rounded">⏮</button>
                            <button onclick="formNav('prev')" class="px-2.5 py-1 border rounded">◀</button>
                            <button onclick="formNav('next')" class="px-2.5 py-1 border rounded">▶</button>
                            <button onclick="formNav('last')" class="px-2.5 py-1 border rounded">⏭</button>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="formNewRecord()" class="px-3 py-1.5 bg-emerald-600 text-white rounded font-bold">+ Novo</button>
                            <button onclick="formDeleteRecord()" class="px-3 py-1.5 bg-red-600 text-white rounded font-bold">Excluir</button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 6. Printable Report -->
            <section id="apanel-reports" class="hidden space-y-3">
                <div id="accReportToolbar" class="flex justify-between items-center bg-white dark:bg-slate-900 p-3 rounded-xl border border-slate-200 dark:border-slate-800 text-xs">
                    <strong>📄 Relatório Formatado &amp; Totais</strong>
                    <button onclick="window.print()" class="px-3 py-1.5 bg-rose-600 text-white rounded font-bold">🖨️ Imprimir / Salvar PDF</button>
                </div>
                <div id="accReportCard" class="bg-white text-slate-900 rounded-xl p-6 border border-slate-200 shadow-sm"></div>
            </section>
        </main>
    </div>

    <script>
        let db = null;
        let activeTable = 'clientes';
        let formRowIdx = 0;
        let cloudDocId = null;
        let curLang = localStorage.getItem('office_lang') || ((navigator.language || '').toLowerCase().startsWith('pt') ? 'pt' : 'en');

        const accI18n = {
            pt: { tab_data: "Folha de Dados", tab_design: "Modo Design", tab_er: "Relacionamentos", tab_sql: "Consultas SQL", tab_forms: "Formulário", tab_reports: "Relatório", btn_cloud: "Nuvem", explorer_tables: "Tabelas", explorer_queries: "Consultas Salvas" },
            en: { tab_data: "Datasheet", tab_design: "Design View", tab_er: "Relationships", tab_sql: "SQL Queries", tab_forms: "Form View", tab_reports: "Report", btn_cloud: "Cloud", explorer_tables: "Tables", explorer_queries: "Saved Queries" }
        };

        function setAccessLang(l) { curLang = l; localStorage.setItem('office_lang', l); applyAccessLang(); }
        function applyAccessLang() {
            const d = accI18n[curLang] || accI18n.pt;
            document.querySelectorAll('[data-i18n]').forEach(el => { const k = el.getAttribute('data-i18n'); if (d[k]) el.textContent = d[k]; });
            document.getElementById('accLangPt').className = 'px-1.5 py-0.5 rounded ' + (curLang === 'pt' ? 'bg-white text-rose-700 shadow-sm' : 'text-slate-500');
            document.getElementById('accLangEn').className = 'px-1.5 py-0.5 rounded ' + (curLang === 'en' ? 'bg-white text-rose-700 shadow-sm' : 'text-slate-500');
        }

        function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;'); }

        function updateCellSafe(rIdx, colIdx, rawVal) {
            const tbl = db.tables[activeTable];
            if (!tbl || !tbl.rows[rIdx] || !tbl.columns[colIdx]) return;
            const c = tbl.columns[colIdx];
            const val = (c.type === 'INTEGER' || c.type === 'REAL') ? (rawVal === '' ? null : (Number(rawVal) || 0)) : rawVal;
            const cand = Object.assign({}, tbl.rows[rIdx], { [c.name]: val });
            try {
                AccessEngine.validateRowConstraints(db, tbl, cand, rIdx);
                tbl.rows[rIdx][c.name] = val;
                saveDb();
            } catch (e) {
                alert('❌ ' + e.message);
                renderDatasheet();
                renderAutoForm();
            }
        }

        function deleteRowSafe(rIdx) {
            const tbl = db.tables[activeTable];
            if (!tbl || !tbl.rows[rIdx]) return;
            try {
                AccessEngine.validateDeleteConstraints(db, tbl.name, [tbl.rows[rIdx]]);
                tbl.rows.splice(rIdx, 1);
                saveDb();
                renderExplorer();
                renderDatasheet();
            } catch (e) {
                alert('❌ ' + e.message);
            }
        }
        function saveDb() { try { localStorage.setItem('accessclone_db_v1', JSON.stringify(db)); } catch (_) {} }

        function initDb() {
            const raw = localStorage.getItem('accessclone_db_v1');
            if (raw) { try { db = JSON.parse(raw); } catch (_) {} }
            if (!db || !db.tables) db = AccessEngine.createStarterDb();
            if (!db.tables[activeTable]) activeTable = Object.keys(db.tables)[0];
            document.getElementById('accDbNameInput').value = db.name || 'Loja_4U';
            renderExplorer();
            renderDatasheet();
        }

        function renderExplorer() {
            document.getElementById('accTablesList').innerHTML = Object.keys(db.tables).map(t => `
                <div onclick="selectTable('${esc(t)}')" class="px-2.5 py-1.5 rounded-lg cursor-pointer flex justify-between items-center ${t === activeTable ? 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 font-bold' : 'hover:bg-slate-100 dark:hover:bg-slate-800'}">
                    <span><i class="fa-solid fa-table mr-1.5"></i>${esc(t)}</span>
                    <span class="text-[10px] opacity-60">${db.tables[t].rows.length}</span>
                </div>`).join('');

            document.getElementById('accSavedQueriesList').innerHTML = (db.savedQueries || []).map((q, i) => `
                <div onclick="document.getElementById('accSqlInput').value=db.savedQueries[${i}].sql;switchAccessTab('sql');runSqlConsole()" class="px-2.5 py-1.5 rounded-lg cursor-pointer hover:bg-slate-100 dark:hover:bg-slate-800 truncate">
                    <i class="fa-solid fa-bolt text-amber-500 mr-1"></i>${esc(q.name)}
                </div>`).join('');
        }

        function selectTable(t) {
            activeTable = t;
            formRowIdx = 0;
            renderExplorer();
            renderDatasheet();
            renderDesign();
            renderAutoForm();
            renderReport();
        }

        function createNewTable() {
            const name = prompt('Nome da nova tabela (sem espaços):');
            if (!name || !/^[a-zA-Z_][a-zA-Z0-9_]*$/.test(name.trim())) return;
            const n = name.trim();
            if (db.tables[n]) return alert('Tabela já existe.');
            AccessEngine.executeSql(db, `CREATE TABLE ${n} (id INTEGER PRIMARY KEY, nome TEXT, valor REAL)`);
            saveDb();
            selectTable(n);
        }

        function switchAccessTab(tab) {
            document.querySelectorAll('.atab-btn').forEach(b => {
                const act = b.dataset.atab === tab;
                b.className = 'atab-btn px-2.5 py-1 rounded ' + (act ? 'bg-white dark:bg-slate-700 text-rose-700 shadow-sm' : '');
            });
            ['datasheet', 'design', 'relations', 'sql', 'forms', 'reports'].forEach(p => {
                document.getElementById('apanel-' + p).classList.toggle('hidden', p !== tab);
            });
            if (tab === 'datasheet') renderDatasheet();
            if (tab === 'design') renderDesign();
            if (tab === 'relations') renderErDiagram();
            if (tab === 'forms') renderAutoForm();
            if (tab === 'reports') renderReport();
        }

        function renderDatasheet() {
            const tbl = db.tables[activeTable];
            if (!tbl) return;
            document.getElementById('accActiveTableLabel').textContent = tbl.name;
            const q = (document.getElementById('accFilterInput').value || '').toLowerCase();
            const cols = tbl.columns;
            const rowsHtml = tbl.rows.map((r, rIdx) => {
                const match = !q || cols.some(c => String(r[c.name] ?? '').toLowerCase().includes(q));
                if (!match) return '';
                return `<tr class="border-b border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                    ${cols.map((c, cIdx) => `<td class="border-r border-slate-200 dark:border-slate-800 p-1"><input value="${esc(r[c.name] ?? '')}" onchange="updateCellSafe(${rIdx},${cIdx},this.value)" class="w-full bg-transparent px-1.5 py-1 text-xs outline-none focus:bg-rose-50 dark:focus:bg-slate-800 rounded"></td>`).join('')}
                    <td class="p-1 text-center"><button onclick="deleteRowSafe(${rIdx})" class="text-red-500 text-xs px-2">✕</button></td>
                </tr>`;
            }).join('');

            document.getElementById('accDatasheetWrap').innerHTML = `
                <table class="w-full border-collapse text-xs">
                    <thead><tr class="bg-slate-100 dark:bg-slate-800 text-left">
                        ${cols.map(c => `<th class="p-2 border-r border-slate-200 dark:border-slate-700 font-bold">${c.pk ? '🔑 ' : (c.fk ? '🔗 ' : '')}${esc(c.name)} <span class="text-[10px] opacity-60">(${c.type})</span></th>`).join('')}
                        <th class="p-2 w-12 text-center">Ações</th>
                    </tr></thead>
                    <tbody>${rowsHtml}</tbody>
                </table>`;
        }

        function addDatasheetRow() {
            const tbl = db.tables[activeTable];
            if (!tbl) return;
            const row = {};
            tbl.columns.forEach(c => {
                if (c.pk) {
                    const maxId = tbl.rows.reduce((m, r) => Math.max(m, Number(r[c.name]) || 0), 0);
                    row[c.name] = maxId + 1;
                } else if (c.type === 'INTEGER' || c.type === 'REAL') {
                    row[c.name] = 0;
                } else {
                    row[c.name] = '';
                }
            });
            tbl.rows.push(row);
            saveDb();
            renderExplorer();
            renderDatasheet();
        }

        function renderDesign() {
            const tbl = db.tables[activeTable];
            if (!tbl) return;
            document.getElementById('accDesignTableName').textContent = tbl.name;
            document.getElementById('accDesignWrap').innerHTML = `
                <table class="w-full border-collapse text-xs">
                    <thead><tr class="bg-slate-100 dark:bg-slate-800 text-left">
                        <th class="p-2.5">Campo</th><th class="p-2.5">Tipo</th><th class="p-2.5">PK</th><th class="p-2.5">Chave Estrangeira (FK)</th><th class="p-2.5">Excluir</th>
                    </tr></thead>
                    <tbody>
                        ${tbl.columns.map((c, idx) => `
                            <tr class="border-b border-slate-200 dark:border-slate-800">
                                <td class="p-2"><input value="${esc(c.name)}" onchange="renameField(${idx}, this.value)" class="border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700"></td>
                                <td class="p-2"><select onchange="db.tables['${esc(tbl.name)}'].columns[${idx}].type=this.value;saveDb()" class="border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700">
                                    ${['INTEGER','TEXT','REAL','DATE','BOOLEAN'].map(tp => `<option value="${tp}" ${c.type===tp?'selected':''}>${tp}</option>`).join('')}
                                </select></td>
                                <td class="p-2"><input type="checkbox" ${c.pk?'checked':''} onchange="db.tables['${esc(tbl.name)}'].columns[${idx}].pk=this.checked;saveDb()"></td>
                                <td class="p-2"><input value="${esc(c.fk||'')}" placeholder="tabela.coluna" onchange="db.tables['${esc(tbl.name)}'].columns[${idx}].fk=this.value||undefined;saveDb()" class="border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700"></td>
                                <td class="p-2"><button onclick="db.tables['${esc(tbl.name)}'].columns.splice(${idx},1);saveDb();renderDesign()" class="text-red-600">✕</button></td>
                            </tr>`).join('')}
                    </tbody>
                </table>`;
        }

        function renameField(idx, nextName) {
            const tbl = db.tables[activeTable];
            const clean = nextName.trim();
            if (!clean) return;
            const old = tbl.columns[idx].name;
            tbl.columns[idx].name = clean;
            tbl.rows.forEach(r => { r[clean] = r[old]; if (old !== clean) delete r[old]; });
            saveDb();
            renderDesign();
        }

        function addDesignField() {
            const tbl = db.tables[activeTable];
            const name = prompt('Nome do novo campo:');
            if (!name || !name.trim()) return;
            tbl.columns.push({ name: name.trim(), type: 'TEXT', pk: false });
            tbl.rows.forEach(r => { r[name.trim()] = ''; });
            saveDb();
            renderDesign();
        }

        function renderErDiagram() {
            const allFields = [];
            Object.values(db.tables).forEach(t => t.columns.forEach(c => allFields.push(`${t.name}.${c.name}`)));
            document.getElementById('erFromSel').innerHTML = allFields.map(f => `<option value="${esc(f)}">${esc(f)}</option>`).join('');
            document.getElementById('erToSel').innerHTML = allFields.map(f => `<option value="${esc(f)}">${esc(f)}</option>`).join('');

            const cardsBox = document.getElementById('accErCards');
            cardsBox.innerHTML = Object.values(db.tables).map(t => `
                <div class="er-card absolute bg-white dark:bg-slate-800 border-2 border-slate-300 dark:border-slate-600 rounded-xl shadow-md w-48 text-xs select-none" data-tbl="${esc(t.name)}" style="left:${t.x || 60}px;top:${t.y || 60}px;cursor:move;">
                    <div class="bg-rose-700 text-white px-3 py-1.5 font-bold rounded-t-lg">${esc(t.name)}</div>
                    <div class="p-2 space-y-1">
                        ${t.columns.map(c => `<div class="flex justify-between"><span>${c.pk ? '🔑 ' : (c.fk ? '🔗 ' : '')}${esc(c.name)}</span><span class="opacity-60 text-[10px]">${c.type}</span></div>`).join('')}
                    </div>
                </div>`).join('');

            cardsBox.querySelectorAll('.er-card').forEach(card => {
                card.onmousedown = (ev) => {
                    const tbl = db.tables[card.dataset.tbl];
                    const x0 = tbl.x || 60, y0 = tbl.y || 60, sx = ev.clientX, sy = ev.clientY;
                    const mv = (m) => {
                        tbl.x = Math.max(10, x0 + m.clientX - sx);
                        tbl.y = Math.max(10, y0 + m.clientY - sy);
                        card.style.left = tbl.x + 'px';
                        card.style.top = tbl.y + 'px';
                        drawErLines();
                    };
                    const up = () => { window.removeEventListener('mousemove', mv); window.removeEventListener('mouseup', up); saveDb(); };
                    window.addEventListener('mousemove', mv);
                    window.addEventListener('mouseup', up);
                };
            });
            drawErLines();
        }

        function drawErLines() {
            const svg = document.getElementById('accErLines');
            let paths = '';
            Object.values(db.tables).forEach(t => {
                t.columns.forEach(c => {
                    if (!c.fk) return;
                    const [tgtName] = c.fk.split('.');
                    const tgt = db.tables[tgtName];
                    if (!tgt) return;
                    const x1 = (t.x || 60) + 96, y1 = (t.y || 60) + 45;
                    const x2 = (tgt.x || 60) + 96, y2 = (tgt.y || 60) + 45;
                    paths += `<line x1="${x1}" y1="${y1}" x2="${x2}" y2="${y2}" stroke="#e11d48" stroke-width="2" stroke-dasharray="5,3"/>`;
                });
            });
            svg.innerHTML = paths;
        }

        function addRelationship() {
            const from = document.getElementById('erFromSel').value;
            const to = document.getElementById('erToSel').value;
            const [tName, cName] = from.split('.');
            const col = db.tables[tName] && db.tables[tName].columns.find(c => c.name === cName);
            if (col && to !== from) {
                col.fk = to;
                saveDb();
                renderErDiagram();
            }
        }

        function runSqlConsole() {
            const sql = document.getElementById('accSqlInput').value;
            const out = document.getElementById('accSqlOutput');
            try {
                const res = AccessEngine.executeSql(db, sql);
                saveDb();
                renderExplorer();
                if (res.type === 'select') {
                    out.innerHTML = `
                        <div class="text-emerald-700 font-bold mb-2">✓ ${res.rows.length} registro(s) retornado(s).</div>
                        <table class="w-full border-collapse text-xs">
                            <thead><tr class="bg-slate-100 dark:bg-slate-800">${res.columns.map(c => `<th class="p-2 border text-left">${esc(c)}</th>`).join('')}</tr></thead>
                            <tbody>${res.rows.map(r => `<tr>${res.columns.map(c => `<td class="p-2 border">${esc(r[c] ?? '')}</td>`).join('')}</tr>`).join('')}</tbody>
                        </table>`;
                } else {
                    out.innerHTML = `<div class="p-3 bg-emerald-50 text-emerald-800 rounded font-bold">✓ ${esc(res.message)}</div>`;
                }
            } catch (err) {
                out.innerHTML = `<div class="p-3 bg-red-50 text-red-700 rounded font-bold">✕ Erro SQL: ${esc(err.message)}</div>`;
            }
        }

        function saveCurrentQuery() {
            const name = prompt('Nome da Consulta:');
            if (!name || !name.trim()) return;
            if (!db.savedQueries) db.savedQueries = [];
            db.savedQueries.push({ name: name.trim(), sql: document.getElementById('accSqlInput').value });
            saveDb();
            renderExplorer();
        }

        function renderAutoForm() {
            const tbl = db.tables[activeTable];
            if (!tbl) return;
            document.getElementById('accFormTblName').textContent = tbl.name;
            if (!tbl.rows.length) {
                document.getElementById('accFormCounter').textContent = '0 / 0';
                document.getElementById('accFormFields').innerHTML = '<div class="text-slate-400">Tabela sem registros. Clique em + Novo.</div>';
                return;
            }
            formRowIdx = Math.max(0, Math.min(tbl.rows.length - 1, formRowIdx));
            const row = tbl.rows[formRowIdx];
            document.getElementById('accFormCounter').textContent = `Registro ${formRowIdx + 1} de ${tbl.rows.length}`;
            document.getElementById('accFormFields').innerHTML = tbl.columns.map((c, cIdx) => `
                <div>
                    <label class="block font-bold mb-1">${c.pk ? '🔑 ' : ''}${esc(c.name)} <span class="text-[10px] opacity-60">(${c.type})</span></label>
                    <input value="${esc(row[c.name] ?? '')}" onchange="updateCellSafe(${formRowIdx},${cIdx},this.value);renderDatasheet()" class="w-full border rounded px-3 py-1.5 dark:bg-slate-800 dark:border-slate-700">
                </div>`).join('');
        }

        function formNav(dir) {
            const tbl = db.tables[activeTable];
            if (!tbl || !tbl.rows.length) return;
            if (dir === 'first') formRowIdx = 0;
            if (dir === 'prev') formRowIdx = Math.max(0, formRowIdx - 1);
            if (dir === 'next') formRowIdx = Math.min(tbl.rows.length - 1, formRowIdx + 1);
            if (dir === 'last') formRowIdx = tbl.rows.length - 1;
            renderAutoForm();
        }

        function formNewRecord() { addDatasheetRow(); formRowIdx = db.tables[activeTable].rows.length - 1; renderAutoForm(); }
        function formDeleteRecord() {
            const tbl = db.tables[activeTable];
            if (!tbl || !tbl.rows.length) return;
            tbl.rows.splice(formRowIdx, 1);
            saveDb();
            renderExplorer();
            renderAutoForm();
        }

        function renderReport() {
            const tbl = db.tables[activeTable];
            if (!tbl) return;
            const cols = tbl.columns;
            const totals = {};
            cols.forEach(c => {
                if (c.type === 'INTEGER' || c.type === 'REAL') {
                    totals[c.name] = tbl.rows.reduce((s, r) => s + (Number(r[c.name]) || 0), 0);
                }
            });
            document.getElementById('accReportCard').innerHTML = `
                <h2 class="text-xl font-extrabold mb-1">Relatório: ${esc(tbl.name)}</h2>
                <p class="text-xs text-slate-500 mb-4">${tbl.rows.length} registros • Banco: ${esc(db.name)}</p>
                <table class="w-full border-collapse text-xs">
                    <thead><tr class="bg-slate-100">${cols.map(c => `<th class="p-2 border text-left">${esc(c.name)}</th>`).join('')}</tr></thead>
                    <tbody>${tbl.rows.map(r => `<tr>${cols.map(c => `<td class="p-2 border">${esc(r[c.name] ?? '')}</td>`).join('')}</tr>`).join('')}</tbody>
                    <tfoot><tr class="bg-rose-50 font-bold">${cols.map(c => `<td class="p-2 border">${totals[c.name] !== undefined && !c.pk ? 'Σ ' + totals[c.name].toFixed(2) : ''}</td>`).join('')}</tr></tfoot>
                </table>`;
        }

        function exportSqlFile() {
            const sql = AccessEngine.exportSqlDump(db);
            const blob = new Blob([sql], { type: 'text/sql;charset=utf-8' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `${db.name || 'database'}.sql`;
            a.click();
        }

        function exportTableXlsx() {
            const tbl = db.tables[activeTable];
            if (!tbl || typeof XLSX === 'undefined') return;
            const headers = tbl.columns.map(c => c.name);
            const aoa = [headers, ...tbl.rows.map(r => headers.map(h => r[h] ?? ''))];
            const ws = XLSX.utils.aoa_to_sheet(aoa);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, tbl.name.slice(0, 31));
            XLSX.writeFile(wb, `${tbl.name}.xlsx`);
        }

        function importDataFile(ev) {
            const file = ev.target.files[0];
            if (!file) return;
            const tName = file.name.replace(/\.[^/.]+$/, '').replace(/[^a-zA-Z0-9_]/g, '_') || 'imported_table';
            const reader = new FileReader();
            reader.onload = (e) => {
                let aoa = [];
                if (file.name.toLowerCase().endsWith('.json')) {
                    const parsed = JSON.parse(e.target.result);
                    if (parsed && parsed.tables) { db = parsed; saveDb(); initDb(); return; }
                } else if (typeof XLSX !== 'undefined') {
                    const wb = XLSX.read(e.target.result, { type: 'array' });
                    aoa = XLSX.utils.sheet_to_json(wb.Sheets[wb.SheetNames[0]], { header: 1 });
                }
                if (aoa.length >= 1) {
                    const headers = aoa[0].map((h, i) => String(h || 'col_' + i).replace(/[^a-zA-Z0-9_]/g, '_'));
                    const rows = aoa.slice(1).filter(r => r.some(x => x !== undefined && x !== '')).map(r => {
                        const o = {};
                        headers.forEach((h, i) => { o[h] = r[i] ?? ''; });
                        return o;
                    });
                    db.tables[tName] = {
                        name: tName, x: 100, y: 100,
                        columns: headers.map((h, i) => ({ name: h, type: i === 0 ? 'INTEGER' : 'TEXT', pk: i === 0 })),
                        rows
                    };
                    saveDb();
                    selectTable(tName);
                }
            };
            if (file.name.toLowerCase().endsWith('.json')) reader.readAsText(file);
            else reader.readAsArrayBuffer(file);
        }

        function openAccessCloud() {
            if (!window.OfficeCloud) return;
            OfficeCloud.openManagerModal({
                appType: 'access',
                getCurrentTitle: () => db.name || 'Banco Access',
                getCurrentData: () => db,
                onSaveComplete: (doc) => { if (doc && doc.id) cloudDocId = doc.id; },
                onOpenDoc: (doc) => {
                    if (doc && doc.data && doc.data.tables) {
                        cloudDocId = doc.id;
                        db = doc.data;
                        saveDb();
                        initDb();
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            applyAccessLang();
            initDb();
            if (window.GoogleAuth) GoogleAuth.init();
            if (window.OfficeCloud && typeof OfficeCloud.autoLoadFromUrl === 'function') {
                OfficeCloud.autoLoadFromUrl('access', (doc) => {
                    if (doc && doc.data && doc.data.tables) {
                        cloudDocId = doc.id;
                        db = doc.data;
                        saveDb();
                        initDb();
                    }
                });
            }
        });
    </script>
</body>
</html>
