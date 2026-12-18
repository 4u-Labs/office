/**
 * PointClone — Módulo Frontend de Inteligência Artificial (100% Gratuito via IA Local)
 * 1. Prompt-to-Deck: Gerador Completo de Apresentações Executivas
 * 2. Doc-to-Slides: Transformador de Textos e Documentos em Slides
 * 3. Enhance Slide: Aprimorador de Conteúdo e Design do Slide Atual
 * 4. Speaker Notes: Geração de Roteiro de Fala para o Apresentador
 */

const PointAi = {
    isProcessing: false,
    _lastEnhancedData: null,

    getCore() {
        return window.OfficeLocalAICore;
    },

    getMode() {
        return this.getCore()?.getEngineMode() || 'local-fast';
    },

    getLangSafe() {
        return typeof currentLang !== 'undefined' ? currentLang : 'pt';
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

    mountModalBar(modalId) {
        const c = this.getCore();
        if (!c) return;
        const modal = document.getElementById(modalId);
        const body = modal ? modal.querySelector('.p-6') : null;
        if (body) c.mountEngineBar(body, this.getLangSafe(), true, 'prepend');
    },

    setLoader(loaderId, isVisible, statusText = '') {
        const loader = document.getElementById(loaderId);
        if (!loader) return;
        if (isVisible) {
            loader.classList.remove('hidden');
            loader.classList.add('flex');
            if (statusText) {
                const textEl = loader.querySelector('.ai-loader-text');
                if (textEl) textEl.textContent = statusText;
            }
        } else {
            loader.classList.add('hidden');
            loader.classList.remove('flex');
        }
    },

    notify(message, type = 'success') {
        const existing = document.getElementById('pointAiToast');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.id = 'pointAiToast';
        toast.className = `fixed top-14 right-6 z-50 px-4 py-2.5 rounded-lg shadow-xl text-xs font-semibold flex items-center gap-2 border transition-all animate-bounce ${
            type === 'success'
                ? 'bg-emerald-600 text-white border-emerald-500'
                : 'bg-red-600 text-white border-red-500'
        }`;
        const icon = document.createElement('i');
        icon.className = `fa-solid ${type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation'}`;
        const span = document.createElement('span');
        span.textContent = message;
        toast.appendChild(icon);
        toast.appendChild(span);
        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 400);
            }
        }, 3500);
    },

    // ──────────────────────────────────────────────────────────────────────────
    // 1. PROMPT-TO-DECK
    // ──────────────────────────────────────────────────────────────────────────
    openDeckModal() {
        const modal = document.getElementById('aiDeckModal');
        if (!modal) return;
        this.mountModalBar('aiDeckModal');

        const input = document.getElementById('aiDeckPromptInput');
        if (input) {
            input.value = '';
            setTimeout(() => input.focus(), 150);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    },

    closeDeckModal() {
        const modal = document.getElementById('aiDeckModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    },

    setDeckChip(text) {
        const input = document.getElementById('aiDeckPromptInput');
        if (input) {
            input.value = text;
            input.focus();
        }
    },

    async runGenerateDeck() {
        const lang = this.getLangSafe();
        const promptInput = document.getElementById('aiDeckPromptInput');
        const promptText = promptInput ? promptInput.value.trim() : '';
        if (!promptText) {
            alert(lang === 'en' ? 'Please describe the presentation theme.' : 'Descreva o tema ou objetivo da apresentação.');
            return;
        }

        const numSlides = parseInt(document.getElementById('aiDeckSlidesSelect')?.value || '5', 10);
        const theme = document.getElementById('aiDeckThemeSelect')?.value || 'orange';
        const insertMode = document.getElementById('aiDeckModeSelect')?.value || 'replace';
        const mode = this.getMode();
        const c = this.getCore();

        this.setLoader(
            'aiDeckLoader',
            true,
            lang === 'en' ? 'Generating slides locally (100% free)...' : 'Criando slides localmente (100% grátis)...'
        );

        try {
            let res = null;
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers['Authorization'] = 'Bearer ' + token;
                    const resp = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'generate_deck', prompt: promptText, numSlides, theme, lang })
                    });
                    const apiRes = await c.parseApiJsonSafe(resp);
                    if (!apiRes.success || !Array.isArray(apiRes.slides) || apiRes.slides.length === 0) {
                        throw new Error(apiRes.error || 'Falha na nuvem');
                    }
                    res = apiRes;
                } catch (_) {
                    res = window.PointLocalAI.generateDeck(promptText, numSlides, theme, lang);
                }
            } else {
                res = window.PointLocalAI.generateDeck(promptText, numSlides, theme, lang);
            }

            const sanitize = c ? c.sanitizeHtml : (h => h);
            const generatedSlides = res.slides.map((s, idx) => ({
                id: Date.now() + idx,
                theme: s.theme || theme,
                html: sanitize(s.html),
                speakerNotes: s.speakerNotes || ''
            }));

            if (insertMode === 'replace') {
                slides = generatedSlides;
                if (res.presentationTitle) {
                    const titleEl = document.getElementById('pptTitleInput');
                    if (titleEl) {
                        titleEl.value = res.presentationTitle;
                        handleTitleChange(res.presentationTitle);
                    }
                }
                selectSlide(0);
            } else {
                const startIndex = slides.length;
                generatedSlides.forEach(s => slides.push(s));
                selectSlide(startIndex);
            }

            savePresentation();
            this.closeDeckModal();
            this.notify(lang === 'en'
                ? `✓ Presentation created free with ${generatedSlides.length} slides!`
                : `✓ Apresentação criada grátis com ${generatedSlides.length} slides!`
            );
        } catch (err) {
            alert('Erro: ' + err.message);
        } finally {
            this.setLoader('aiDeckLoader', false);
        }
    },

    // ──────────────────────────────────────────────────────────────────────────
    // 2. DOC-TO-SLIDES
    // ──────────────────────────────────────────────────────────────────────────
    openDocModal() {
        const modal = document.getElementById('aiDocModal');
        if (!modal) return;
        this.mountModalBar('aiDocModal');

        const input = document.getElementById('aiDocTextInput');
        if (input) {
            input.value = '';
            setTimeout(() => input.focus(), 150);
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    },

    closeDocModal() {
        const modal = document.getElementById('aiDocModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    },

    async runTextToSlides() {
        const lang = this.getLangSafe();
        const textInput = document.getElementById('aiDocTextInput');
        const text = textInput ? textInput.value.trim() : '';
        if (!text) {
            alert(lang === 'en' ? 'Please paste the text to convert.' : 'Cole o texto ou documento a ser convertido.');
            return;
        }

        const theme = document.getElementById('aiDocThemeSelect')?.value || 'blue';
        const insertMode = document.getElementById('aiDocModeSelect')?.value || 'append';
        const mode = this.getMode();
        const c = this.getCore();

        this.setLoader(
            'aiDocLoader',
            true,
            lang === 'en' ? 'Converting text into slides locally...' : 'Convertendo documento em slides localmente...'
        );

        try {
            let res = null;
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers['Authorization'] = 'Bearer ' + token;
                    const resp = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'text_to_slides', text, theme, lang })
                    });
                    const apiRes = await c.parseApiJsonSafe(resp);
                    if (!apiRes.success || !Array.isArray(apiRes.slides) || apiRes.slides.length === 0) {
                        throw new Error(apiRes.error || 'Falha na nuvem');
                    }
                    res = apiRes;
                } catch (_) {
                    res = window.PointLocalAI.textToSlides(text, theme, lang);
                }
            } else {
                res = window.PointLocalAI.textToSlides(text, theme, lang);
            }

            const sanitize = c ? c.sanitizeHtml : (h => h);
            const generatedSlides = res.slides.map((s, idx) => ({
                id: Date.now() + idx,
                theme: s.theme || theme,
                html: sanitize(s.html),
                speakerNotes: s.speakerNotes || ''
            }));

            if (insertMode === 'replace') {
                slides = generatedSlides;
                if (res.presentationTitle) {
                    const titleEl = document.getElementById('pptTitleInput');
                    if (titleEl) {
                        titleEl.value = res.presentationTitle;
                        handleTitleChange(res.presentationTitle);
                    }
                }
                selectSlide(0);
            } else {
                const startIndex = slides.length;
                generatedSlides.forEach(s => slides.push(s));
                selectSlide(startIndex);
            }

            savePresentation();
            this.closeDocModal();
            this.notify(lang === 'en'
                ? `✓ Converted into ${generatedSlides.length} slides!`
                : `✓ Documento convertido em ${generatedSlides.length} slides!`
            );
        } catch (err) {
            alert('Erro: ' + err.message);
        } finally {
            this.setLoader('aiDocLoader', false);
        }
    },

    // ──────────────────────────────────────────────────────────────────────────
    // 3. ENHANCE SLIDE & SPEAKER NOTES
    // ──────────────────────────────────────────────────────────────────────────
    openEnhanceModal() {
        const modal = document.getElementById('aiEnhanceModal');
        if (!modal) return;
        this.mountModalBar('aiEnhanceModal');

        const currentSlide = slides[currentSlideIndex];
        const canvas = document.getElementById('activeSlideCanvas');
        const slideHtml = canvas ? canvas.innerHTML : (currentSlide ? currentSlide.html : '');

        const curPreview = document.getElementById('aiEnhanceCurrentPreview');
        if (curPreview) {
            curPreview.innerHTML = slideHtml;
            curPreview.style = getThemeStyles(currentSlide.theme);
        }

        const resultBox = document.getElementById('aiEnhanceResultBox');
        if (resultBox) resultBox.classList.add('hidden');
        this._lastEnhancedData = null;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    },

    closeEnhanceModal() {
        const modal = document.getElementById('aiEnhanceModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    },

    async runEnhanceSlide() {
        const lang = this.getLangSafe();
        const currentSlide = slides[currentSlideIndex];
        const canvas = document.getElementById('activeSlideCanvas');
        const slideHtml = canvas ? canvas.innerHTML : (currentSlide ? currentSlide.html : '');
        const mode = this.getMode();
        const c = this.getCore();

        this.setLoader('aiEnhanceLoader', true, lang === 'en' ? 'Polishing wording locally...' : 'Aprimorando slide localmente...');
        const resultBox = document.getElementById('aiEnhanceResultBox');
        if (resultBox) resultBox.classList.add('hidden');

        try {
            let res = null;
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers['Authorization'] = 'Bearer ' + token;
                    const resp = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'enhance_slide', slideHtml, lang })
                    });
                    const apiRes = await c.parseApiJsonSafe(resp);
                    if (!apiRes.success) throw new Error(apiRes.error || 'Falha na nuvem');
                    res = apiRes;
                } catch (_) {
                    res = window.PointLocalAI.enhanceSlide(slideHtml, lang);
                }
            } else {
                res = window.PointLocalAI.enhanceSlide(slideHtml, lang);
            }

            if (c) res.enhancedHtml = c.sanitizeHtml(res.enhancedHtml);
            this._lastEnhancedData = res;

            const enhancedPreview = document.getElementById('aiEnhanceOutputPreview');
            if (enhancedPreview) {
                enhancedPreview.innerHTML = res.enhancedHtml;
                enhancedPreview.style = getThemeStyles(currentSlide.theme);
            }

            const notesEl = document.getElementById('aiEnhanceSpeakerNotesOutput');
            if (notesEl) {
                notesEl.textContent = res.speakerNotes || (lang === 'en' ? 'No notes generated' : 'Nenhum roteiro gerado');
            }

            const tipsEl = document.getElementById('aiEnhanceTipsOutput');
            if (tipsEl) {
                tipsEl.textContent = res.tips || '';
                tipsEl.parentElement.classList.toggle('hidden', !res.tips);
            }

            if (resultBox) resultBox.classList.remove('hidden');
        } catch (err) {
            alert('Erro: ' + err.message);
        } finally {
            this.setLoader('aiEnhanceLoader', false);
        }
    },

    applyEnhancedSlide() {
        if (!this._lastEnhancedData || !this._lastEnhancedData.enhancedHtml) return;
        const currentSlide = slides[currentSlideIndex];
        currentSlide.html = this._lastEnhancedData.enhancedHtml;
        if (this._lastEnhancedData.speakerNotes) {
            currentSlide.speakerNotes = this._lastEnhancedData.speakerNotes;
            const notesTextarea = document.getElementById('slideSpeakerNotes');
            if (notesTextarea) notesTextarea.value = currentSlide.speakerNotes;
        }

        const canvas = document.getElementById('activeSlideCanvas');
        if (canvas) canvas.innerHTML = currentSlide.html;

        renderThumbnails();
        savePresentation();
        this.closeEnhanceModal();
        this.notify(this.getLangSafe() === 'en' ? '✓ Slide enhanced!' : '✓ Slide aprimorado com sucesso!');
    },

    // ──────────────────────────────────────────────────────────────────────────
    // 4. SPEAKER NOTES
    // ──────────────────────────────────────────────────────────────────────────
    async generateSpeakerNotesForCurrentSlide() {
        const lang = this.getLangSafe();
        const currentSlide = slides[currentSlideIndex];
        const canvas = document.getElementById('activeSlideCanvas');
        const slideHtml = canvas ? canvas.innerHTML : (currentSlide ? currentSlide.html : '');
        const mode = this.getMode();
        const c = this.getCore();

        const btn = document.getElementById('btnAiGenSpeakerNotes');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-1"></i> ${lang === 'en' ? 'Generating...' : 'Gerando...'}`;
        }

        try {
            let notes = '';
            if (mode === 'cloud') {
                try {
                    const token = this.getAuthToken();
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) headers['Authorization'] = 'Bearer ' + token;
                    const resp = await fetch('api/ai.php', {
                        method: 'POST',
                        headers,
                        body: JSON.stringify({ action: 'speaker_notes', slideHtml, lang })
                    });
                    const res = await c.parseApiJsonSafe(resp);
                    if (!res.success || !res.speakerNotes) throw new Error(res.error || 'Falha');
                    notes = res.speakerNotes;
                } catch (_) {
                    notes = window.PointLocalAI.generateSpeakerNotes(slideHtml, lang);
                }
            } else {
                notes = window.PointLocalAI.generateSpeakerNotes(slideHtml, lang);
            }

            currentSlide.speakerNotes = notes;
            const notesTextarea = document.getElementById('slideSpeakerNotes');
            if (notesTextarea) notesTextarea.value = notes;

            savePresentation();
            this.notify(lang === 'en' ? '✓ Speaker notes generated free!' : '✓ Roteiro do orador gerado grátis!');
        } catch (err) {
            alert('Erro: ' + err.message);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = `<i class="fa-solid fa-wand-magic-sparkles mr-1"></i> <span data-i18n="btn_ai_notes">${lang === 'en' ? 'Generate Script w/ AI' : 'Gerar Roteiro c/ IA'}</span>`;
            }
        }
    },

    toggleSpeakerNotes() {
        const body = document.getElementById('speakerNotesBody');
        const icon = document.getElementById('speakerNotesChevron');
        if (!body) return;
        const isHidden = body.classList.toggle('hidden');
        if (icon) {
            icon.className = isHidden ? 'fa-solid fa-chevron-up text-gray-400' : 'fa-solid fa-chevron-down text-gray-400';
        }
    },

    handleSpeakerNotesChange(val) {
        if (slides[currentSlideIndex]) {
            slides[currentSlideIndex].speakerNotes = val;
            savePresentation();
        }
    }
};

window.PointAi = PointAi;
