/**
 * FormsClone App v2.0 — Form & Auto-Graded Quiz Builder, 9 Question Types + Sections,
 * SQLite API Backend, Chart.js Analytics, XLSX/CSV/ExcelClone Export & OfficeCloud Sync.
 */
(function (global) {
    'use strict';

    const QUESTION_TYPES = [
        { id: 'short_text', pt: 'Texto Curto', en: 'Short Text', icon: 'fa-font' },
        { id: 'long_text', pt: 'Parágrafo Longo', en: 'Long Text', icon: 'fa-align-left' },
        { id: 'multiple_choice', pt: 'Múltipla Escolha', en: 'Multiple Choice', icon: 'fa-circle-dot' },
        { id: 'checkboxes', pt: 'Caixas Seleção', en: 'Checkboxes', icon: 'fa-square-check' },
        { id: 'dropdown', pt: 'Lista Suspensa', en: 'Dropdown', icon: 'fa-caret-square-down' },
        { id: 'rating', pt: 'Avaliação (1-5 ★)', en: 'Rating (1-5 ★)', icon: 'fa-star' },
        { id: 'date', pt: 'Data', en: 'Date', icon: 'fa-calendar' },
        { id: 'likert', pt: 'Escala Likert', en: 'Likert Scale', icon: 'fa-sliders' },
        { id: 'file_url', pt: 'Link de Arquivo', en: 'File URL', icon: 'fa-link' },
        { id: 'section', pt: 'Nova Seção', en: 'Section Break', icon: 'fa-layer-group' }
    ];

    function esc(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    const FormsApp = {
        QUESTION_TYPES,
        form: {
            id: '',
            title: 'Pesquisa de Satisfação 4U',
            description: 'Responda rapidamente para nos ajudar a melhorar.',
            theme_color: '#6d28d9',
            is_quiz: false,
            is_published: true,
            questions: []
        },
        responsesData: [],
        statsData: {},
        charts: [],
        cloudDocId: null,

        isEn() { return localStorage.getItem('office_lang') === 'en'; },
        t(pt, en) { return this.isEn() ? en : pt; },

        init() {
            const raw = localStorage.getItem('formsclone_active_v1');
            if (raw) {
                try {
                    const p = JSON.parse(raw);
                    if (p && Array.isArray(p.questions)) this.form = p;
                } catch (_) {}
            }
            if (!this.form.questions.length) {
                this.loadStarterForm();
            }
            this.renderAll();
            this.refreshMyFormsList();
        },

        loadStarterForm() {
            this.form.questions = [
                { id: 'q1', type: 'short_text', label: this.t('Seu Nome Completo', 'Full Name'), required: true, options: [], points: 0, correctAnswer: '' },
                { id: 'q2', type: 'rating', label: this.t('Qual nota você dá para nossa suíte OfficeClone?', 'How would you rate OfficeClone Suite?'), required: true, options: [], points: 0, correctAnswer: '' },
                { id: 'q3', type: 'multiple_choice', label: this.t('Qual aplicativo você mais utiliza?', 'Which app do you use most?'), required: true, options: ['WordClone', 'ExcelClone', 'PointClone', 'ProjectClone'], points: 10, correctAnswer: 'ExcelClone' }
            ];
            this.saveLocal();
        },

        saveLocal() {
            try { localStorage.setItem('formsclone_active_v1', JSON.stringify(this.form)); } catch (_) {}
        },

        getHeaders() {
            const h = { 'Content-Type': 'application/json' };
            const tok = localStorage.getItem('user_token');
            if (tok) h['Authorization'] = 'Bearer ' + tok;
            const guest = global.OfficeCloud ? global.OfficeCloud.getGuestId() : (localStorage.getItem('office_guest_id') || 'guest_forms');
            h['X-Office-Guest'] = guest;
            return h;
        },

        addQuestion(type = 'short_text') {
            const q = {
                id: 'q_' + Date.now().toString(36) + '_' + Math.floor(Math.random() * 99),
                type,
                label: type === 'section' ? this.t('Seção 2', 'Section 2') : this.t('Nova Pergunta', 'New Question'),
                required: false,
                options: ['multiple_choice', 'checkboxes', 'dropdown'].includes(type) ? ['Opção 1', 'Opção 2', 'Opção 3']
                    : (type === 'likert' ? ['Discordo Totalmente', 'Discordo', 'Neutro', 'Concordo', 'Concordo Totalmente'] : []),
                points: this.form.is_quiz ? 10 : 0,
                correctAnswer: ''
            };
            this.form.questions.push(q);
            this.saveLocal();
            this.renderQuestions();
        },

        moveQuestion(idx, dir) {
            const nxt = idx + dir;
            if (nxt < 0 || nxt >= this.form.questions.length) return;
            const tmp = this.form.questions[idx];
            this.form.questions[idx] = this.form.questions[nxt];
            this.form.questions[nxt] = tmp;
            this.saveLocal();
            this.renderQuestions();
        },

        duplicateQuestion(idx) {
            const clone = JSON.parse(JSON.stringify(this.form.questions[idx]));
            clone.id = 'q_' + Date.now().toString(36);
            this.form.questions.splice(idx + 1, 0, clone);
            this.saveLocal();
            this.renderQuestions();
        },

        deleteQuestion(idx) {
            this.form.questions.splice(idx, 1);
            this.saveLocal();
            this.renderQuestions();
        },

        renderAll() {
            const titleEl = document.getElementById('frmTitleInput');
            const descEl = document.getElementById('frmDescInput');
            const themeEl = document.getElementById('frmThemeColor');
            const quizEl = document.getElementById('frmIsQuiz');
            if (titleEl) titleEl.value = this.form.title || '';
            if (descEl) descEl.value = this.form.description || '';
            if (themeEl) themeEl.value = this.form.theme_color || '#6d28d9';
            if (quizEl) quizEl.checked = !!this.form.is_quiz;
            this.renderQuestions();
            this.renderShareBox();
        },

        renderQuestions() {
            const list = document.getElementById('frmQuestionsList');
            if (!list) return;
            if (!this.form.questions.length) {
                list.innerHTML = `<div class="p-8 text-center text-sm text-slate-400 border-2 border-dashed rounded-xl">${this.t('Adicione perguntas usando os botões à esquerda.', 'Add questions from the palette on the left.')}</div>`;
                return;
            }
            list.innerHTML = this.form.questions.map((q, idx) => {
                const hasOpts = ['multiple_choice', 'checkboxes', 'dropdown', 'likert'].includes(q.type);
                const isSec = q.type === 'section';
                const optsHtml = hasOpts ? `
                    <div class="mt-2">
                        <label class="text-[11px] font-semibold text-slate-500">${this.t('Opções (1 por linha):', 'Options (1 per line):')}</label>
                        <textarea rows="3" oninput="FormsApp.form.questions[${idx}].options=this.value.split(/\\n/).map(x=>x.trim()).filter(Boolean);FormsApp.saveLocal()" class="w-full border rounded p-2 text-xs mt-1 dark:bg-slate-800 dark:border-slate-700">${esc((q.options || []).join('\n'))}</textarea>
                    </div>` : '';
                const quizHtml = (this.form.is_quiz && !isSec) ? `
                    <div class="mt-2 p-2 bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 rounded-lg grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                        <div>
                            <label class="block text-[11px] font-bold text-amber-800 dark:text-amber-300">${this.t('Resposta Correta (Gabarito):', 'Correct Answer:')}</label>
                            <input value="${esc(q.correctAnswer || '')}" oninput="FormsApp.form.questions[${idx}].correctAnswer=this.value;FormsApp.saveLocal()" class="w-full border rounded px-2 py-1 mt-0.5 dark:bg-slate-800 dark:border-slate-700" placeholder="Ex: ExcelClone">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-amber-800 dark:text-amber-300">${this.t('Pontos:', 'Points:')}</label>
                            <input type="number" min="0" value="${q.points || 0}" oninput="FormsApp.form.questions[${idx}].points=parseFloat(this.value)||0;FormsApp.saveLocal()" class="w-24 border rounded px-2 py-1 mt-0.5 dark:bg-slate-800 dark:border-slate-700">
                        </div>
                    </div>` : '';

                return `
                    <div class="bg-white dark:bg-slate-900 border ${isSec ? 'border-l-4 border-l-purple-600' : 'border-slate-200 dark:border-slate-800'} rounded-xl p-4 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="px-2 py-0.5 bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-200 rounded text-[11px] font-bold">#${idx + 1}</span>
                            <select onchange="FormsApp.form.questions[${idx}].type=this.value;FormsApp.saveLocal();FormsApp.renderQuestions()" class="text-xs border rounded px-2 py-1 dark:bg-slate-800 dark:border-slate-700">
                                ${QUESTION_TYPES.map(qt => `<option value="${qt.id}" ${qt.id === q.type ? 'selected' : ''}>${this.t(qt.pt, qt.en)}</option>`).join('')}
                            </select>
                            ${!isSec ? `<label class="flex items-center gap-1 text-xs ml-2 font-medium"><input type="checkbox" ${q.required ? 'checked' : ''} onchange="FormsApp.form.questions[${idx}].required=this.checked;FormsApp.saveLocal()"> ${this.t('Obrigatória', 'Required')}</label>` : ''}
                            <div class="ml-auto flex items-center gap-1 text-xs">
                                <button onclick="FormsApp.moveQuestion(${idx},-1)" class="px-2 py-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded">▲</button>
                                <button onclick="FormsApp.moveQuestion(${idx},1)" class="px-2 py-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded">▼</button>
                                <button onclick="FormsApp.duplicateQuestion(${idx})" class="px-2 py-1 hover:bg-slate-100 dark:hover:bg-slate-800 rounded" title="Duplicar"><i class="fa-regular fa-copy"></i></button>
                                <button onclick="FormsApp.deleteQuestion(${idx})" class="px-2 py-1 text-red-600 hover:bg-red-50 rounded" title="Excluir"><i class="fa-regular fa-trash-can"></i></button>
                            </div>
                        </div>
                        <input value="${esc(q.label)}" oninput="FormsApp.form.questions[${idx}].label=this.value;FormsApp.saveLocal()" class="w-full font-semibold text-sm border-b border-slate-200 dark:border-slate-700 focus:border-purple-500 pb-1 outline-none bg-transparent" placeholder="${this.t('Digite a pergunta...', 'Question prompt...')}">
                        ${optsHtml}
                        ${quizHtml}
                    </div>`;
            }).join('');
        },

        renderShareBox() {
            const box = document.getElementById('frmShareLinkInput');
            const openBtn = document.getElementById('frmOpenRespondBtn');
            if (!box) return;
            if (!this.form.id) {
                box.value = this.t('Clique em "Publicar / Salvar Link" para gerar a URL pública', 'Click "Publish / Save Link" first');
                if (openBtn) openBtn.classList.add('pointer-events-none', 'opacity-50');
                return;
            }
            const url = new URL('respond.php?id=' + encodeURIComponent(this.form.id), window.location.href).toString();
            box.value = url;
            if (openBtn) {
                openBtn.href = url;
                openBtn.classList.remove('pointer-events-none', 'opacity-50');
            }
        },

        async saveToBackend() {
            this.form.title = document.getElementById('frmTitleInput').value.trim() || 'Formulário sem título';
            this.form.description = document.getElementById('frmDescInput').value.trim();
            this.form.theme_color = document.getElementById('frmThemeColor').value;
            this.form.is_quiz = document.getElementById('frmIsQuiz').checked;
            const pubChk = document.getElementById('frmIsPublished');
            if (pubChk) this.form.is_published = pubChk.checked;
            this.saveLocal();

            const res = await fetch('api/forms.php?action=save', {
                method: 'POST',
                headers: this.getHeaders(),
                body: JSON.stringify({
                    id: this.form.id,
                    title: this.form.title,
                    description: this.form.description,
                    theme_color: this.form.theme_color,
                    is_quiz: this.form.is_quiz ? 1 : 0,
                    is_published: this.form.is_published !== false ? 1 : 0,
                    schema: { questions: this.form.questions }
                })
            });
            const data = await res.json();
            if (!data.ok) throw new Error(data.error || 'Erro ao publicar formulário');
            this.form.id = data.id;
            this.saveLocal();
            this.renderShareBox();
            this.refreshMyFormsList();
            if (global.showFormsToast) {
                global.showFormsToast(this.form.is_published !== false
                    ? ('✅ ' + this.t('Formulário publicado e pronto para respostas!', 'Form published!'))
                    : ('🔒 ' + this.t('Formulário salvo como rascunho (fechado para respostas).', 'Form saved as unpublished draft.')));
            }
            return data;
        },

        async togglePublished(pub) {
            this.form.is_published = !!pub;
            return this.saveToBackend();
        },

        async refreshMyFormsList() {
            const box = document.getElementById('frmMyFormsList');
            if (!box) return;
            try {
                const res = await fetch('api/forms.php?action=list', { headers: this.getHeaders() });
                const data = await res.json();
                const items = (data && data.forms) || [];
                if (!items.length) {
                    box.innerHTML = `<div class="text-[11px] text-slate-400">${this.t('Nenhum formulário publicado ainda.', 'No published forms yet.')}</div>`;
                    return;
                }
                box.innerHTML = items.map(f => `
                    <div class="p-2 border border-slate-200 dark:border-slate-700 rounded-lg text-xs flex items-center justify-between gap-2 ${f.id === this.form.id ? 'bg-purple-50 dark:bg-purple-950/30 border-purple-400' : ''}">
                        <div class="min-w-0 flex-1 cursor-pointer" onclick="FormsApp.loadFormFromServer('${esc(f.id)}')">
                            <div class="font-bold truncate">${esc(f.title)}</div>
                            <div class="text-[10px] text-slate-500">${f.response_count} ${this.t('respostas', 'responses')}</div>
                        </div>
                        <button onclick="FormsApp.deleteForm('${esc(f.id)}')" class="text-red-500 hover:text-red-700 px-1">✕</button>
                    </div>`).join('');
            } catch (_) {}
        },

        async loadFormFromServer(id) {
            const res = await fetch('api/forms.php?action=get&id=' + encodeURIComponent(id), { headers: this.getHeaders() });
            const data = await res.json();
            if (data && data.ok && data.form) {
                const f = data.form;
                this.form = {
                    id: f.id,
                    title: f.title,
                    description: f.description,
                    theme_color: f.theme_color || '#6d28d9',
                    is_quiz: !!Number(f.is_quiz),
                    is_published: !!Number(f.is_published),
                    questions: (f.schema && f.schema.questions) || []
                };
                this.saveLocal();
                this.renderAll();
            }
        },

        async deleteForm(id) {
            if (!confirm(this.t('Excluir este formulário e suas respostas?', 'Delete this form and responses?'))) return;
            await fetch('api/forms.php?action=delete', {
                method: 'POST',
                headers: this.getHeaders(),
                body: JSON.stringify({ id })
            });
            if (this.form.id === id) {
                this.form.id = '';
                this.saveLocal();
                this.renderShareBox();
            }
            this.refreshMyFormsList();
        },

        async loadResponsesAnalytics() {
            const container = document.getElementById('frmAnalyticsContainer');
            if (!container) return;
            if (!this.form.id) {
                container.innerHTML = `<div class="p-8 text-center text-sm text-slate-400">${this.t('Publique o formulário primeiro para coletar e visualizar respostas.', 'Publish the form first to view responses.')}</div>`;
                return;
            }
            const res = await fetch('api/forms.php?action=responses&form_id=' + encodeURIComponent(this.form.id), { headers: this.getHeaders() });
            const data = await res.json();
            if (!data.ok) {
                container.innerHTML = `<div class="p-6 text-red-500">${esc(data.error)}</div>`;
                return;
            }
            this.responsesData = data.responses || [];
            this.statsData = data.stats || {};
            this.charts.forEach(c => { try { c.destroy(); } catch (_) {} });
            this.charts = [];

            const qs = this.form.questions.filter(q => q.type !== 'section');
            const summaryHtml = `
                <div class="flex flex-wrap items-center justify-between gap-3 bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800">
                    <div>
                        <div class="text-2xl font-extrabold text-purple-600">${this.responsesData.length}</div>
                        <div class="text-xs text-slate-500">${this.t('Total de Respostas Coletadas', 'Total Responses Collected')}</div>
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <button onclick="FormsApp.exportResponsesCsv()" class="px-3 py-1.5 bg-slate-200 dark:bg-slate-800 rounded-lg font-bold">CSV</button>
                        <button onclick="FormsApp.exportResponsesJson()" class="px-3 py-1.5 bg-slate-200 dark:bg-slate-800 rounded-lg font-bold">JSON</button>
                        <button onclick="FormsApp.exportResponsesXlsx()" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg font-bold">Excel (.XLSX)</button>
                        <button onclick="FormsApp.openInExcelClone()" class="px-3 py-1.5 bg-green-700 text-white rounded-lg font-bold">📊 ${this.t('Abrir no ExcelClone', 'Open in ExcelClone')}</button>
                    </div>
                </div>`;

            const chartsHtml = qs.map((q, idx) => {
                const st = this.statsData[q.id] || { counts: {}, average: null };
                return `
                    <div class="bg-white dark:bg-slate-900 p-4 rounded-xl border border-slate-200 dark:border-slate-800">
                        <div class="font-bold text-xs mb-2">${esc(q.label)} ${st.average !== null ? `<span class="ml-2 px-2 py-0.5 bg-amber-100 text-amber-800 rounded">Média: ${st.average}</span>` : ''}</div>
                        <div class="h-44"><canvas id="frmChart_${idx}"></canvas></div>
                    </div>`;
            }).join('');

            const tableRows = this.responsesData.slice(0, 50).map(r => `
                <tr class="border-b border-slate-200 dark:border-slate-800">
                    <td class="p-2 text-[11px] whitespace-nowrap">${esc(r.created_at)}</td>
                    <td class="p-2 text-[11px]">${esc(r.respondent_name || '-')}</td>
                    ${this.form.is_quiz ? `<td class="p-2 text-[11px] font-bold text-purple-600">${r.score}/${r.max_score}</td>` : ''}
                    ${qs.map(q => {
                        const v = r.answers[q.id];
                        return `<td class="p-2 text-[11px]">${esc(Array.isArray(v) ? v.join(', ') : (v ?? ''))}</td>`;
                    }).join('')}
                </tr>`).join('');

            container.innerHTML = `
                <div class="space-y-4">
                    ${summaryHtml}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">${chartsHtml}</div>
                    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead><tr class="bg-slate-100 dark:bg-slate-800 text-[11px]">
                                <th class="p-2">Data UTC</th><th class="p-2">Respondente</th>
                                ${this.form.is_quiz ? '<th class="p-2">Nota</th>' : ''}
                                ${qs.map(q => `<th class="p-2">${esc(q.label)}</th>`).join('')}
                            </tr></thead>
                            <tbody>${tableRows || `<tr><td colspan="20" class="p-6 text-center text-xs text-slate-400">${this.t('Aguardando respostas...', 'No responses yet...')}</td></tr>`}</tbody>
                        </table>
                    </div>
                </div>`;

            if (typeof Chart !== 'undefined') {
                qs.forEach((q, idx) => {
                    const canvas = document.getElementById(`frmChart_${idx}`);
                    if (!canvas) return;
                    const st = this.statsData[q.id] || { counts: {} };
                    const labels = Object.keys(st.counts || {});
                    const values = Object.values(st.counts || {});
                    const ch = new Chart(canvas.getContext('2d'), {
                        type: ['multiple_choice', 'dropdown'].includes(q.type) ? 'doughnut' : 'bar',
                        data: {
                            labels: labels.length ? labels : ['-'],
                            datasets: [{
                                label: this.t('Respostas', 'Count'),
                                data: values.length ? values : [0],
                                backgroundColor: ['#6d28d9', '#2563eb', '#059669', '#d97706', '#dc2626', '#0891b2']
                            }]
                        },
                        options: { responsive: true, maintainAspectRatio: false }
                    });
                    this.charts.push(ch);
                });
            }
        },

        _buildExportTable() {
            const qs = this.form.questions.filter(q => q.type !== 'section');
            const headers = ['ID', 'Data', 'Respondente', 'Email', ...(this.form.is_quiz ? ['Nota', 'Máxima'] : []), ...qs.map(q => q.label)];
            const rows = this.responsesData.map(r => [
                r.id, r.created_at, r.respondent_name || '', r.respondent_email || '',
                ...(this.form.is_quiz ? [r.score, r.max_score] : []),
                ...qs.map(q => {
                    const v = r.answers[q.id];
                    return Array.isArray(v) ? v.join('; ') : (v ?? '');
                })
            ]);
            return { headers, rows };
        },

        _sanitizeCsvCell(val) {
            const s = String(val ?? '');
            const safe = /^[=+\-@\t\r]/.test(s) ? ("'" + s) : s;
            return `"${safe.replace(/"/g, '""')}"`;
        },

        exportResponsesCsv() {
            const { headers, rows } = this._buildExportTable();
            const lines = [headers, ...rows].map(r => r.map(c => this._sanitizeCsvCell(c)).join(';'));
            const blob = new Blob(['\uFEFF' + lines.join('\n')], { type: 'text/csv;charset=utf-8' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `${this.form.title || 'respostas'}.csv`;
            a.click();
        },

        exportResponsesJson() {
            const payload = {
                form: { id: this.form.id, title: this.form.title, is_quiz: this.form.is_quiz },
                responses: this.responsesData
            };
            const blob = new Blob([JSON.stringify(payload, null, 2)], { type: 'application/json;charset=utf-8' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `${this.form.title || 'respostas'}.json`;
            a.click();
        },

        exportResponsesXlsx() {
            if (typeof XLSX === 'undefined') return this.exportResponsesCsv();
            const { headers, rows } = this._buildExportTable();
            const ws = XLSX.utils.aoa_to_sheet([headers, ...rows]);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Respostas');
            XLSX.writeFile(wb, `${this.form.title || 'respostas'}.xlsx`);
        },

        async openInExcelClone() {
            if (!global.OfficeCloud) return;
            const { headers, rows } = this._buildExportTable();
            const dataMap = {};
            const colName = (idx) => {
                let s = '', n = idx;
                while (n >= 0) { s = String.fromCharCode((n % 26) + 65) + s; n = Math.floor(n / 26) - 1; }
                return s;
            };
            headers.forEach((h, c) => {
                dataMap[colName(c) + '1'] = { value: String(h), display: String(h), style: { bold: true, bg: '#f1f5f9' } };
            });
            rows.forEach((row, r) => {
                row.forEach((val, c) => {
                    const str = String(val ?? '');
                    dataMap[colName(c) + String(r + 2)] = { value: str, display: str };
                });
            });
            const doc = await global.OfficeCloud.quickSave('excel', `${this.form.title} (Respostas)`, {
                sheets: [{ name: 'Respostas', data: dataMap, colWidths: {}, rowHeights: {}, merges: [], validations: {}, conditionalFormats: [], charts: [] }]
            });
            if (doc && doc.id) {
                window.open('../excel/?doc=' + encodeURIComponent(doc.id), '_blank');
            }
        },

        // ---------- OfficeCloud Backup ----------
        loadCloudPayload(data, id = null) {
            if (!data || !Array.isArray(data.questions)) return;
            if (id) this.cloudDocId = id;
            this.form = data;
            this.saveLocal();
            this.renderAll();
        },

        openCloudManager() {
            if (!global.OfficeCloud) return;
            global.OfficeCloud.openManagerModal({
                appType: 'forms',
                getCurrentTitle: () => this.form.title || 'Formulário',
                getCurrentData: () => this.form,
                onSaveComplete: (doc) => { if (doc && doc.id) this.cloudDocId = doc.id; },
                onOpenDoc: (doc) => this.loadCloudPayload(doc.data, doc.id)
            });
        }
    };

    if (typeof module !== 'undefined' && module.exports) module.exports = FormsApp;
    global.FormsApp = FormsApp;
})(typeof window !== 'undefined' ? window : globalThis);
