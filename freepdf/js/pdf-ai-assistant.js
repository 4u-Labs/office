/**
 * FreePDF — Assistente de Inteligência Artificial do PDF (100% Gratuito via IA Local)
 * - Resumo Executivo grounded e Perguntas sobre o documento (offline / local)
 * - Opcao Neural Local WebGPU no PC (RAG sobre trechos extraidos)
 * - Fallback automatico caso API em nuvem esteja indisponivel
 */

const PdfAiAssistant = {
    modalEl: null,
    isProcessing: false,

    getCore() {
        return window.OfficeLocalAICore;
    },

    getLang() {
        return localStorage.getItem('freepdf_lang') || localStorage.getItem('officeclone_lang') || 'pt';
    },

    init() {
        this.injectModal();
    },

    injectModal() {
        if (document.getElementById('pdfAiModal')) return;

        const modal = document.createElement('div');
        modal.id = 'pdfAiModal';
        modal.className = 'fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm select-none';
        modal.innerHTML = `
            <div class="bg-[#0e1424] border border-gray-800 rounded-3xl p-6 sm:p-7 max-w-2xl w-full shadow-2xl relative flex flex-col max-h-[90vh]">
                <!-- Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-purple-500 flex items-center justify-center text-white text-lg shadow-lg shadow-blue-500/25">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-white flex items-center gap-2">
                                Assistente IA do PDF
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 font-bold uppercase">IA LOCAL GRÁTIS</span>
                            </h3>
                            <p class="text-xs text-gray-400">Resumo executivo, extração e perguntas sobre o documento</p>
                        </div>
                    </div>
                    <button onclick="PdfAiAssistant.closeModal()" class="w-8 h-8 rounded-full bg-gray-900 hover:bg-gray-800 text-gray-400 hover:text-white flex items-center justify-center text-sm font-bold cursor-pointer">✕</button>
                </div>

                <!-- Seletor de Motor (Local Grátis / WebGPU / Nuvem) -->
                <div id="pdfAiEngineHost" class="mt-3"></div>

                <!-- Tabs: Resumo vs Perguntar -->
                <div class="flex items-center gap-2 my-3 p-1 rounded-xl bg-gray-950 border border-gray-800">
                    <button id="aiTabSummarize" onclick="PdfAiAssistant.switchTab('summarize')" class="flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-blue-600 text-white shadow cursor-pointer">
                        <i class="fa-solid fa-file-lines mr-1.5"></i> Resumir PDF
                    </button>
                    <button id="aiTabAsk" onclick="PdfAiAssistant.switchTab('ask')" class="flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all text-gray-400 hover:text-white cursor-pointer">
                        <i class="fa-solid fa-comments mr-1.5"></i> Perguntar ao Documento
                    </button>
                </div>

                <!-- Tab Content Area -->
                <div class="flex-1 overflow-y-auto pr-1 space-y-4">
                    <!-- Summarize View -->
                    <div id="aiViewSummarize" class="space-y-3">
                        <p class="text-xs text-gray-300">
                            A IA analisa o texto extraído das páginas do PDF localmente no seu navegador e destaca pontos-chave, datas, valores e cláusulas.
                        </p>
                        <div class="flex items-center justify-between text-[11px] text-gray-400 bg-gray-900/60 p-2.5 rounded-xl border border-gray-800/80">
                            <span><i class="fa-solid fa-shield-halved text-emerald-400 mr-1"></i> Modo Padrão: <strong>100% Gratuito no navegador</strong></span>
                            <span id="aiCurrentBalanceLabel" class="text-emerald-300 font-bold"></span>
                        </div>
                        <button id="btnRunSummarize" onclick="PdfAiAssistant.runSummarize()" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <span>Gerar Resumo Executivo</span>
                        </button>
                    </div>

                    <!-- Ask View -->
                    <div id="aiViewAsk" class="hidden space-y-3">
                        <p class="text-xs text-gray-300">
                            Tire qualquer dúvida específica sobre cláusulas, valores ou informações presentes neste arquivo.
                        </p>
                        <textarea id="aiQuestionInput" rows="2" placeholder="Ex: Qual o valor total e as condições de rescisão?" class="w-full bg-gray-950 border border-gray-800 rounded-xl p-3 text-xs text-white placeholder-gray-500 focus:border-blue-500 focus:outline-none resize-none"></textarea>
                        <div class="flex items-center justify-between text-[11px] text-gray-400 bg-gray-900/60 p-2.5 rounded-xl border border-gray-800/80">
                            <span><i class="fa-solid fa-shield-halved text-emerald-400 mr-1"></i> Modo Padrão: <strong>100% Gratuito no navegador</strong></span>
                            <span id="aiCurrentBalanceLabelAsk" class="text-emerald-300 font-bold"></span>
                        </div>
                        <button id="btnRunAsk" onclick="PdfAiAssistant.runAsk()" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-xs shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Perguntar à IA</span>
                        </button>
                    </div>

                    <!-- Loading Indicator -->
                    <div id="aiLoadingIndicator" class="hidden py-8 text-center space-y-3">
                        <div class="inline-block w-8 h-8 border-3 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                        <div id="aiLoadingText" class="text-xs text-blue-400 font-bold">Analisando o documento localmente...</div>
                    </div>

                    <!-- Results Container -->
                    <div id="aiResultBox" class="hidden bg-gray-950/80 border border-gray-800 rounded-2xl p-4 text-xs text-gray-200 space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-gray-800/80 text-[11px] text-gray-400">
                            <span class="font-bold text-emerald-400 flex items-center gap-1.5"><i class="fa-solid fa-check"></i> Resposta da IA</span>
                            <button onclick="PdfAiAssistant.copyResult()" class="text-blue-400 hover:text-white font-bold flex items-center gap-1 cursor-pointer">
                                <i class="fa-regular fa-copy"></i> Copiar
                            </button>
                        </div>
                        <div id="aiResultText" class="whitespace-pre-wrap leading-relaxed max-h-64 overflow-y-auto pr-1"></div>
                    </div>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
        this.modalEl = modal;

        const c = this.getCore();
        const host = modal.querySelector('#pdfAiEngineHost');
        if (c && host) {
            c.mountEngineBar(host, this.getLang(), true, 'append');
            host.addEventListener('change', () => this.updateBalanceLabels());
        }
    },

    getAuthToken() {
        if (window.GoogleAuth && window.GoogleAuth.token) {
            return window.GoogleAuth.token;
        }
        if (window.GoogleAuth && window.GoogleAuth.currentUser && window.GoogleAuth.currentUser.token) {
            return window.GoogleAuth.currentUser.token;
        }
        const storedToken = localStorage.getItem('user_token');
        if (storedToken && !storedToken.startsWith('{')) {
            return storedToken;
        }
        try {
            const stored = localStorage.getItem('user_profile');
            if (stored) {
                const u = JSON.parse(stored);
                if (u.token) return u.token;
            }
        } catch (e) {}
        return '';
    },

    async getPdfDoc() {
        if (window.currentPdfDoc && typeof window.currentPdfDoc.getPage === 'function') {
            return window.currentPdfDoc;
        }
        if (window.pdfViewer && typeof window.pdfViewer.getPage === 'function') {
            window.currentPdfDoc = window.pdfViewer;
            return window.currentPdfDoc;
        }
        const bytes = window.currentPdfBytes || (typeof currentPdfBytes !== 'undefined' ? currentPdfBytes : null);
        if (bytes && window.pdfjsLib) {
            try {
                window.currentPdfDoc = await window.pdfjsLib.getDocument({ data: bytes.slice(0) }).promise;
                window.pdfViewer = window.currentPdfDoc;
                return window.currentPdfDoc;
            } catch (e) {
                console.error('Erro ao instanciar PDF via bytes:', e);
            }
        }
        const filesList = window.uploadedFilesList || (typeof uploadedFilesList !== 'undefined' ? uploadedFilesList : []);
        const activeIdx = (typeof activeFileIndex !== 'undefined') ? activeFileIndex : (window.activeFileIndex || 0);
        if (filesList && filesList[activeIdx] && filesList[activeIdx].bytes && window.pdfjsLib) {
            try {
                window.currentPdfDoc = await window.pdfjsLib.getDocument({ data: filesList[activeIdx].bytes.slice(0) }).promise;
                window.pdfViewer = window.currentPdfDoc;
                return window.currentPdfDoc;
            } catch (e) {
                console.error('Erro ao instanciar PDF da lista de arquivos:', e);
            }
        }
        return null;
    },

    async openModal() {
        const doc = await this.getPdfDoc();
        if (!doc) {
            const isEn = (typeof currentLang !== 'undefined' ? currentLang : (localStorage.getItem('office_lang') || 'pt')) === 'en';
            if (confirm(isEn ? 'Please select a PDF document first to analyze with AI. Would you like to select one now?' : 'Abra um documento PDF primeiro para analisar com a IA. Deseja selecionar um arquivo agora?')) {
                const input = document.getElementById('sidebarPdfInput') || document.querySelector('input[type="file"]');
                if (input) input.click();
            }
            return;
        }

        this.injectModal();
        this.modalEl.classList.remove('hidden');
        this.updateBalanceLabels();
    },

    closeModal() {
        if (this.modalEl) this.modalEl.classList.add('hidden');
    },

    updateBalanceLabels() {
        const c = this.getCore();
        const mode = c ? c.getEngineMode() : 'local-fast';
        const text = mode === 'cloud'
            ? (window.GoogleAuth && GoogleAuth.isAdmin && GoogleAuth.isAdmin()
                ? '💎 Saldo: ∞ VIP'
                : `💎 Saldo Nuvem: ${window.GoogleAuth ? GoogleAuth.credits : 0} créditos`)
            : '⚡ 0 créditos gastos (Offline / Local)';
        const l1 = document.getElementById('aiCurrentBalanceLabel');
        const l2 = document.getElementById('aiCurrentBalanceLabelAsk');
        if (l1) l1.textContent = text;
        if (l2) l2.textContent = text;
    },

    switchTab(tab) {
        const tSub = document.getElementById('aiTabSummarize');
        const tAsk = document.getElementById('aiTabAsk');
        const vSub = document.getElementById('aiViewSummarize');
        const vAsk = document.getElementById('aiViewAsk');

        if (tab === 'summarize') {
            tSub.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-blue-600 text-white shadow cursor-pointer";
            tAsk.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all text-gray-400 hover:text-white cursor-pointer";
            vSub.classList.remove('hidden');
            vAsk.classList.add('hidden');
        } else {
            tAsk.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all bg-blue-600 text-white shadow cursor-pointer";
            tSub.className = "flex-1 py-2 px-3 rounded-lg text-xs font-bold transition-all text-gray-400 hover:text-white cursor-pointer";
            vAsk.classList.remove('hidden');
            vSub.classList.add('hidden');
        }
    },

    async extractTextFromPdf(maxPages = 20) {
        const doc = await this.getPdfDoc();
        if (!doc) return '';
        let fullText = '';
        const numPages = Math.min(doc.numPages, maxPages);

        for (let i = 1; i <= numPages; i++) {
            try {
                const page = await doc.getPage(i);
                const textContent = await page.getTextContent();
                const pageStr = textContent.items.map(item => item.str).join(' ');
                fullText += `\n--- Página ${i} ---\n` + pageStr;
            } catch (e) {
                console.warn(`Erro ao extrair texto da página ${i}:`, e);
            }
        }
        return fullText.trim();
    },

    async runSummarize() {
        if (this.isProcessing) return;
        const c = this.getCore();
        const mode = c ? c.getEngineMode() : 'local-fast';
        const lang = this.getLang();
        this.setLoading(true, mode === 'cloud' ? 'Processando com Groq Cloud...' : 'Analisando PDF localmente...');

        try {
            const pdfText = await this.extractTextFromPdf();
            if (!pdfText) {
                throw new Error('Não foi possível extrair texto do PDF. O arquivo pode ser composto apenas por imagens escaneadas.');
            }

            let outputText = '';
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers.Authorization = `Bearer ${token}`;
                    const res = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'summarize', text: pdfText, lang })
                    });
                    const data = await c.parseApiJsonSafe(res);
                    if (!data.success) throw new Error(data.error || 'Erro ao processar resumo.');
                    if (window.GoogleAuth && data.credits_remaining !== undefined) {
                        window.GoogleAuth.credits = data.credits_remaining;
                        localStorage.setItem(window.GoogleAuth.STORAGE_CREDITS, String(data.credits_remaining));
                        window.GoogleAuth.updateCreditsBadge();
                        this.updateBalanceLabels();
                    }
                    outputText = data.result;
                } catch (_) {
                    outputText = window.PdfLocalAI.summarizePdf(pdfText, lang);
                }
            } else {
                outputText = window.PdfLocalAI.summarizePdf(pdfText, lang);
            }

            this.showResult(outputText);
        } catch (e) {
            alert('Falha ao gerar resumo: ' + e.message);
        } finally {
            this.setLoading(false);
        }
    },

    async runAsk() {
        const question = (document.getElementById('aiQuestionInput')?.value || '').trim();
        if (!question) {
            alert('Digite sua pergunta sobre o documento.');
            return;
        }
        if (this.isProcessing) return;

        const c = this.getCore();
        const mode = c ? c.getEngineMode() : 'local-fast';
        const lang = this.getLang();
        this.setLoading(true, 'Consultando conteúdo do documento...');

        try {
            const pdfText = await this.extractTextFromPdf();
            if (!pdfText) {
                throw new Error('Não foi possível extrair texto deste PDF.');
            }

            let outputText = '';
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers.Authorization = `Bearer ${token}`;
                    const res = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'ask', question, text: pdfText, lang })
                    });
                    const data = await c.parseApiJsonSafe(res);
                    if (!data.success) throw new Error(data.error || 'Erro ao consultar IA.');
                    if (window.GoogleAuth && data.credits_remaining !== undefined) {
                        window.GoogleAuth.credits = data.credits_remaining;
                        localStorage.setItem(window.GoogleAuth.STORAGE_CREDITS, String(data.credits_remaining));
                        window.GoogleAuth.updateCreditsBadge();
                        this.updateBalanceLabels();
                    }
                    outputText = data.result;
                } catch (_) {
                    outputText = window.PdfLocalAI.askPdf(pdfText, question, lang);
                }
            } else {
                outputText = window.PdfLocalAI.askPdf(pdfText, question, lang);
            }

            this.showResult(outputText);
        } catch (e) {
            alert('Falha na resposta: ' + e.message);
        } finally {
            this.setLoading(false);
        }
    },

    setLoading(loading, textMsg = 'Analisando o documento localmente...') {
        this.isProcessing = loading;
        const loader = document.getElementById('aiLoadingIndicator');
        const label = document.getElementById('aiLoadingText');
        const resBox = document.getElementById('aiResultBox');
        const btnSub = document.getElementById('btnRunSummarize');
        const btnAsk = document.getElementById('btnRunAsk');

        if (label) label.textContent = textMsg;
        if (loader) loader.classList.toggle('hidden', !loading);
        if (loading && resBox) resBox.classList.add('hidden');
        if (btnSub) btnSub.disabled = loading;
        if (btnAsk) btnAsk.disabled = loading;
    },

    showResult(text) {
        const resBox = document.getElementById('aiResultBox');
        const resText = document.getElementById('aiResultText');
        if (resBox && resText) {
            resText.textContent = text;
            resBox.classList.remove('hidden');
        }
    },

    copyResult() {
        const text = document.getElementById('aiResultText')?.textContent || '';
        if (text) {
            navigator.clipboard.writeText(text);
            if (typeof showToast === 'function') {
                showToast('📋 Resposta copiada para a área de transferência!');
            } else {
                alert('Copiado!');
            }
        }
    }
};

window.PdfAiAssistant = PdfAiAssistant;
