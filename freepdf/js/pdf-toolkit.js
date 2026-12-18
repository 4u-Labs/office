/**
 * FreePDF Toolkit Pro v2.0 — Merge, Split/Extract, Page Organizer, Compress,
 * Watermark & Page Numbers, Interactive AcroForm Fill/Flatten,
 * Conversions (PDF<->Images, PDF->DOCX via docx.umd.js, PDF->CSV/Excel) & OfficeCloud.
 */
(function (global) {
    'use strict';

    function uint8ToBase64(u8) {
        let bin = '';
        const chunk = 0x8000;
        for (let i = 0; i < u8.length; i += chunk) {
            bin += String.fromCharCode.apply(null, u8.subarray(i, i + chunk));
        }
        return btoa(bin);
    }

    function base64ToUint8(b64) {
        const bin = atob(b64);
        const u8 = new Uint8Array(bin.length);
        for (let i = 0; i < bin.length; i++) u8[i] = bin.charCodeAt(i);
        return u8;
    }

    function downloadBytes(bytes, filename, mime = 'application/pdf') {
        const blob = new Blob([bytes], { type: mime });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }

    const PdfToolkit = {
        host: null,
        cloudDocId: null,
        orgPages: [], // [{ origIdx, rot }]

        isEn() {
            return localStorage.getItem('office_lang') === 'en';
        },
        t(pt, en) { return this.isEn() ? en : pt; },

        init(host) {
            this.host = host;
        },

        // Pure helper (testable in Node)
        parsePageRanges(rangeStr, totalPages) {
            const max = Math.max(1, parseInt(totalPages, 10) || 1);
            const result = [];
            const seen = new Set();
            String(rangeStr || '').split(',').forEach(part => {
                const p = part.trim();
                if (!p) return;
                const m = p.match(/^(\d+)\s*-\s*(\d+)$/);
                if (m) {
                    let a = Math.max(1, parseInt(m[1], 10));
                    let b = Math.min(max, parseInt(m[2], 10));
                    if (a > b) { const tmp = a; a = b; b = tmp; }
                    for (let i = a; i <= b; i++) {
                        if (!seen.has(i - 1)) { seen.add(i - 1); result.push(i - 1); }
                    }
                } else {
                    const n = parseInt(p, 10);
                    if (n >= 1 && n <= max && !seen.has(n - 1)) {
                        seen.add(n - 1);
                        result.push(n - 1);
                    }
                }
            });
            return result;
        },

        getActiveBytes() {
            return (this.host && this.host.getBytes && this.host.getBytes()) || global.currentPdfBytes || null;
        },

        async applyRebuiltBytes(bytes, name = 'documento_editado.pdf') {
            if (this.host && this.host.setBytesAndReload) {
                await this.host.setBytesAndReload(bytes, name);
            } else {
                downloadBytes(bytes, name);
            }
        },

        openModal(initialTab = 'merge') {
            let modal = document.getElementById('pdfToolkitModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'pdfToolkitModal';
                modal.className = 'fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4';
                modal.onclick = () => modal.classList.add('hidden');
                modal.innerHTML = `
                    <div class="bg-slate-900 border border-slate-700 text-slate-100 rounded-2xl max-w-4xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
                        <div class="px-5 py-3.5 border-b border-slate-800 flex items-center justify-between bg-slate-950/60">
                            <div class="flex items-center gap-2 font-bold text-sm">
                                <span class="px-2 py-0.5 rounded bg-blue-600 text-white text-xs">PRO</span>
                                <span>🛠️ FreePDF Toolkit</span>
                            </div>
                            <button onclick="document.getElementById('pdfToolkitModal').classList.add('hidden')" class="text-slate-400 hover:text-white text-lg">✕</button>
                        </div>
                        <div class="flex gap-1.5 px-4 py-2 bg-slate-800/60 border-b border-slate-800 overflow-x-auto text-xs font-semibold">
                            <button data-tk-tab="merge" onclick="PdfToolkit.switchTab('merge')" class="tk-tab-btn px-3 py-1.5 rounded-lg bg-blue-600 text-white">📑 ${this.t('Mesclar', 'Merge')}</button>
                            <button data-tk-tab="split" onclick="PdfToolkit.switchTab('split')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">✂️ ${this.t('Dividir / Extrair', 'Split / Extract')}</button>
                            <button data-tk-tab="organize" onclick="PdfToolkit.switchTab('organize')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">🗂️ ${this.t('Organizar Páginas', 'Organize Pages')}</button>
                            <button data-tk-tab="compress" onclick="PdfToolkit.switchTab('compress')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">🗜️ ${this.t('Comprimir', 'Compress')}</button>
                            <button data-tk-tab="watermark" onclick="PdfToolkit.switchTab('watermark')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">💧 ${this.t('Marca d\'Água & Nº', 'Watermark & #')}</button>
                            <button data-tk-tab="forms" onclick="PdfToolkit.switchTab('forms')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">📋 AcroForm</button>
                            <button data-tk-tab="convert" onclick="PdfToolkit.switchTab('convert')" class="tk-tab-btn px-3 py-1.5 rounded-lg hover:bg-slate-700">🔄 ${this.t('Conversões', 'Convert')}</button>
                        </div>
                        <div class="p-5 overflow-y-auto flex-1 text-xs space-y-4">
                            <!-- MERGE -->
                            <div id="tk-panel-merge" class="tk-panel space-y-3">
                                <p class="text-slate-300">${this.t('Selecione 2 ou mais arquivos PDF para mesclar em um único arquivo:', 'Select 2+ PDF files to merge into a single PDF:')}</p>
                                <label class="flex items-center gap-2 text-slate-300"><input type="checkbox" id="tkMergeIncludeActive" checked> ${this.t('Incluir PDF aberto atualmente como primeiro documento', 'Include currently open PDF first')}</label>
                                <input type="file" id="tkMergeFiles" accept=".pdf" multiple class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-600 file:text-white file:font-bold">
                                <div class="flex gap-2">
                                    <button onclick="PdfToolkit.runMerge(true)" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg font-bold">${this.t('Mesclar e Abrir no Editor', 'Merge & Open')}</button>
                                    <button onclick="PdfToolkit.runMerge(false)" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-bold">${this.t('Mesclar e Baixar', 'Merge & Download')}</button>
                                </div>
                            </div>
                            <!-- SPLIT -->
                            <div id="tk-panel-split" class="tk-panel hidden space-y-3">
                                <p class="text-slate-300">${this.t('Extrair intervalo de páginas do PDF ativo (ex: 1-3, 5, 7-9):', 'Extract page range from active PDF (e.g. 1-3, 5):')}</p>
                                <input id="tkSplitRange" value="1-2" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white">
                                <div class="flex gap-2">
                                    <button onclick="PdfToolkit.runSplit(false)" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-bold">${this.t('Extrair Seleção (.PDF)', 'Extract Selection (.PDF)')}</button>
                                    <button onclick="PdfToolkit.runSplit(true)" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg font-bold">${this.t('Extrair e Substituir no Editor', 'Extract & Open')}</button>
                                </div>
                            </div>
                            <!-- ORGANIZE -->
                            <div id="tk-panel-organize" class="tk-panel hidden space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-300">${this.t('Reordene, rotacione (90°) ou remova páginas do PDF aberto:', 'Reorder, rotate 90°, or delete pages:')}</span>
                                    <button onclick="PdfToolkit.applyOrganize()" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg font-bold">✓ ${this.t('Aplicar Ordem ao PDF', 'Apply Order')}</button>
                                </div>
                                <div id="tkOrgGrid" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
                            </div>
                            <!-- COMPRESS -->
                            <div id="tk-panel-compress" class="tk-panel hidden space-y-3">
                                <p class="text-slate-300">${this.t('Recompressão inteligente das páginas para reduzir tamanho em MB:', 'Smart JPEG raster compression to reduce PDF file size:')}</p>
                                <select id="tkCompressQuality" class="bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white">
                                    <option value="0.75|1.3">${this.t('Balanceada (Boa qualidade / -40%)', 'Balanced (Good / -40%)')}</option>
                                    <option value="0.50|1.0" selected>${this.t('Forte (Compacto / -65%)', 'Strong (Compact / -65%)')}</option>
                                    <option value="0.32|0.85">${this.t('Máxima Compressão (Leve / -80%)', 'Maximum (-80%)')}</option>
                                </select>
                                <div id="tkCompressStats" class="text-emerald-400 font-semibold"></div>
                                <button onclick="PdfToolkit.runCompress()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-bold">${this.t('Comprimir e Baixar PDF', 'Compress & Download')}</button>
                            </div>
                            <!-- WATERMARK & PAGE NUMBERS -->
                            <div id="tk-panel-watermark" class="tk-panel hidden space-y-3">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block mb-1 text-slate-300">${this.t('Texto da Marca d\'Água (opcional)', 'Watermark text (optional)')}</label>
                                        <input id="tkWmText" value="CONFIDENCIAL" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-2 text-white">
                                    </div>
                                    <div>
                                        <label class="block mb-1 text-slate-300">${this.t('Numeração de Páginas', 'Page Numbers')}</label>
                                        <label class="flex items-center gap-2 mt-2"><input type="checkbox" id="tkAddPageNums" checked> ${this.t('Carimbar "Página X / Y" no rodapé', 'Stamp "Page X / Y" in footer')}</label>
                                    </div>
                                </div>
                                <button onclick="PdfToolkit.runWatermarkAndNumbers()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg font-bold">${this.t('Aplicar e Atualizar PDF', 'Apply & Reload PDF')}</button>
                            </div>
                            <!-- ACROFORM -->
                            <div id="tk-panel-forms" class="tk-panel hidden space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-300">${this.t('Campos preenchíveis (AcroForm) detectados:', 'Detected AcroForm fields:')}</span>
                                    <div class="flex items-center gap-2">
                                        <label class="flex items-center gap-1"><input type="checkbox" id="tkFlattenForm"> Flatten</label>
                                        <button onclick="PdfToolkit.applyAcroForm()" class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg font-bold">${this.t('Salvar Valores no PDF', 'Save Values into PDF')}</button>
                                    </div>
                                </div>
                                <div id="tkAcroFormFields" class="space-y-2"></div>
                            </div>
                            <!-- CONVERT -->
                            <div id="tk-panel-convert" class="tk-panel hidden space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <button onclick="PdfToolkit.exportImages('png')" class="p-3 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl text-left">
                                        <div class="font-bold text-sm text-sky-400">🖼️ PDF → Imagens (PNG)</div>
                                        <div class="text-slate-400 text-[11px]">${this.t('Exporta cada página como imagem PNG.', 'Export every page as PNG.')}</div>
                                    </button>
                                    <button onclick="PdfToolkit.exportDocx()" class="p-3 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl text-left">
                                        <div class="font-bold text-sm text-blue-400">📝 PDF → Word (.DOCX)</div>
                                        <div class="text-slate-400 text-[11px]">${this.t('Extrai texto estruturado para Word legítimo.', 'Extract structured text to .DOCX.')}</div>
                                    </button>
                                    <button onclick="PdfToolkit.exportCsv()" class="p-3 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl text-left">
                                        <div class="font-bold text-sm text-emerald-400">📊 PDF → Excel (.CSV)</div>
                                        <div class="text-slate-400 text-[11px]">${this.t('Extrai linhas/colunas tabulares para planilha.', 'Extract rows/columns to CSV/Excel.')}</div>
                                    </button>
                                    <label class="p-3 bg-slate-800 hover:bg-slate-700 border border-slate-700 rounded-xl text-left cursor-pointer">
                                        <div class="font-bold text-sm text-amber-400">📥 Imagens (JPG/PNG) → PDF</div>
                                        <div class="text-slate-400 text-[11px]">${this.t('Selecione imagens para gerar um PDF único.', 'Pick images to combine into a PDF.')}</div>
                                        <input type="file" accept="image/png,image/jpeg" multiple class="hidden" onchange="PdfToolkit.imagesToPdf(event)">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>`;
                document.body.appendChild(modal);
            }
            modal.classList.remove('hidden');
            this.switchTab(initialTab);
        },

        switchTab(tabId) {
            document.querySelectorAll('.tk-tab-btn').forEach(b => {
                const active = b.dataset.tkTab === tabId;
                b.className = 'tk-tab-btn px-3 py-1.5 rounded-lg ' + (active ? 'bg-blue-600 text-white' : 'hover:bg-slate-700 text-slate-300');
            });
            document.querySelectorAll('.tk-panel').forEach(p => p.classList.add('hidden'));
            const target = document.getElementById('tk-panel-' + tabId);
            if (target) target.classList.remove('hidden');
            if (tabId === 'organize') this.loadOrganizeGrid();
            if (tabId === 'forms') this.loadAcroFormFields();
        },

        async runMerge(openInEditor) {
            if (typeof PDFLib === 'undefined') return alert('PDFLib not loaded');
            const input = document.getElementById('tkMergeFiles');
            const files = Array.from((input && input.files) || []);
            const includeActive = document.getElementById('tkMergeIncludeActive').checked;
            const outDoc = await PDFLib.PDFDocument.create();
            let count = 0;

            if (includeActive && this.getActiveBytes()) {
                const src = await PDFLib.PDFDocument.load(this.getActiveBytes().slice(0));
                const copied = await outDoc.copyPages(src, src.getPageIndices());
                copied.forEach(p => outDoc.addPage(p));
                count++;
            }
            for (const f of files) {
                const buf = await f.arrayBuffer();
                const src = await PDFLib.PDFDocument.load(buf);
                const copied = await outDoc.copyPages(src, src.getPageIndices());
                copied.forEach(p => outDoc.addPage(p));
                count++;
            }
            if (count < 1 || outDoc.getPageCount() === 0) {
                return alert(this.t('Selecione ao menos 1 PDF.', 'Select at least 1 PDF.'));
            }
            const bytes = await outDoc.save();
            if (openInEditor) await this.applyRebuiltBytes(bytes, 'mesclado.pdf');
            else downloadBytes(bytes, 'mesclado.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async runSplit(openInEditor) {
            const bytes = this.getActiveBytes();
            if (!bytes) return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            const src = await PDFLib.PDFDocument.load(bytes.slice(0));
            const indices = this.parsePageRanges(document.getElementById('tkSplitRange').value, src.getPageCount());
            if (!indices.length) return alert(this.t('Intervalo inválido.', 'Invalid range.'));
            const outDoc = await PDFLib.PDFDocument.create();
            const copied = await outDoc.copyPages(src, indices);
            copied.forEach(p => outDoc.addPage(p));
            const outBytes = await outDoc.save();
            if (openInEditor) await this.applyRebuiltBytes(outBytes, 'extraido.pdf');
            else downloadBytes(outBytes, 'extraido.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async loadOrganizeGrid() {
            const grid = document.getElementById('tkOrgGrid');
            const bytes = this.getActiveBytes();
            if (!bytes || typeof pdfjsLib === 'undefined') {
                grid.innerHTML = `<div class="col-span-4 text-slate-400">${this.t('Abra um PDF para organizar suas páginas.', 'Open a PDF first.')}</div>`;
                return;
            }
            const viewer = await pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
            this.orgPages = [];
            grid.innerHTML = '';
            for (let i = 1; i <= viewer.numPages; i++) {
                this.orgPages.push({ origIdx: i - 1, rot: 0 });
                const page = await viewer.getPage(i);
                const vp = page.getViewport({ scale: 0.3 });
                const c = document.createElement('canvas');
                c.width = vp.width; c.height = vp.height;
                await page.render({ canvasContext: c.getContext('2d'), viewport: vp }).promise;
                const thumbUrl = c.toDataURL('image/png');
                this.orgPages[i - 1].thumb = thumbUrl;
            }
            this._renderOrganizeCards();
        },

        _renderOrganizeCards() {
            const grid = document.getElementById('tkOrgGrid');
            grid.innerHTML = this.orgPages.map((p, idx) => `
                <div class="bg-slate-800 border border-slate-700 rounded-xl p-2 flex flex-col items-center gap-2">
                    <img src="${p.thumb}" class="h-28 object-contain rounded transition-transform" style="transform:rotate(${p.rot}deg)">
                    <div class="text-[11px] font-bold">Pág. ${p.origIdx + 1}</div>
                    <div class="flex gap-1 text-[11px]">
                        <button onclick="PdfToolkit._moveOrg(${idx},-1)" class="px-1.5 py-0.5 bg-slate-700 rounded" title="Mover Esquerda">◀</button>
                        <button onclick="PdfToolkit._rotOrg(${idx})" class="px-1.5 py-0.5 bg-blue-600 rounded" title="Girar 90°">↻</button>
                        <button onclick="PdfToolkit._delOrg(${idx})" class="px-1.5 py-0.5 bg-red-600 rounded" title="Excluir">🗑️</button>
                        <button onclick="PdfToolkit._moveOrg(${idx},1)" class="px-1.5 py-0.5 bg-slate-700 rounded" title="Mover Direita">▶</button>
                    </div>
                </div>`).join('');
        },

        _moveOrg(idx, dir) {
            const tgt = idx + dir;
            if (tgt < 0 || tgt >= this.orgPages.length) return;
            const tmp = this.orgPages[idx];
            this.orgPages[idx] = this.orgPages[tgt];
            this.orgPages[tgt] = tmp;
            this._renderOrganizeCards();
        },
        _rotOrg(idx) {
            this.orgPages[idx].rot = (this.orgPages[idx].rot + 90) % 360;
            this._renderOrganizeCards();
        },
        _delOrg(idx) {
            if (this.orgPages.length <= 1) return alert(this.t('Mantenha pelo menos 1 página.', 'Keep at least 1 page.'));
            this.orgPages.splice(idx, 1);
            this._renderOrganizeCards();
        },

        async applyOrganize() {
            const bytes = this.getActiveBytes();
            if (!bytes || !this.orgPages.length) return;
            const src = await PDFLib.PDFDocument.load(bytes.slice(0));
            const outDoc = await PDFLib.PDFDocument.create();
            for (const item of this.orgPages) {
                const [copied] = await outDoc.copyPages(src, [item.origIdx]);
                if (item.rot) {
                    const prev = copied.getRotation().angle || 0;
                    copied.setRotation(PDFLib.degrees((prev + item.rot) % 360));
                }
                outDoc.addPage(copied);
            }
            const outBytes = await outDoc.save();
            await this.applyRebuiltBytes(outBytes, 'organizado.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async runCompress() {
            const bytes = this.getActiveBytes();
            if (!bytes || typeof pdfjsLib === 'undefined') return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            const [qStr, sStr] = (document.getElementById('tkCompressQuality').value || '0.5|1.0').split('|');
            const quality = parseFloat(qStr) || 0.5;
            const scale = parseFloat(sStr) || 1.0;

            const viewer = await pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
            const outDoc = await PDFLib.PDFDocument.create();
            for (let i = 1; i <= viewer.numPages; i++) {
                const page = await viewer.getPage(i);
                const vp = page.getViewport({ scale });
                const c = document.createElement('canvas');
                c.width = vp.width; c.height = vp.height;
                const ctx = c.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, c.width, c.height);
                await page.render({ canvasContext: ctx, viewport: vp }).promise;
                const jpgBytes = base64ToUint8(c.toDataURL('image/jpeg', quality).split(',')[1]);
                const img = await outDoc.embedJpg(jpgBytes);
                const p = outDoc.addPage([vp.width, vp.height]);
                p.drawImage(img, { x: 0, y: 0, width: vp.width, height: vp.height });
            }
            const outBytes = await outDoc.save();
            const origKb = (bytes.byteLength / 1024).toFixed(1);
            const newKb = (outBytes.byteLength / 1024).toFixed(1);
            document.getElementById('tkCompressStats').textContent = `✓ ${origKb} KB → ${newKb} KB`;
            downloadBytes(outBytes, 'comprimido.pdf');
        },

        async runWatermarkAndNumbers() {
            const bytes = this.getActiveBytes();
            if (!bytes) return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            const wmText = (document.getElementById('tkWmText').value || '').trim();
            const addNums = document.getElementById('tkAddPageNums').checked;

            const doc = await PDFLib.PDFDocument.load(bytes.slice(0));
            const font = await doc.embedFont(PDFLib.StandardFonts.HelveticaBold);
            const pages = doc.getPages();
            pages.forEach((p, idx) => {
                const { width, height } = p.getSize();
                if (wmText) {
                    p.drawText(wmText, {
                        x: width * 0.2,
                        y: height * 0.45,
                        size: 46,
                        font,
                        color: PDFLib.rgb(0.65, 0.15, 0.15),
                        opacity: 0.22,
                        rotate: PDFLib.degrees(35)
                    });
                }
                if (addNums) {
                    const lbl = `${idx + 1} / ${pages.length}`;
                    p.drawText(lbl, {
                        x: width - 70,
                        y: 18,
                        size: 10,
                        font,
                        color: PDFLib.rgb(0.25, 0.3, 0.4)
                    });
                }
            });
            const outBytes = await doc.save();
            await this.applyRebuiltBytes(outBytes, 'marcado.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async loadAcroFormFields() {
            const box = document.getElementById('tkAcroFormFields');
            const bytes = this.getActiveBytes();
            if (!bytes) {
                box.innerHTML = `<div class="text-slate-400">${this.t('Abra um PDF primeiro.', 'Open a PDF first.')}</div>`;
                return;
            }
            const doc = await PDFLib.PDFDocument.load(bytes.slice(0));
            let fields = [];
            try { fields = doc.getForm().getFields(); } catch (_) {}
            if (!fields.length) {
                box.innerHTML = `<div class="text-slate-400 italic">${this.t('Este PDF não possui campos AcroForm interativos.', 'No AcroForm fields found in this PDF.')}</div>`;
                return;
            }
            const escAttr = (s) => String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            box.innerHTML = fields.map((f) => {
                const name = f.getName();
                const safeName = escAttr(name);
                const typeName = f.constructor.name || '';
                if (typeName.includes('CheckBox')) {
                    const chk = f.isChecked ? f.isChecked() : false;
                    return `<label class="flex items-center gap-2 p-2 bg-slate-800 rounded"><input type="checkbox" data-acro-name="${safeName}" data-acro-type="check" ${chk ? 'checked' : ''}> <span>${safeName}</span></label>`;
                }
                if (typeName.includes('Dropdown') || typeName.includes('OptionList')) {
                    const opts = f.getOptions ? f.getOptions() : [];
                    const sel = f.getSelected ? f.getSelected() : [];
                    const curVal = Array.isArray(sel) ? (sel[0] || '') : (sel || '');
                    return `<div class="p-2 bg-slate-800 rounded"><label class="block text-[11px] text-slate-400 mb-1">${safeName}</label><select data-acro-name="${safeName}" data-acro-type="select" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white">${opts.map(o => `<option value="${escAttr(o)}" ${o === curVal ? 'selected' : ''}>${escAttr(o)}</option>`).join('')}</select></div>`;
                }
                if (typeName.includes('RadioGroup')) {
                    const opts = f.getOptions ? f.getOptions() : [];
                    const curVal = f.getSelected ? f.getSelected() : '';
                    return `<div class="p-2 bg-slate-800 rounded"><label class="block text-[11px] text-slate-400 mb-1">${safeName}</label><select data-acro-name="${safeName}" data-acro-type="radio" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white">${opts.map(o => `<option value="${escAttr(o)}" ${o === curVal ? 'selected' : ''}>${escAttr(o)}</option>`).join('')}</select></div>`;
                }
                const val = (f.getText ? f.getText() : '') || '';
                return `<div class="p-2 bg-slate-800 rounded"><label class="block text-[11px] text-slate-400 mb-1">${safeName}</label><input data-acro-name="${safeName}" data-acro-type="text" value="${escAttr(val)}" class="w-full bg-slate-900 border border-slate-700 rounded px-2 py-1 text-white"></div>`;
            }).join('');
        },

        async applyAcroForm() {
            const bytes = this.getActiveBytes();
            if (!bytes) return;
            const doc = await PDFLib.PDFDocument.load(bytes.slice(0));
            const form = doc.getForm();
            document.querySelectorAll('#tkAcroFormFields [data-acro-name]').forEach(el => {
                const name = el.dataset.acroName;
                const t = el.dataset.acroType;
                try {
                    if (t === 'check') {
                        const f = form.getCheckBox(name);
                        if (el.checked) f.check(); else f.uncheck();
                    } else if (t === 'select') {
                        try { form.getDropdown(name).select(el.value); }
                        catch (_) { form.getOptionList(name).select(el.value); }
                    } else if (t === 'radio') {
                        form.getRadioGroup(name).select(el.value);
                    } else {
                        form.getTextField(name).setText(el.value || '');
                    }
                } catch (_) {}
            });
            if (document.getElementById('tkFlattenForm').checked) {
                try { form.flatten(); } catch (_) {}
            }
            const outBytes = await doc.save();
            await this.applyRebuiltBytes(outBytes, 'formulario_preenchido.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async exportImages(fmt = 'png') {
            const bytes = this.getActiveBytes();
            if (!bytes || typeof pdfjsLib === 'undefined') return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            const viewer = await pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
            for (let i = 1; i <= viewer.numPages; i++) {
                const page = await viewer.getPage(i);
                const vp = page.getViewport({ scale: 1.5 });
                const c = document.createElement('canvas');
                c.width = vp.width; c.height = vp.height;
                await page.render({ canvasContext: c.getContext('2d'), viewport: vp }).promise;
                const b64 = c.toDataURL('image/' + fmt).split(',')[1];
                downloadBytes(base64ToUint8(b64), `pagina_${i}.${fmt}`, 'image/' + fmt);
            }
        },

        async imagesToPdf(ev) {
            const files = Array.from((ev.target && ev.target.files) || []);
            if (!files.length) return;
            const outDoc = await PDFLib.PDFDocument.create();
            for (const f of files) {
                const buf = await f.arrayBuffer();
                const isPng = f.type.includes('png') || f.name.toLowerCase().endsWith('.png');
                const img = isPng ? await outDoc.embedPng(buf) : await outDoc.embedJpg(buf);
                const page = outDoc.addPage([img.width, img.height]);
                page.drawImage(img, { x: 0, y: 0, width: img.width, height: img.height });
            }
            const bytes = await outDoc.save();
            await this.applyRebuiltBytes(bytes, 'imagens_combinadas.pdf');
            document.getElementById('pdfToolkitModal').classList.add('hidden');
        },

        async exportDocx() {
            const bytes = this.getActiveBytes();
            if (!bytes || typeof pdfjsLib === 'undefined') return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            if (!global.docx) return alert('docx.js library not loaded');
            const viewer = await pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
            const { Document, Packer, Paragraph, TextRun } = global.docx;
            const children = [];
            for (let i = 1; i <= viewer.numPages; i++) {
                const page = await viewer.getPage(i);
                const content = await page.getTextContent();
                const lines = [];
                let curLine = '';
                let lastY = null;
                content.items.forEach(it => {
                    const y = it.transform ? Math.round(it.transform[5]) : 0;
                    if (lastY !== null && Math.abs(y - lastY) > 6) {
                        if (curLine.trim()) lines.push(curLine.trim());
                        curLine = it.str;
                    } else {
                        curLine += (curLine && !curLine.endsWith(' ') ? ' ' : '') + it.str;
                    }
                    lastY = y;
                });
                if (curLine.trim()) lines.push(curLine.trim());
                lines.forEach(txt => children.push(new Paragraph({ children: [new TextRun(txt)] })));
            }
            if (!children.length) children.push(new Paragraph({ children: [new TextRun('')] }));
            const doc = new Document({ sections: [{ children }] });
            const blob = await Packer.toBlob(doc);
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'convertido_freepdf.docx';
            a.click();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        },

        async exportCsv() {
            const bytes = this.getActiveBytes();
            if (!bytes || typeof pdfjsLib === 'undefined') return alert(this.t('Abra um PDF primeiro.', 'Open a PDF first.'));
            const viewer = await pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
            const csvRows = [];
            for (let i = 1; i <= viewer.numPages; i++) {
                const page = await viewer.getPage(i);
                const content = await page.getTextContent();
                const byY = [];
                content.items.forEach(it => {
                    const x = it.transform ? it.transform[4] : 0;
                    const y = it.transform ? Math.round(it.transform[5] / 5) * 5 : 0;
                    let row = byY.find(r => Math.abs(r.y - y) <= 5);
                    if (!row) { row = { y, cells: [] }; byY.push(row); }
                    if (it.str.trim()) row.cells.push({ x, str: it.str.trim() });
                });
                byY.sort((a, b) => b.y - a.y);
                byY.forEach(r => {
                    r.cells.sort((a, b) => a.x - b.x);
                    csvRows.push(r.cells.map(c => `"${c.str.replace(/"/g, '""')}"`).join(';'));
                });
            }
            const bom = '\uFEFF' + csvRows.join('\n');
            downloadBytes(new TextEncoder().encode(bom), 'tabela_pdf.csv', 'text/csv;charset=utf-8');
        },

        openCloudManager() {
            if (!global.OfficeCloud) return;
            global.OfficeCloud.openManagerModal({
                appType: 'freepdf',
                getCurrentTitle: () => (this.host && this.host.getFileName && this.host.getFileName()) || 'documento.pdf',
                getCurrentData: () => {
                    const bytes = this.getActiveBytes();
                    if (!bytes) throw new Error(this.t('Abra um PDF antes de salvar na nuvem.', 'Open a PDF before saving to cloud.'));
                    if (bytes.byteLength > 5 * 1024 * 1024) throw new Error(this.t('PDF acima de 5MB; comprima antes no Toolkit.', 'PDF exceeds 5MB cloud limit; compress first.'));
                    return {
                        name: (this.host && this.host.getFileName && this.host.getFileName()) || 'documento.pdf',
                        pdfBase64: uint8ToBase64(new Uint8Array(bytes))
                    };
                },
                onSaveComplete: (doc) => { if (doc && doc.id) this.cloudDocId = doc.id; },
                onOpenDoc: async (doc) => {
                    if (doc && doc.data && doc.data.pdfBase64) {
                        this.cloudDocId = doc.id;
                        const u8 = base64ToUint8(doc.data.pdfBase64);
                        await this.applyRebuiltBytes(u8, doc.data.name || doc.title || 'nuvem.pdf');
                    }
                }
            });
        }
    };

    if (typeof module !== 'undefined' && module.exports) module.exports = PdfToolkit;
    global.PdfToolkit = PdfToolkit;
})(typeof window !== 'undefined' ? window : globalThis);
