/**
 * PointClone Pro v2.0 — Free-positioned Canvas Engine (.ppt-obj), Smart Guides,
 * 40-step Undo/Redo, Transitions, Step Animations, Layouts, Slide Master,
 * Presenter View (Timer/Next/Notes/Laser/Pen), Native .PPTX Export & OfficeCloud.
 */
(function (global) {
    'use strict';

    const CANVAS_W = 880;
    const CANVAS_H = 495;
    const EMU_W = 9144000;  // 10 in
    const EMU_H = 5143500;  // 5.625 in (16:9)
    const PX_TO_EMU_X = EMU_W / CANVAS_W;
    const PX_TO_EMU_Y = EMU_H / CANVAS_H;

    const THEME_PALETTES = {
        light: { bg: 'ffffff', text: '0f172a', accent: 'c43e1c' },
        dark: { bg: '0f172a', text: 'f8fafc', accent: 'fb923c' },
        blue: { bg: '1e3a8a', text: 'ffffff', accent: '93c5fd' },
        orange: { bg: 'c2410c', text: 'ffffff', accent: 'fed7aa' },
        emerald: { bg: '065f46', text: 'ffffff', accent: '6ee7b7' }
    };

    const SHAPE_DEFS = [
        { id: 'rect', prst: 'rect', pt: 'Retângulo', en: 'Rectangle', fill: '#2563eb', stroke: '#1d4ed8' },
        { id: 'roundRect', prst: 'roundRect', pt: 'Ret. Arredondado', en: 'Rounded Rect', fill: '#7c3aed', stroke: '#6d28d9' },
        { id: 'circle', prst: 'ellipse', pt: 'Círculo / Elipse', en: 'Circle / Oval', fill: '#ea580c', stroke: '#c2410c' },
        { id: 'triangle', prst: 'triangle', pt: 'Triângulo', en: 'Triangle', fill: '#059669', stroke: '#047857' },
        { id: 'diamond', prst: 'diamond', pt: 'Losango', en: 'Diamond', fill: '#d97706', stroke: '#b45309' },
        { id: 'star', prst: 'star5', pt: 'Estrela', en: 'Star', fill: '#eab308', stroke: '#ca8a04' },
        { id: 'arrowRight', prst: 'rightArrow', pt: 'Seta Direita', en: 'Right Arrow', fill: '#dc2626', stroke: '#b91c1c' },
        { id: 'arrowLeft', prst: 'leftArrow', pt: 'Seta Esquerda', en: 'Left Arrow', fill: '#0284c7', stroke: '#0369a1' },
        { id: 'callout', prst: 'wedgeRoundRectCallout', pt: 'Balão de Fala', en: 'Callout', fill: '#f8fafc', stroke: '#475569' },
        { id: 'line', prst: 'line', pt: 'Linha Conectora', en: 'Connector Line', fill: 'transparent', stroke: '#334155' }
    ];

    const TRANSITIONS = [
        { id: 'none', pt: 'Nenhuma', en: 'None' },
        { id: 'fade', pt: 'Esmaecer (PPTX)', en: 'Fade (PPTX)' },
        { id: 'push', pt: 'Empurrar (PPTX)', en: 'Push (PPTX)' },
        { id: 'wipe', pt: 'Apagar (PPTX)', en: 'Wipe (PPTX)' },
        { id: 'zoom', pt: 'Zoom (PPTX)', en: 'Zoom (PPTX)' },
        { id: 'flip', pt: 'Virar (somente navegador)', en: 'Flip (browser only)' }
    ];

    const ANIMATIONS = [
        { id: 'none', pt: 'Nenhuma', en: 'None' },
        { id: 'fadeIn', pt: 'Surgir (somente navegador)', en: 'Fade In (browser only)' },
        { id: 'flyInLeft', pt: 'Entrar Esq (somente navegador)', en: 'Fly In Left (browser only)' },
        { id: 'flyInUp', pt: 'Subir (somente navegador)', en: 'Fly In Up (browser only)' },
        { id: 'zoomIn', pt: 'Ampliar (somente navegador)', en: 'Zoom In (browser only)' },
        { id: 'bounceIn', pt: 'Ressaltar (somente navegador)', en: 'Bounce (browser only)' }
    ];

    function xmlEsc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');
    }

    function rgbToHex6(color, fallback = '1E293B') {
        if (!color) return fallback;
        const c = String(color).trim();
        if (/^#[0-9a-f]{6}$/i.test(c)) return c.slice(1).toUpperCase();
        if (/^#[0-9a-f]{3}$/i.test(c)) {
            return (c[1] + c[1] + c[2] + c[2] + c[3] + c[3]).toUpperCase();
        }
        const m = c.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)/i);
        if (m) {
            return [m[1], m[2], m[3]].map(n => Math.max(0, Math.min(255, parseInt(n, 10))).toString(16).padStart(2, '0')).join('').toUpperCase();
        }
        return fallback;
    }

    function buildShapeSvg(shapeId, fill, stroke) {
        const f = xmlEsc(fill || '#2563eb');
        const st = xmlEsc(stroke || '#1d4ed8');
        switch (shapeId) {
            case 'roundRect':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><rect x="2" y="2" width="96" height="96" rx="16" ry="16" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'circle':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><ellipse cx="50" cy="50" rx="48" ry="48" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'triangle':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><polygon points="50,3 97,96 3,96" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'diamond':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><polygon points="50,2 98,50 50,98 2,50" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'star':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><polygon points="50,3 63,36 98,38 71,60 80,95 50,75 20,95 29,60 2,38 37,36" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'arrowRight':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><polygon points="2,30 62,30 62,8 98,50 62,92 62,70 2,70" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'arrowLeft':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><polygon points="98,30 38,30 38,8 2,50 38,92 38,70 98,70" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'callout':
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><path d="M8,6 H92 A6,6 0 0 1 98,12 V68 A6,6 0 0 1 92,74 H36 L16,95 L22,74 H8 A6,6 0 0 1 2,68 V12 A6,6 0 0 1 8,6 Z" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
            case 'line':
                return `<svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><line x1="2" y1="10" x2="98" y2="10" stroke="${st}" stroke-width="4" stroke-linecap="round"/><polygon points="88,4 98,10 88,16" fill="${st}"/></svg>`;
            case 'rect':
            default:
                return `<svg viewBox="0 0 100 100" preserveAspectRatio="none" style="width:100%;height:100%;display:block;"><rect x="2" y="2" width="96" height="96" rx="2" fill="${f}" stroke="${st}" stroke-width="3"/></svg>`;
        }
    }

    const PointPro = {
        host: null,
        undoStack: [],
        redoStack: [],
        maxHistory: 40,
        _isRestoringHistory: false,
        _lastSnapshotJson: '',
        selectedIds: new Set(),
        objSeq: 1,
        master: {
            enabled: false,
            logoDataUrl: '',
            footerText: 'OfficeClone® Presentation',
            showSlideNumber: true,
            accentColor: '#c43e1c',
            customBg: ''
        },
        cloudDocId: null,
        presenterState: {
            active: false,
            timerSeconds: 0,
            timerRunning: false,
            timerHandle: null,
            drawTool: 'none', // none | laser | pen
            animQueue: [],
            animStepIdx: 0
        },

        isEn() {
            return (this.host && this.host.getLang && this.host.getLang() === 'en') || localStorage.getItem('office_lang') === 'en';
        },

        t(pt, en) {
            return this.isEn() ? en : pt;
        },

        init(host) {
            this.host = host;
            this.injectStyles();
            this.loadMasterFromLocal();
            this.populateSelectors();
            this.bindCanvasEvents();
            this.bindGlobalShortcuts();
            this.pushHistory('init');
            this.refreshSlideRender();
        },

        injectStyles() {
            if (document.getElementById('pointProStyles')) return;
            const style = document.createElement('style');
            style.id = 'pointProStyles';
            style.textContent = `
                .ppt-obj {
                    position: absolute;
                    box-sizing: border-box !important;
                    user-select: none;
                    cursor: move;
                    transform-origin: center center;
                    border: 1px dashed transparent;
                }
                .ppt-obj:hover {
                    border-color: rgba(196, 62, 28, 0.45);
                }
                .ppt-obj.ppt-obj-selected {
                    outline: 2px solid #c43e1c !important;
                    outline-offset: 1px;
                }
                .ppt-obj .ppt-obj-inner {
                    width: 100%;
                    height: 100%;
                    overflow: visible;
                    outline: none;
                }
                .ppt-obj[data-obj-type="text"] .ppt-obj-inner,
                .ppt-obj[data-obj-type="shape"] .ppt-shape-label {
                    user-select: text;
                }
                .ppt-handle-overlay {
                    position: absolute;
                    pointer-events: none;
                    border: 1.5px solid #c43e1c;
                    z-index: 950;
                }
                .ppt-handle {
                    position: absolute;
                    width: 10px;
                    height: 10px;
                    background: #ffffff;
                    border: 2px solid #c43e1c;
                    border-radius: 2px;
                    pointer-events: auto;
                }
                .ppt-handle.nw { left: -5px; top: -5px; cursor: nwse-resize; }
                .ppt-handle.n  { left: calc(50% - 5px); top: -5px; cursor: ns-resize; }
                .ppt-handle.ne { right: -5px; top: -5px; cursor: nesw-resize; }
                .ppt-handle.e  { right: -5px; top: calc(50% - 5px); cursor: ew-resize; }
                .ppt-handle.se { right: -5px; bottom: -5px; cursor: nwse-resize; }
                .ppt-handle.s  { left: calc(50% - 5px); bottom: -5px; cursor: ns-resize; }
                .ppt-handle.sw { left: -5px; bottom: -5px; cursor: nesw-resize; }
                .ppt-handle.w  { left: -5px; top: calc(50% - 5px); cursor: ew-resize; }
                .ppt-handle.rot {
                    left: calc(50% - 7px);
                    top: -26px;
                    width: 14px;
                    height: 14px;
                    border-radius: 999px;
                    background: #ea580c;
                    border-color: #ffffff;
                    cursor: grab;
                    box-shadow: 0 1px 4px rgba(0,0,0,0.35);
                }
                .ppt-snap-guide {
                    position: absolute;
                    pointer-events: none;
                    z-index: 960;
                    background: #ec4899;
                }
                .ppt-snap-guide.v { width: 1px; top: 0; bottom: 0; }
                .ppt-snap-guide.h { height: 1px; left: 0; right: 0; }

                .ppt-master-layer {
                    position: absolute;
                    inset: 0;
                    pointer-events: none;
                    z-index: 1;
                }
                .ppt-master-accent {
                    position: absolute;
                    left: 0;
                    top: 0;
                    right: 0;
                    height: 6px;
                }
                .ppt-master-logo {
                    position: absolute;
                    right: 22px;
                    top: 16px;
                    max-height: 38px;
                    max-width: 110px;
                    object-fit: contain;
                }
                .ppt-master-footer {
                    position: absolute;
                    left: 32px;
                    right: 80px;
                    bottom: 12px;
                    font-size: 11px;
                    opacity: 0.72;
                }
                .ppt-master-num {
                    position: absolute;
                    right: 22px;
                    bottom: 12px;
                    font-size: 11px;
                    font-weight: 700;
                    opacity: 0.78;
                }

                /* Transitions */
                @keyframes pptTransFade { from { opacity: 0; } to { opacity: 1; } }
                @keyframes pptTransPush { from { transform: translateX(100%); opacity: 0.6; } to { transform: translateX(0); opacity: 1; } }
                @keyframes pptTransWipe { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 0 0 0); } }
                @keyframes pptTransZoom { from { transform: scale(0.84); opacity: 0; } to { transform: scale(1); opacity: 1; } }
                @keyframes pptTransFlip { from { transform: perspective(900px) rotateY(-45deg); opacity: 0; } to { transform: perspective(900px) rotateY(0); opacity: 1; } }

                /* Object Animations */
                @keyframes pptAnimFadeIn { from { opacity: 0; } to { opacity: 1; } }
                @keyframes pptAnimFlyLeft { from { opacity: 0; transform: translateX(-60px); } to { opacity: 1; transform: translateX(0); } }
                @keyframes pptAnimFlyUp { from { opacity: 0; transform: translateY(50px); } to { opacity: 1; transform: translateY(0); } }
                @keyframes pptAnimZoomIn { from { opacity: 0; transform: scale(0.6); } to { opacity: 1; transform: scale(1); } }
                @keyframes pptAnimBounce { 0%{opacity:0;transform:scale(0.5)} 60%{opacity:1;transform:scale(1.08)} 100%{opacity:1;transform:scale(1)} }

                .ppt-anim-hidden { opacity: 0 !important; pointer-events: none !important; }
                .ppt-anim-play-fadeIn { animation: pptAnimFadeIn 0.45s ease forwards; }
                .ppt-anim-play-flyInLeft { animation: pptAnimFlyLeft 0.5s ease forwards; }
                .ppt-anim-play-flyInUp { animation: pptAnimFlyUp 0.5s ease forwards; }
                .ppt-anim-play-zoomIn { animation: pptAnimZoomIn 0.45s ease forwards; }
                .ppt-anim-play-bounceIn { animation: pptAnimBounce 0.55s ease forwards; }

                body.presenter-dock-open {
                    padding-right: 320px;
                }
                #presenterOverlayDock {
                    position: fixed;
                    right: 0;
                    top: 0;
                    bottom: 0;
                    width: 320px;
                    background: #0f172a;
                    color: #f8fafc;
                    z-index: 1200;
                    border-left: 1px solid #334155;
                    display: none;
                    flex-direction: column;
                }
                #presenterOverlayDock.open {
                    display: flex;
                }
                #pptDrawOverlay {
                    position: fixed;
                    inset: 0;
                    z-index: 1050;
                    pointer-events: none;
                }
                #pptDrawOverlay.drawing-active {
                    pointer-events: auto;
                    cursor: crosshair;
                }
                @media print {
                    .ppt-handle-overlay, .ppt-snap-guide, #presenterOverlayDock, #pptDrawOverlay { display: none !important; }
                }
            `;
            document.head.appendChild(style);
        },

        getSlides() { return this.host ? this.host.getSlides() : []; },
        getCurrentSlide() {
            const slides = this.getSlides();
            const idx = this.host ? this.host.getCurrentIdx() : 0;
            return slides[idx] || null;
        },

        populateSelectors() {
            const trSel = document.getElementById('pptTransitionSelect');
            if (trSel && !trSel.options.length) {
                TRANSITIONS.forEach(tr => {
                    const opt = document.createElement('option');
                    opt.value = tr.id;
                    opt.textContent = this.t(tr.pt, tr.en);
                    trSel.appendChild(opt);
                });
            }
            const anSel = document.getElementById('pptAnimSelect');
            if (anSel && !anSel.options.length) {
                ANIMATIONS.forEach(an => {
                    const opt = document.createElement('option');
                    opt.value = an.id;
                    opt.textContent = this.t(an.pt, an.en);
                    anSel.appendChild(opt);
                });
            }
            const shGallery = document.getElementById('pptShapeGallery');
            if (shGallery && !shGallery.children.length) {
                SHAPE_DEFS.forEach(sh => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'w-7 h-7 rounded border border-gray-200 dark:border-gray-700 hover:border-orange-500 p-1 flex items-center justify-center bg-white dark:bg-gray-800 cursor-pointer';
                    btn.title = this.t(sh.pt, sh.en);
                    btn.innerHTML = buildShapeSvg(sh.id, sh.fill, sh.stroke);
                    btn.onclick = () => this.insertShape(sh.id);
                    shGallery.appendChild(btn);
                });
            }
        },

        // ---------- Undo / Redo (40 steps) ----------
        _snapshot() {
            return JSON.stringify({
                slides: this.getSlides(),
                idx: this.host ? this.host.getCurrentIdx() : 0,
                master: this.master
            });
        },

        pushHistory() {
            if (this._isRestoringHistory || !this.host) return;
            const snap = this._snapshot();
            if (snap === this._lastSnapshotJson) return;
            this.undoStack.push(snap);
            if (this.undoStack.length > this.maxHistory) this.undoStack.shift();
            this.redoStack = [];
            this._lastSnapshotJson = snap;
        },

        undo() {
            if (this.undoStack.length <= 1) {
                this.toast(this.t('Nada para desfazer.', 'Nothing to undo.'));
                return;
            }
            const current = this.undoStack.pop();
            this.redoStack.push(current);
            const prev = this.undoStack[this.undoStack.length - 1];
            this._applySnapshot(prev);
            this.toast('↶ ' + this.t('Desfeito', 'Undone'));
        },

        redo() {
            if (!this.redoStack.length) {
                this.toast(this.t('Nada para refazer.', 'Nothing to redo.'));
                return;
            }
            const next = this.redoStack.pop();
            this.undoStack.push(next);
            this._applySnapshot(next);
            this.toast('↷ ' + this.t('Refeito', 'Redone'));
        },

        _applySnapshot(jsonStr) {
            try {
                this._isRestoringHistory = true;
                const data = JSON.parse(jsonStr);
                this._lastSnapshotJson = jsonStr;
                if (data.master) this.master = Object.assign({}, this.master, data.master);
                this.host.setSlides(data.slides || []);
                const safeIdx = Math.max(0, Math.min((data.slides || []).length - 1, data.idx || 0));
                this.host.setCurrentIdx(safeIdx);
                this.selectedIds.clear();
                this.host.selectSlide(safeIdx);
                this.host.renderThumbnails();
                this.host.savePresentation(true);
            } finally {
                this._isRestoringHistory = false;
            }
        },

        // ---------- Clean HTML & Slide Master ----------
        cleanCanvasHtml(canvas) {
            if (!canvas) return '';
            const clone = canvas.cloneNode(true);
            clone.querySelectorAll('.ppt-handle-overlay, .ppt-snap-guide, .ppt-master-layer').forEach(el => el.remove());
            clone.querySelectorAll('.ppt-obj-selected').forEach(el => el.classList.remove('ppt-obj-selected'));
            return clone.innerHTML;
        },

        renderMasterLayer(canvas, slideIdx, totalSlides) {
            if (!canvas) return;
            canvas.querySelectorAll('.ppt-master-layer').forEach(el => el.remove());
            if (!this.master || !this.master.enabled) {
                canvas.style.backgroundImage = '';
                return;
            }
            if (this.master.customBg) {
                canvas.style.background = this.master.customBg;
            }
            const layer = document.createElement('div');
            layer.className = 'ppt-master-layer';
            layer.innerHTML = `
                <div class="ppt-master-accent" style="background:${xmlEsc(this.master.accentColor || '#c43e1c')}"></div>
                ${this.master.logoDataUrl ? `<img class="ppt-master-logo" src="${this.master.logoDataUrl}" alt="Logo">` : ''}
                ${this.master.footerText ? `<div class="ppt-master-footer">${xmlEsc(this.master.footerText)}</div>` : ''}
                ${this.master.showSlideNumber ? `<div class="ppt-master-num">${slideIdx + 1} / ${totalSlides}</div>` : ''}
            `;
            canvas.appendChild(layer);
        },

        refreshSlideRender() {
            const canvas = document.getElementById('activeSlideCanvas');
            const slides = this.getSlides();
            const idx = this.host ? this.host.getCurrentIdx() : 0;
            const s = slides[idx];
            if (!canvas || !s) return;
            this.renderMasterLayer(canvas, idx, slides.length);
            this.syncTransitionControls(s);
            this.renderSelectionOverlay();
            if (!this._isRestoringHistory) {
                this.pushHistory();
            }
        },

        syncTransitionControls(slide) {
            const trSel = document.getElementById('pptTransitionSelect');
            const durInp = document.getElementById('pptTransitionDuration');
            if (trSel) trSel.value = (slide && slide.transition) || 'none';
            if (durInp) durInp.value = String((slide && slide.transitionDuration) || 0.5);
        },

        // ---------- Free-positioned .ppt-obj Creation ----------
        _nextId() {
            this.objSeq += 1;
            return 'obj_' + Date.now().toString(36) + '_' + this.objSeq;
        },

        _nextZ() {
            const canvas = document.getElementById('activeSlideCanvas');
            let maxZ = 10;
            if (canvas) {
                canvas.querySelectorAll('.ppt-obj').forEach(el => {
                    const z = parseInt(el.style.zIndex || '10', 10);
                    if (z > maxZ) maxZ = z;
                });
            }
            return maxZ + 1;
        },

        createObject({ type, left = 90, top = 120, width = 320, height = 90, innerHtml = '', extraAttrs = {} }) {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas) return null;
            const el = document.createElement('div');
            const id = this._nextId();
            el.className = 'ppt-obj';
            el.setAttribute('data-obj-id', id);
            el.setAttribute('data-obj-type', type);
            el.style.left = Math.round(left) + 'px';
            el.style.top = Math.round(top) + 'px';
            el.style.width = Math.round(width) + 'px';
            el.style.height = Math.round(height) + 'px';
            el.style.zIndex = String(this._nextZ());
            Object.entries(extraAttrs).forEach(([k, v]) => el.setAttribute(k, v));

            const inner = document.createElement('div');
            inner.className = 'ppt-obj-inner';
            inner.innerHTML = innerHtml;
            el.appendChild(inner);

            canvas.appendChild(el);
            this.selectObject(id, false);
            this.saveFromCanvas();
            return el;
        },

        addTextBox(opts = {}) {
            const text = opts.text || this.t('Caixa de texto editável (arraste ou edite)', 'Editable text box (drag or double-click)');
            const fontSize = opts.fontSize || 22;
            const bold = opts.bold ? 'font-weight:700;' : '';
            const color = opts.color ? `color:${opts.color};` : '';
            return this.createObject({
                type: 'text',
                left: opts.left ?? 80,
                top: opts.top ?? 150,
                width: opts.width ?? 420,
                height: opts.height ?? 90,
                innerHtml: `<div contenteditable="true" class="w-full h-full p-2 outline-none" style="font-size:${fontSize}px;${bold}${color}" oninput="PointPro.saveFromCanvas(true)">${text}</div>`
            });
        },

        insertShape(shapeId = 'rect') {
            const def = SHAPE_DEFS.find(s => s.id === shapeId) || SHAPE_DEFS[0];
            const h = shapeId === 'line' ? 24 : 130;
            const w = shapeId === 'line' ? 260 : 160;
            return this.createObject({
                type: 'shape',
                left: 340,
                top: 170,
                width: w,
                height: h,
                extraAttrs: {
                    'data-shape': def.id,
                    'data-fill': def.fill,
                    'data-stroke': def.stroke
                },
                innerHtml: `
                    <div class="relative w-full h-full">
                        ${buildShapeSvg(def.id, def.fill, def.stroke)}
                        ${shapeId === 'line' ? '' : `<div contenteditable="true" class="ppt-shape-label absolute inset-0 flex items-center justify-center text-center text-sm font-semibold p-2 outline-none" style="color:${def.fill === '#f8fafc' ? '#0f172a' : '#ffffff'};" oninput="PointPro.saveFromCanvas(true)"></div>`}
                    </div>`
            });
        },

        insertImageFromFile(event) {
            const file = event && event.target && event.target.files ? event.target.files[0] : null;
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                const src = e.target.result;
                this.createObject({
                    type: 'image',
                    left: 240,
                    top: 120,
                    width: 360,
                    height: 240,
                    innerHtml: `<img src="${src}" class="w-full h-full object-contain rounded shadow pointer-events-none" alt="Slide Image">`
                });
                if (event.target) event.target.value = '';
            };
            reader.readAsDataURL(file);
        },

        insertTableObject() {
            const isEn = this.isEn();
            const html = `
                <table class="w-full h-full border-collapse bg-white text-slate-900 text-sm" style="border:1px solid #cbd5e1;" contenteditable="true" oninput="PointPro.saveFromCanvas(true)">
                    <thead>
                        <tr style="background:#f1f5f9;font-weight:700;">
                            <th style="border:1px solid #cbd5e1;padding:6px;">${isEn ? 'Item' : 'Item'}</th>
                            <th style="border:1px solid #cbd5e1;padding:6px;">${isEn ? 'Qty' : 'Qtd'}</th>
                            <th style="border:1px solid #cbd5e1;padding:6px;">${isEn ? 'Value' : 'Valor'}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="border:1px solid #cbd5e1;padding:6px;">A</td>
                            <td style="border:1px solid #cbd5e1;padding:6px;">10</td>
                            <td style="border:1px solid #cbd5e1;padding:6px;">${isEn ? '$ 100' : 'R$ 100'}</td>
                        </tr>
                        <tr>
                            <td style="border:1px solid #cbd5e1;padding:6px;">B</td>
                            <td style="border:1px solid #cbd5e1;padding:6px;">25</td>
                            <td style="border:1px solid #cbd5e1;padding:6px;">${isEn ? '$ 250' : 'R$ 250'}</td>
                        </tr>
                    </tbody>
                </table>`;
            return this.createObject({
                type: 'table',
                left: 110,
                top: 145,
                width: 660,
                height: 170,
                innerHtml: html
            });
        },

        // ---------- Layouts (6 Presets) ----------
        applyLayout(layoutId) {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas) return;
            const t = (pt, en) => this.t(pt, en);
            let blocks = [];
            if (layoutId === 'title') {
                blocks = [
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:70px;top:145px;width:740px;height:110px;z-index:11;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full flex items-center justify-center text-center text-4xl font-extrabold outline-none text-[#c43e1c]" oninput="PointPro.saveFromCanvas(true)">${t('Título Principal da Apresentação', 'Main Presentation Title')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:140px;top:270px;width:600px;height:80px;z-index:12;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-center text-xl opacity-80 outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Subtítulo • Nome do Apresentador • 2026', 'Subtitle • Presenter Name • 2026')}</div></div></div>`
                ];
            } else if (layoutId === 'titleContent') {
                blocks = [
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:36px;width:776px;height:66px;z-index:11;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-3xl font-bold outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Título do Slide', 'Slide Title')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:116px;width:776px;height:330px;z-index:12;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-lg outline-none" oninput="PointPro.saveFromCanvas(true)"><ul><li>${t('Primeiro tópico estratégico', 'First strategic bullet')}</li><li>${t('Segundo ponto-chave com métricas', 'Second key point with metrics')}</li><li>${t('Conclusão e próximo passo', 'Conclusion and next step')}</li></ul></div></div></div>`
                ];
            } else if (layoutId === 'twoCols') {
                blocks = [
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:36px;width:776px;height:64px;z-index:11;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-3xl font-bold outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Visão em Duas Colunas', 'Two Columns Overview')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:118px;width:372px;height:326px;z-index:12;border:1px solid rgba(148,163,184,0.35);border-radius:10px;padding:12px;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-base outline-none" oninput="PointPro.saveFromCanvas(true)"><b>${t('Coluna 1', 'Column 1')}</b><ul><li>${t('Tópico A1', 'Topic A1')}</li><li>${t('Tópico A2', 'Topic A2')}</li></ul></div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:456px;top:118px;width:372px;height:326px;z-index:13;border:1px solid rgba(148,163,184,0.35);border-radius:10px;padding:12px;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-base outline-none" oninput="PointPro.saveFromCanvas(true)"><b>${t('Coluna 2', 'Column 2')}</b><ul><li>${t('Tópico B1', 'Topic B1')}</li><li>${t('Tópico B2', 'Topic B2')}</li></ul></div></div></div>`
                ];
            } else if (layoutId === 'comparison') {
                blocks = [
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:34px;width:776px;height:60px;z-index:11;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-3xl font-bold text-center outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Comparativo: Antes vs Depois', 'Comparison: Before vs After')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:112px;width:374px;height:50px;z-index:12;background:#fee2e2;color:#991b1b;border-radius:8px;padding:10px;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full font-bold text-center text-lg outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Cenário Atual', 'Current Scenario')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:454px;top:112px;width:374px;height:50px;z-index:13;background:#dcfce7;color:#166534;border-radius:8px;padding:10px;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full font-bold text-center text-lg outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Nova Proposta', 'New Proposal')}</div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:52px;top:174px;width:374px;height:270px;z-index:14;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-base p-2 outline-none" oninput="PointPro.saveFromCanvas(true)"><ul><li>${t('Processo manual lento', 'Slow manual process')}</li><li>${t('Retrabalho frequente', 'Frequent rework')}</li></ul></div></div></div>`,
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:454px;top:174px;width:374px;height:270px;z-index:15;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-base p-2 outline-none" oninput="PointPro.saveFromCanvas(true)"><ul><li>${t('Automação ponta a ponta', 'End-to-end automation')}</li><li>${t('Ganho de 3x em produtividade', '3x productivity gain')}</li></ul></div></div></div>`
                ];
            } else if (layoutId === 'section') {
                blocks = [
                    `<div class="ppt-obj" data-obj-id="${this._nextId()}" data-obj-type="text" style="left:80px;top:190px;width:720px;height:90px;z-index:11;border-left:6px solid #c43e1c;padding-left:20px;"><div class="ppt-obj-inner"><div contenteditable="true" class="w-full h-full text-4xl font-extrabold outline-none" oninput="PointPro.saveFromCanvas(true)">${t('Seção 01 — Diagnóstico', 'Section 01 — Diagnosis')}</div></div></div>`
                ];
            } else {
                blocks = [];
            }

            const slide = this.getCurrentSlide();
            if (!slide) return;
            slide.layout = layoutId;
            canvas.innerHTML = blocks.join('');
            this.selectedIds.clear();
            this.saveFromCanvas();
            this.refreshSlideRender();
        },

        // ---------- Selection, Drag, Snap Guides, Resize & Rotate ----------
        selectObject(id, additive = false) {
            if (!additive) this.selectedIds.clear();
            if (id) this.selectedIds.add(id);
            const canvas = document.getElementById('activeSlideCanvas');
            if (canvas) {
                canvas.querySelectorAll('.ppt-obj').forEach(el => {
                    el.classList.toggle('ppt-obj-selected', this.selectedIds.has(el.getAttribute('data-obj-id')));
                });
            }
            this.syncAnimationSelect();
            this.renderSelectionOverlay();
        },

        syncAnimationSelect() {
            const sel = document.getElementById('pptAnimSelect');
            if (!sel) return;
            const el = this.getPrimarySelectedEl();
            sel.value = el ? (el.getAttribute('data-anim') || 'none') : 'none';
        },

        getPrimarySelectedEl() {
            const firstId = Array.from(this.selectedIds)[0];
            if (!firstId) return null;
            return document.querySelector(`#activeSlideCanvas .ppt-obj[data-obj-id="${firstId}"]`);
        },

        renderSelectionOverlay() {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas) return;
            canvas.querySelectorAll('.ppt-handle-overlay').forEach(o => o.remove());
            if (document.body.classList.contains('presentation-mode')) return;
            const el = this.getPrimarySelectedEl();
            if (!el) return;

            const overlay = document.createElement('div');
            overlay.className = 'ppt-handle-overlay';
            overlay.style.left = el.style.left || el.offsetLeft + 'px';
            overlay.style.top = el.style.top || el.offsetTop + 'px';
            overlay.style.width = (parseFloat(el.style.width) || el.offsetWidth) + 'px';
            overlay.style.height = (parseFloat(el.style.height) || el.offsetHeight) + 'px';
            overlay.style.transform = el.style.transform || '';

            ['nw', 'n', 'ne', 'e', 'se', 's', 'sw', 'w', 'rot'].forEach(dir => {
                const h = document.createElement('div');
                h.className = 'ppt-handle ' + dir;
                h.dataset.handleDir = dir;
                h.onmousedown = (ev) => this._startHandleInteraction(ev, el, dir);
                overlay.appendChild(h);
            });
            canvas.appendChild(overlay);
        },

        bindCanvasEvents() {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas || canvas.dataset.pptProBound) return;
            canvas.dataset.pptProBound = '1';

            canvas.addEventListener('mousedown', (ev) => {
                if (document.body.classList.contains('presentation-mode')) return;
                if (ev.target.closest('.ppt-handle')) return;
                const obj = ev.target.closest('.ppt-obj');
                if (!obj) {
                    this.selectObject(null, false);
                    return;
                }
                const id = obj.getAttribute('data-obj-id');
                if (ev.shiftKey) {
                    if (this.selectedIds.has(id)) this.selectedIds.delete(id);
                    else this.selectedIds.add(id);
                    this.selectObject(id, true);
                    return;
                }
                if (!this.selectedIds.has(id)) {
                    this.selectObject(id, false);
                }
                // Select group members if grouped
                const grp = obj.getAttribute('data-group-id');
                if (grp && !ev.altKey) {
                    canvas.querySelectorAll(`.ppt-obj[data-group-id="${grp}"]`).forEach(m => {
                        this.selectedIds.add(m.getAttribute('data-obj-id'));
                    });
                    this.selectObject(id, true);
                }
                // If clicking inside focused contentEditable while already selected, allow text editing instead of drag
                const ce = ev.target.closest('[contenteditable="true"]');
                if (ce && document.activeElement === ce) return;

                this._startDrag(ev, obj);
            });

            canvas.addEventListener('dblclick', (ev) => {
                const obj = ev.target.closest('.ppt-obj');
                if (!obj) return;
                if (obj.getAttribute('data-obj-type') === 'chart') {
                    this.openChartModal(obj);
                    return;
                }
                const ce = obj.querySelector('[contenteditable="true"]');
                if (ce) ce.focus();
            });
        },

        _startDrag(startEv, primaryObj) {
            const canvas = document.getElementById('activeSlideCanvas');
            const targets = [];
            this.selectedIds.forEach(id => {
                const el = canvas.querySelector(`.ppt-obj[data-obj-id="${id}"]`);
                if (el) {
                    targets.push({
                        el,
                        x0: parseFloat(el.style.left) || el.offsetLeft,
                        y0: parseFloat(el.style.top) || el.offsetTop,
                        w: parseFloat(el.style.width) || el.offsetWidth,
                        h: parseFloat(el.style.height) || el.offsetHeight
                    });
                }
            });
            if (!targets.length) return;
            const pTarget = targets.find(t => t.el === primaryObj) || targets[0];
            const startX = startEv.clientX;
            const startY = startEv.clientY;
            let moved = false;

            const siblings = Array.from(canvas.querySelectorAll('.ppt-obj')).filter(s => !this.selectedIds.has(s.getAttribute('data-obj-id')));

            const onMove = (ev) => {
                const dx = ev.clientX - startX;
                const dy = ev.clientY - startY;
                if (Math.abs(dx) > 2 || Math.abs(dy) > 2) moved = true;
                if (!moved) return;

                let newX = pTarget.x0 + dx;
                let newY = pTarget.y0 + dy;

                // Smart snap guides (slide center & sibling edges)
                canvas.querySelectorAll('.ppt-snap-guide').forEach(g => g.remove());
                const snapXTargets = [0, CANVAS_W / 2 - pTarget.w / 2, CANVAS_W - pTarget.w];
                const snapYTargets = [0, CANVAS_H / 2 - pTarget.h / 2, CANVAS_H - pTarget.h];
                siblings.forEach(s => {
                    const sx = parseFloat(s.style.left) || s.offsetLeft;
                    const sy = parseFloat(s.style.top) || s.offsetTop;
                    const sw = parseFloat(s.style.width) || s.offsetWidth;
                    const sh = parseFloat(s.style.height) || s.offsetHeight;
                    snapXTargets.push(sx, sx + sw - pTarget.w, sx + sw / 2 - pTarget.w / 2);
                    snapYTargets.push(sy, sy + sh - pTarget.h, sy + sh / 2 - pTarget.h / 2);
                });

                for (const tx of snapXTargets) {
                    if (Math.abs(newX - tx) < 6) {
                        newX = tx;
                        this._drawGuide(canvas, 'v', tx + pTarget.w / 2);
                        break;
                    }
                }
                for (const ty of snapYTargets) {
                    if (Math.abs(newY - ty) < 6) {
                        newY = ty;
                        this._drawGuide(canvas, 'h', ty + pTarget.h / 2);
                        break;
                    }
                }

                const deltaX = newX - pTarget.x0;
                const deltaY = newY - pTarget.y0;
                targets.forEach(t => {
                    t.el.style.left = Math.round(t.x0 + deltaX) + 'px';
                    t.el.style.top = Math.round(t.y0 + deltaY) + 'px';
                });
                this.renderSelectionOverlay();
            };

            const onUp = () => {
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                canvas.querySelectorAll('.ppt-snap-guide').forEach(g => g.remove());
                if (moved) {
                    this.saveFromCanvas();
                    this.pushHistory();
                }
            };
            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
        },

        _drawGuide(canvas, orient, pos) {
            const g = document.createElement('div');
            g.className = 'ppt-snap-guide ' + orient;
            if (orient === 'v') g.style.left = Math.round(pos) + 'px';
            else g.style.top = Math.round(pos) + 'px';
            canvas.appendChild(g);
        },

        _startHandleInteraction(ev, el, dir) {
            ev.preventDefault();
            ev.stopPropagation();
            const canvas = document.getElementById('activeSlideCanvas');
            const x0 = parseFloat(el.style.left) || el.offsetLeft;
            const y0 = parseFloat(el.style.top) || el.offsetTop;
            const w0 = parseFloat(el.style.width) || el.offsetWidth;
            const h0 = parseFloat(el.style.height) || el.offsetHeight;
            const startX = ev.clientX;
            const startY = ev.clientY;
            const rect = el.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;

            const onMove = (mEv) => {
                if (dir === 'rot') {
                    const deg = Math.round((Math.atan2(mEv.clientY - cy, mEv.clientX - cx) * 180) / Math.PI + 90);
                    el.style.transform = `rotate(${deg}deg)`;
                    this.renderSelectionOverlay();
                    return;
                }
                const dx = mEv.clientX - startX;
                const dy = mEv.clientY - startY;
                let nx = x0, ny = y0, nw = w0, nh = h0;
                if (dir.includes('e')) nw = Math.max(24, w0 + dx);
                if (dir.includes('s')) nh = Math.max(20, h0 + dy);
                if (dir.includes('w')) {
                    nw = Math.max(24, w0 - dx);
                    nx = x0 + (w0 - nw);
                }
                if (dir.includes('n')) {
                    nh = Math.max(20, h0 - dy);
                    ny = y0 + (h0 - nh);
                }
                el.style.left = Math.round(nx) + 'px';
                el.style.top = Math.round(ny) + 'px';
                el.style.width = Math.round(nw) + 'px';
                el.style.height = Math.round(nh) + 'px';
                this.renderSelectionOverlay();
            };

            const onUp = () => {
                window.removeEventListener('mousemove', onMove);
                window.removeEventListener('mouseup', onUp);
                if (canvas) {
                    this.saveFromCanvas();
                    this.pushHistory();
                }
            };
            window.addEventListener('mousemove', onMove);
            window.addEventListener('mouseup', onUp);
        },

        // ---------- Z-Order, Align, Group, Delete ----------
        zOrder(dir) {
            const el = this.getPrimarySelectedEl();
            if (!el) return;
            const z = parseInt(el.style.zIndex || '10', 10);
            if (dir === 'front') el.style.zIndex = String(this._nextZ());
            else if (dir === 'forward') el.style.zIndex = String(z + 2);
            else if (dir === 'backward') el.style.zIndex = String(Math.max(2, z - 2));
            else if (dir === 'back') el.style.zIndex = '2';
            this.saveFromCanvas();
            this.pushHistory();
        },

        alignSelected(where) {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas || !this.selectedIds.size) return;
            this.selectedIds.forEach(id => {
                const el = canvas.querySelector(`.ppt-obj[data-obj-id="${id}"]`);
                if (!el) return;
                const w = parseFloat(el.style.width) || el.offsetWidth;
                const h = parseFloat(el.style.height) || el.offsetHeight;
                if (where === 'left') el.style.left = '24px';
                if (where === 'center') el.style.left = Math.round((CANVAS_W - w) / 2) + 'px';
                if (where === 'right') el.style.left = Math.round(CANVAS_W - w - 24) + 'px';
                if (where === 'top') el.style.top = '24px';
                if (where === 'middle') el.style.top = Math.round((CANVAS_H - h) / 2) + 'px';
                if (where === 'bottom') el.style.top = Math.round(CANVAS_H - h - 24) + 'px';
            });
            this.renderSelectionOverlay();
            this.saveFromCanvas();
            this.pushHistory();
        },

        toggleGroupSelected() {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas || this.selectedIds.size < 1) return;
            const els = Array.from(this.selectedIds).map(id => canvas.querySelector(`.ppt-obj[data-obj-id="${id}"]`)).filter(Boolean);
            const hasGroup = els.some(e => e.getAttribute('data-group-id'));
            if (hasGroup) {
                els.forEach(e => e.removeAttribute('data-group-id'));
                this.toast(this.t('Objetos desagrupados', 'Ungrouped'));
            } else if (els.length >= 2) {
                const gid = 'grp_' + Date.now().toString(36);
                els.forEach(e => e.setAttribute('data-group-id', gid));
                this.toast(this.t('Objetos agrupados', 'Grouped'));
            }
            this.saveFromCanvas();
            this.pushHistory();
        },

        deleteSelectedObjects() {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas || !this.selectedIds.size) return;
            this.selectedIds.forEach(id => {
                const el = canvas.querySelector(`.ppt-obj[data-obj-id="${id}"]`);
                if (el) el.remove();
            });
            this.selectedIds.clear();
            this.renderSelectionOverlay();
            this.saveFromCanvas();
            this.pushHistory();
        },

        // ---------- Transitions & Animations ----------
        setTransition(effect, duration) {
            const slide = this.getCurrentSlide();
            if (!slide) return;
            if (effect !== undefined) slide.transition = effect;
            if (duration !== undefined) slide.transitionDuration = parseFloat(duration) || 0.5;
            this.host.savePresentation(true);
            this.pushHistory();
            this.previewTransition();
        },

        applyTransitionToAll() {
            const slide = this.getCurrentSlide();
            if (!slide) return;
            const tr = slide.transition || 'none';
            const dur = slide.transitionDuration || 0.5;
            this.getSlides().forEach(s => {
                s.transition = tr;
                s.transitionDuration = dur;
            });
            this.host.savePresentation(true);
            this.pushHistory();
            this.toast(this.t('Transição aplicada a todos os slides!', 'Transition applied to all slides!'));
        },

        previewTransition(slideObj) {
            const canvas = document.getElementById('activeSlideCanvas');
            const s = slideObj || this.getCurrentSlide();
            if (!canvas || !s) return;
            const tr = s.transition || 'none';
            const dur = s.transitionDuration || 0.5;
            canvas.style.animation = 'none';
            void canvas.offsetWidth;
            const map = {
                fade: 'pptTransFade',
                push: 'pptTransPush',
                wipe: 'pptTransWipe',
                zoom: 'pptTransZoom',
                flip: 'pptTransFlip'
            };
            if (map[tr]) {
                canvas.style.animation = `${map[tr]} ${dur}s ease`;
            }
        },

        setObjectAnimation(animId) {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas || !this.selectedIds.size) {
                this.toast(this.t('Selecione um objeto no slide primeiro.', 'Select an object on the slide first.'));
                return;
            }
            let maxOrd = 0;
            canvas.querySelectorAll('.ppt-obj[data-anim-order]').forEach(el => {
                maxOrd = Math.max(maxOrd, parseInt(el.getAttribute('data-anim-order') || '0', 10));
            });
            this.selectedIds.forEach(id => {
                const el = canvas.querySelector(`.ppt-obj[data-obj-id="${id}"]`);
                if (!el) return;
                if (!animId || animId === 'none') {
                    el.removeAttribute('data-anim');
                    el.removeAttribute('data-anim-order');
                } else {
                    el.setAttribute('data-anim', animId);
                    if (!el.getAttribute('data-anim-order')) {
                        el.setAttribute('data-anim-order', String(++maxOrd));
                    }
                }
            });
            this.saveFromCanvas();
            this.pushHistory();
        },

        previewAnimations() {
            const canvas = document.getElementById('activeSlideCanvas');
            if (!canvas) return;
            const animated = Array.from(canvas.querySelectorAll('.ppt-obj[data-anim]'))
                .sort((a, b) => parseInt(a.getAttribute('data-anim-order') || '1', 10) - parseInt(b.getAttribute('data-anim-order') || '1', 10));
            if (!animated.length) {
                this.toast(this.t('Nenhum objeto animado neste slide.', 'No animated objects on this slide.'));
                return;
            }
            animated.forEach(el => {
                el.classList.remove('ppt-anim-play-fadeIn', 'ppt-anim-play-flyInLeft', 'ppt-anim-play-flyInUp', 'ppt-anim-play-zoomIn', 'ppt-anim-play-bounceIn');
                el.classList.add('ppt-anim-hidden');
            });
            animated.forEach((el, idx) => {
                setTimeout(() => {
                    el.classList.remove('ppt-anim-hidden');
                    el.classList.add('ppt-anim-play-' + el.getAttribute('data-anim'));
                }, 280 * (idx + 1));
            });
        },

        // ---------- Embedded Chart Builder ----------
        openChartModal(editEl = null) {
            let modal = document.getElementById('pptChartModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'pptChartModal';
                modal.className = 'fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4';
                modal.onclick = () => modal.classList.add('hidden');
                modal.innerHTML = `
                    <div class="bg-white dark:bg-gray-900 rounded-xl max-w-md w-full p-5 shadow-2xl border border-gray-200 dark:border-gray-700" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-bold text-sm flex items-center gap-2"><i class="fa-solid fa-chart-column text-orange-600"></i> ${this.t('Inserir Gráfico no Slide', 'Insert Slide Chart')}</h3>
                            <button onclick="document.getElementById('pptChartModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">✕</button>
                        </div>
                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Título', 'Title')}</label>
                                <input id="pptChartTitle" class="w-full border rounded px-2.5 py-1.5 dark:bg-gray-800 dark:border-gray-700" value="Vendas Trimestrais">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Tipo', 'Type')}</label>
                                <select id="pptChartType" class="w-full border rounded px-2.5 py-1.5 dark:bg-gray-800 dark:border-gray-700">
                                    <option value="bar">Barras / Colunas</option>
                                    <option value="line">Linhas</option>
                                    <option value="pie">Pizza</option>
                                    <option value="doughnut">Rosca</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Rótulos (vírgula)', 'Labels (comma separated)')}</label>
                                <input id="pptChartLabels" class="w-full border rounded px-2.5 py-1.5 dark:bg-gray-800 dark:border-gray-700" value="Q1, Q2, Q3, Q4">
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Valores (vírgula)', 'Values (comma separated)')}</label>
                                <input id="pptChartValues" class="w-full border rounded px-2.5 py-1.5 dark:bg-gray-800 dark:border-gray-700" value="120, 190, 260, 340">
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end gap-2">
                            <button onclick="document.getElementById('pptChartModal').classList.add('hidden')" class="px-3 py-1.5 rounded text-xs border">${this.t('Cancelar', 'Cancel')}</button>
                            <button onclick="PointPro.confirmInsertChart()" class="px-4 py-1.5 rounded text-xs font-bold bg-[#c43e1c] text-white">${this.t('Inserir Gráfico', 'Insert Chart')}</button>
                        </div>
                    </div>`;
                document.body.appendChild(modal);
            }
            this._editingChartEl = editEl || null;
            if (editEl) {
                const img = editEl.querySelector('img[data-chart-cfg]');
                if (img) {
                    try {
                        const cfg = JSON.parse(img.getAttribute('data-chart-cfg'));
                        document.getElementById('pptChartTitle').value = cfg.title || '';
                        document.getElementById('pptChartType').value = cfg.type || 'bar';
                        document.getElementById('pptChartLabels').value = (cfg.labels || []).join(', ');
                        document.getElementById('pptChartValues').value = (cfg.values || []).join(', ');
                    } catch (_) {}
                }
            }
            modal.classList.remove('hidden');
        },

        confirmInsertChart() {
            const title = document.getElementById('pptChartTitle').value.trim() || 'Chart';
            const type = document.getElementById('pptChartType').value || 'bar';
            const labels = document.getElementById('pptChartLabels').value.split(',').map(x => x.trim()).filter(Boolean);
            const values = document.getElementById('pptChartValues').value.split(',').map(x => parseFloat(x.trim()) || 0);
            const cfg = { title, type, labels, values };

            const offCanvas = document.createElement('canvas');
            offCanvas.width = 520;
            offCanvas.height = 320;
            const ctx = offCanvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, offCanvas.width, offCanvas.height);

            const renderDone = () => {
                const dataUrl = offCanvas.toDataURL('image/png');
                const imgHtml = `<img src="${dataUrl}" data-chart-cfg="${xmlEsc(JSON.stringify(cfg))}" class="w-full h-full object-contain rounded border border-slate-200 bg-white pointer-events-none" alt="${xmlEsc(title)}">`;
                if (this._editingChartEl) {
                    const inner = this._editingChartEl.querySelector('.ppt-obj-inner');
                    if (inner) inner.innerHTML = imgHtml;
                    this.saveFromCanvas();
                    this.pushHistory();
                } else {
                    this.createObject({
                        type: 'chart',
                        left: 190,
                        top: 120,
                        width: 480,
                        height: 295,
                        innerHtml: imgHtml
                    });
                }
                document.getElementById('pptChartModal').classList.add('hidden');
            };

            if (typeof Chart !== 'undefined') {
                const ch = new Chart(ctx, {
                    type,
                    data: {
                        labels,
                        datasets: [{
                            label: title,
                            data: values,
                            backgroundColor: ['#c43e1c', '#2563eb', '#059669', '#d97706', '#7c3aed', '#0891b2'],
                            borderColor: '#c43e1c',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        animation: false,
                        responsive: false,
                        plugins: { title: { display: true, text: title } }
                    }
                });
                ch.update();
                setTimeout(() => {
                    renderDone();
                    ch.destroy();
                }, 40);
            } else {
                // Lightweight fallback bar renderer if offline
                ctx.fillStyle = '#0f172a';
                ctx.font = 'bold 18px sans-serif';
                ctx.fillText(title, 20, 32);
                const max = Math.max(1, ...values);
                values.forEach((v, i) => {
                    const bh = Math.round((v / max) * 200);
                    const bx = 40 + i * 110;
                    ctx.fillStyle = ['#c43e1c', '#2563eb', '#059669', '#d97706'][i % 4];
                    ctx.fillRect(bx, 270 - bh, 64, bh);
                    ctx.fillStyle = '#334155';
                    ctx.font = '12px sans-serif';
                    ctx.fillText(labels[i] || '', bx, 292);
                });
                renderDone();
            }
        },

        // ---------- Slide Master Modal ----------
        loadMasterFromLocal() {
            try {
                const raw = localStorage.getItem('officeclone_point_master');
                if (raw) this.master = Object.assign({}, this.master, JSON.parse(raw));
            } catch (_) {}
        },

        saveMasterToLocal() {
            try { localStorage.setItem('officeclone_point_master', JSON.stringify(this.master)); } catch (_) {}
        },

        openMasterModal() {
            let modal = document.getElementById('pptMasterModal');
            if (!modal) {
                modal = document.createElement('div');
                modal.id = 'pptMasterModal';
                modal.className = 'fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4';
                modal.onclick = () => modal.classList.add('hidden');
                modal.innerHTML = `
                    <div class="bg-white dark:bg-gray-900 rounded-xl max-w-md w-full p-5 shadow-2xl border border-gray-200 dark:border-gray-700" onclick="event.stopPropagation()">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-bold text-sm flex items-center gap-2"><i class="fa-solid fa-layer-group text-orange-600"></i> ${this.t('Slide Mestre Global', 'Global Slide Master')}</h3>
                            <button onclick="document.getElementById('pptMasterModal').classList.add('hidden')" class="text-gray-400">✕</button>
                        </div>
                        <div class="space-y-3 text-xs">
                            <label class="flex items-center gap-2 font-semibold">
                                <input type="checkbox" id="mstEnabled"> ${this.t('Ativar Slide Mestre em todos os slides', 'Enable Slide Master on all slides')}
                            </label>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Rodapé Padrão', 'Footer Text')}</label>
                                <input id="mstFooter" class="w-full border rounded px-2.5 py-1.5 dark:bg-gray-800 dark:border-gray-700">
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="flex-1">
                                    <label class="block font-semibold mb-1">${this.t('Cor da Barra Superior', 'Accent Bar Color')}</label>
                                    <input type="color" id="mstAccent" class="w-full h-8 rounded border cursor-pointer">
                                </div>
                                <label class="flex items-center gap-2 mt-4 font-semibold">
                                    <input type="checkbox" id="mstNum"> ${this.t('Número do Slide', 'Slide Number')}
                                </label>
                            </div>
                            <div>
                                <label class="block font-semibold mb-1">${this.t('Logo (PNG/JPG)', 'Logo (PNG/JPG)')}</label>
                                <input type="file" id="mstLogoFile" accept="image/*" class="text-xs">
                                <button type="button" onclick="PointPro.master.logoDataUrl='';document.getElementById('mstLogoPreview').textContent='Sem logo'" class="text-red-500 underline ml-2">${this.t('Remover Logo', 'Remove Logo')}</button>
                                <div id="mstLogoPreview" class="text-[11px] text-gray-500 mt-1"></div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end gap-2">
                            <button onclick="document.getElementById('pptMasterModal').classList.add('hidden')" class="px-3 py-1.5 rounded text-xs border">${this.t('Cancelar', 'Cancel')}</button>
                            <button onclick="PointPro.applyMasterSettings()" class="px-4 py-1.5 rounded text-xs font-bold bg-[#c43e1c] text-white">${this.t('Aplicar Slide Mestre', 'Apply Slide Master')}</button>
                        </div>
                    </div>`;
                document.body.appendChild(modal);

                document.getElementById('mstLogoFile').onchange = (ev) => {
                    const f = ev.target.files[0];
                    if (!f) return;
                    const r = new FileReader();
                    r.onload = (e) => {
                        this.master.logoDataUrl = e.target.result;
                        document.getElementById('mstLogoPreview').textContent = 'Logo carregado ✓';
                    };
                    r.readAsDataURL(f);
                };
            }
            document.getElementById('mstEnabled').checked = !!this.master.enabled;
            document.getElementById('mstFooter').value = this.master.footerText || '';
            document.getElementById('mstAccent').value = this.master.accentColor || '#c43e1c';
            document.getElementById('mstNum').checked = !!this.master.showSlideNumber;
            document.getElementById('mstLogoPreview').textContent = this.master.logoDataUrl ? 'Logo ativo ✓' : this.t('Nenhum logo', 'No logo');
            modal.classList.remove('hidden');
        },

        applyMasterSettings() {
            this.master.enabled = document.getElementById('mstEnabled').checked;
            this.master.footerText = document.getElementById('mstFooter').value;
            this.master.accentColor = document.getElementById('mstAccent').value;
            this.master.showSlideNumber = document.getElementById('mstNum').checked;
            this.saveMasterToLocal();
            this.refreshSlideRender();
            this.host.renderThumbnails();
            this.pushHistory();
            document.getElementById('pptMasterModal').classList.add('hidden');
            this.toast(this.t('Slide Mestre atualizado!', 'Slide Master updated!'));
        },

        // ---------- Presenter View & Step Animations ----------
        _ensurePresenterUi() {
            if (!document.getElementById('presenterOverlayDock')) {
                const dock = document.createElement('div');
                dock.id = 'presenterOverlayDock';
                dock.innerHTML = `
                    <div class="px-4 py-3 border-b border-slate-700 flex items-center justify-between">
                        <div class="font-bold text-xs text-orange-400 flex items-center gap-2"><i class="fa-solid fa-chalkboard-user"></i> ${this.t('Modo Apresentador', 'Presenter View')}</div>
                        <div class="flex items-center gap-2">
                            <span id="pptPresenterTimer" class="font-mono text-sm font-bold text-emerald-400">00:00</span>
                            <button onclick="PointPro.resetPresenterTimer()" class="text-[11px] px-1.5 py-0.5 bg-slate-800 rounded hover:bg-slate-700" title="Zerar">↺</button>
                            <button onclick="PointPro.host.stopPresentation()" class="text-[11px] px-2 py-0.5 bg-red-600 rounded text-white">✕</button>
                        </div>
                    </div>
                    <div class="p-3 border-b border-slate-800">
                        <div class="text-[11px] uppercase tracking-wider text-slate-400 mb-1.5">${this.t('Próximo Slide', 'Next Slide')}</div>
                        <div id="pptNextSlidePreview" class="w-full h-36 bg-white text-slate-900 rounded overflow-hidden border border-slate-700 relative text-[9px] p-2"></div>
                    </div>
                    <div class="p-3 border-b border-slate-800 flex items-center gap-1.5 flex-wrap">
                        <button onclick="PointPro.setDrawTool('none')" id="pptToolCursor" class="px-2 py-1 text-xs rounded bg-slate-700 text-white">🖱 ${this.t('Cursor', 'Pointer')}</button>
                        <button onclick="PointPro.setDrawTool('laser')" id="pptToolLaser" class="px-2 py-1 text-xs rounded bg-slate-800 hover:bg-slate-700 text-red-400">🔴 Laser</button>
                        <button onclick="PointPro.setDrawTool('pen')" id="pptToolPen" class="px-2 py-1 text-xs rounded bg-slate-800 hover:bg-slate-700 text-amber-300">✏️ ${this.t('Caneta', 'Pen')}</button>
                        <button onclick="PointPro.clearDrawCanvas()" class="px-2 py-1 text-xs rounded bg-slate-800 hover:bg-slate-700 text-slate-300">🧹 ${this.t('Limpar', 'Clear')}</button>
                    </div>
                    <div class="p-3 flex-1 overflow-y-auto">
                        <div class="text-[11px] uppercase tracking-wider text-slate-400 mb-1.5">${this.t('Notas do Orador', 'Speaker Notes')}</div>
                        <div id="pptPresenterNotes" class="text-xs text-slate-200 leading-relaxed whitespace-pre-wrap"></div>
                    </div>
                    <div class="p-3 border-t border-slate-800 flex items-center justify-between">
                        <button onclick="PointPro.host.prevSlide()" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 rounded text-xs font-semibold">◀ ${this.t('Anterior', 'Prev')}</button>
                        <button onclick="PointPro.host.nextSlide()" class="px-3 py-1.5 bg-[#c43e1c] hover:bg-[#a03014] rounded text-xs font-semibold">${this.t('Próximo', 'Next')} ▶</button>
                    </div>`;
                document.body.appendChild(dock);
            }
            if (!document.getElementById('pptDrawOverlay')) {
                const c = document.createElement('canvas');
                c.id = 'pptDrawOverlay';
                document.body.appendChild(c);
                let drawing = false;
                let lastPt = null;
                c.addEventListener('mousedown', (e) => {
                    if (this.presenterState.drawTool !== 'pen') return;
                    drawing = true;
                    lastPt = { x: e.clientX, y: e.clientY };
                });
                c.addEventListener('mousemove', (e) => {
                    const ctx = c.getContext('2d');
                    if (this.presenterState.drawTool === 'laser') {
                        ctx.clearRect(0, 0, c.width, c.height);
                        ctx.beginPath();
                        ctx.arc(e.clientX, e.clientY, 8, 0, Math.PI * 2);
                        ctx.fillStyle = 'rgba(239,68,68,0.85)';
                        ctx.fill();
                        ctx.shadowColor = '#ef4444';
                        ctx.shadowBlur = 14;
                    } else if (this.presenterState.drawTool === 'pen' && drawing && lastPt) {
                        ctx.strokeStyle = '#f59e0b';
                        ctx.lineWidth = 4;
                        ctx.lineCap = 'round';
                        ctx.beginPath();
                        ctx.moveTo(lastPt.x, lastPt.y);
                        ctx.lineTo(e.clientX, e.clientY);
                        ctx.stroke();
                        lastPt = { x: e.clientX, y: e.clientY };
                    }
                });
                window.addEventListener('mouseup', () => { drawing = false; });
            }
        },

        startPresenterMode(fromIdx) {
            this._ensurePresenterUi();
            this.presenterState.active = true;
            this.host.startPresentation(fromIdx, true);
            document.getElementById('presenterOverlayDock').classList.add('open');
            document.body.classList.add('presenter-dock-open');
            this.resetPresenterTimer();
            this.syncPresenterSlide();
        },

        onEnterSlideshow() {
            this._ensurePresenterUi();
            this.syncPresenterSlide();
        },

        onExitSlideshow() {
            this.presenterState.active = false;
            clearInterval(this.presenterState.timerHandle);
            const dock = document.getElementById('presenterOverlayDock');
            if (dock) dock.classList.remove('open');
            document.body.classList.remove('presenter-dock-open');
            this.setDrawTool('none');
            this.clearDrawCanvas();
        },

        syncPresenterSlide() {
            const slides = this.getSlides();
            const idx = this.host ? this.host.getCurrentIdx() : 0;
            const slide = slides[idx];
            const canvas = document.getElementById('activeSlideCanvas');
            if (slide) this.previewTransition(slide);

            // Reset step animation queue
            if (canvas) {
                const anims = Array.from(canvas.querySelectorAll('.ppt-obj[data-anim]'))
                    .sort((a, b) => parseInt(a.getAttribute('data-anim-order') || '1', 10) - parseInt(b.getAttribute('data-anim-order') || '1', 10));
                anims.forEach(el => {
                    el.classList.remove('ppt-anim-play-fadeIn', 'ppt-anim-play-flyInLeft', 'ppt-anim-play-flyInUp', 'ppt-anim-play-zoomIn', 'ppt-anim-play-bounceIn');
                    el.classList.add('ppt-anim-hidden');
                });
                this.presenterState.animQueue = anims;
                this.presenterState.animStepIdx = 0;
            }

            const notesEl = document.getElementById('pptPresenterNotes');
            if (notesEl) notesEl.textContent = (slide && slide.speakerNotes) || this.t('(Sem notas neste slide)', '(No speaker notes for this slide)');

            const nextBox = document.getElementById('pptNextSlidePreview');
            if (nextBox) {
                const nxt = slides[idx + 1];
                if (nxt) {
                    nextBox.setAttribute('style', this.host.getThemeStyles(nxt.theme));
                    nextBox.style.position = 'relative';
                    nextBox.style.fontSize = '8px';
                    nextBox.style.padding = '8px';
                    nextBox.innerHTML = nxt.html || '';
                } else {
                    nextBox.innerHTML = `<div class="h-full flex items-center justify-center text-gray-400 text-xs">${this.t('Fim da apresentação', 'End of presentation')}</div>`;
                }
            }
            this.clearDrawCanvas();
        },

        consumeAnimationStep() {
            const q = this.presenterState.animQueue || [];
            if (this.presenterState.animStepIdx < q.length) {
                const el = q[this.presenterState.animStepIdx++];
                el.classList.remove('ppt-anim-hidden');
                el.classList.add('ppt-anim-play-' + (el.getAttribute('data-anim') || 'fadeIn'));
                return true;
            }
            return false;
        },

        resetPresenterTimer() {
            clearInterval(this.presenterState.timerHandle);
            this.presenterState.timerSeconds = 0;
            const renderTimer = () => {
                const m = String(Math.floor(this.presenterState.timerSeconds / 60)).padStart(2, '0');
                const s = String(this.presenterState.timerSeconds % 60).padStart(2, '0');
                const el = document.getElementById('pptPresenterTimer');
                if (el) el.textContent = `${m}:${s}`;
            };
            renderTimer();
            this.presenterState.timerHandle = setInterval(() => {
                this.presenterState.timerSeconds += 1;
                renderTimer();
            }, 1000);
        },

        setDrawTool(tool) {
            this.presenterState.drawTool = tool;
            const c = document.getElementById('pptDrawOverlay');
            if (c) {
                c.width = window.innerWidth;
                c.height = window.innerHeight;
                c.classList.toggle('drawing-active', tool !== 'none');
                if (tool === 'none') c.getContext('2d').clearRect(0, 0, c.width, c.height);
            }
        },

        clearDrawCanvas() {
            const c = document.getElementById('pptDrawOverlay');
            if (c) c.getContext('2d').clearRect(0, 0, c.width, c.height);
        },

        // ---------- Native .PPTX OOXML Export via JSZip ----------
        async exportPptx(slidesInput, titleInput) {
            if (typeof JSZip === 'undefined') {
                throw new Error('JSZip library is required to export .pptx');
            }
            const slides = slidesInput || this.getSlides();
            const title = (titleInput || (typeof document !== 'undefined' && document.getElementById('pptTitleInput') && document.getElementById('pptTitleInput').value) || 'Presentation').trim();
            const zip = new JSZip();

            const mediaEntries = [];
            const addMedia = (dataUrl) => {
                const m = String(dataUrl || '').match(/^data:image\/(png|jpeg|jpg|webp|gif);base64,(.+)$/i);
                if (!m) return null;
                const extRaw = m[1].toLowerCase();
                const ext = extRaw === 'jpg' ? 'jpeg' : extRaw;
                const id = mediaEntries.length + 1;
                const filename = `image${id}.${ext}`;
                mediaEntries.push({ filename, ext, base64: m[2] });
                return `media/${filename}`;
            };

            const slideXmls = [];
            const noteSlideXmls = [];

            for (let i = 0; i < slides.length; i++) {
                const s = slides[i];
                const pal = THEME_PALETTES[s.theme] || THEME_PALETTES.light;
                const rels = [
                    `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/>`
                ];
                let rCounter = 2;
                let spId = 2;
                let shapesXml = '';

                // Extract DOM elements cleanly (or regex fallback in headless Node.js)
                let parsedItems = [];
                if (typeof document !== 'undefined') {
                    const hostDiv = document.createElement('div');
                    hostDiv.style.width = CANVAS_W + 'px';
                    hostDiv.style.height = CANVAS_H + 'px';
                    hostDiv.style.position = 'relative';
                    hostDiv.innerHTML = s.html || '';

                    const pptObjs = Array.from(hostDiv.querySelectorAll('.ppt-obj'));
                    if (pptObjs.length) {
                        const objList = pptObjs.map((el, k) => {
                            const left = parseFloat(el.style.left) || 48;
                            const top = parseFloat(el.style.top) || (48 + k * 70);
                            const width = parseFloat(el.style.width) || 680;
                            const height = parseFloat(el.style.height) || 80;
                            const z = parseInt(el.style.zIndex || '0', 10) || (k + 1);
                            const rotAttr = parseFloat(el.getAttribute('data-rot') || '0');
                            const trMatch = (el.style.transform || '').match(/rotate\((-?[\d.]+)deg\)/i);
                            const rot = !isNaN(rotAttr) && rotAttr !== 0 ? rotAttr : (trMatch ? parseFloat(trMatch[1]) || 0 : 0);
                            return { el, left, top, width, height, z, rot, k };
                        });
                        objList.sort((a, b) => (a.z - b.z) || (a.k - b.k));
                        parsedItems.push(...objList);
                    } else {
                        let curY = 48;
                        Array.from(hostDiv.children).forEach((el) => {
                            if (el.tagName === 'TABLE' || el.querySelector('table')) {
                                parsedItems.push({ el, left: 48, top: curY, width: 780, height: 150 });
                                curY += 165;
                            } else if (el.tagName === 'IMG' || el.querySelector('img')) {
                                parsedItems.push({ el, left: 160, top: curY, width: 420, height: 210 });
                                curY += 225;
                            } else {
                                const txt = (el.textContent || '').trim();
                                const estH = txt.length > 90 ? 110 : 62;
                                parsedItems.push({ el, left: 48, top: curY, width: 780, height: estH });
                                curY += estH + 14;
                            }
                        });
                    }
                } else {
                    const plain = String(s.html || '').replace(/<\/(div|p|li|h[1-6]|tr)>/gi, '\n').replace(/<[^>]+>/g, '').trim();
                    const lines = plain.split(/\n+/).map(x => x.trim()).filter(Boolean);
                    if (lines.length) {
                        shapesXml += this._pptxTextBoxXml(spId++, `Text${spId}`, Math.round(48 * PX_TO_EMU_X), Math.round(48 * PX_TO_EMU_Y), Math.round(780 * PX_TO_EMU_X), Math.round(360 * PX_TO_EMU_Y),
                            lines.map((line, li) => ({ text: line, size: li === 0 ? 28 : 16, bold: li === 0, color: li === 0 && s.theme === 'light' ? pal.accent : pal.text }))
                        );
                    }
                }

                // Append Master Elements into PPTX shapes
                if (this.master && this.master.enabled) {
                    const accentHex = rgbToHex6(this.master.accentColor, 'C43E1C');
                    shapesXml += this._pptxShapeXml(spId++, 'MasterBar', 'rect', 0, 0, EMU_W, Math.round(6 * PX_TO_EMU_Y), accentHex, accentHex, '');
                    if (this.master.footerText) {
                        shapesXml += this._pptxTextBoxXml(spId++, 'MasterFooter', Math.round(32 * PX_TO_EMU_X), Math.round(468 * PX_TO_EMU_Y), Math.round(700 * PX_TO_EMU_X), Math.round(22 * PX_TO_EMU_Y), [{ text: this.master.footerText, size: 10, color: pal.text }]);
                    }
                    if (this.master.showSlideNumber) {
                        shapesXml += this._pptxTextBoxXml(spId++, 'MasterNum', Math.round(760 * PX_TO_EMU_X), Math.round(468 * PX_TO_EMU_Y), Math.round(98 * PX_TO_EMU_X), Math.round(22 * PX_TO_EMU_Y), [{ text: `${i + 1} / ${slides.length}`, size: 10, bold: true, color: pal.text }]);
                    }
                    if (this.master.logoDataUrl) {
                        const relMedia = addMedia(this.master.logoDataUrl);
                        if (relMedia) {
                            const rid = `rId${rCounter++}`;
                            rels.push(`<Relationship Id="${rid}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../${relMedia}"/>`);
                            shapesXml += this._pptxPicXml(spId++, 'MasterLogo', rid, Math.round(750 * PX_TO_EMU_X), Math.round(14 * PX_TO_EMU_Y), Math.round(105 * PX_TO_EMU_X), Math.round(38 * PX_TO_EMU_Y));
                        }
                    }
                }

                parsedItems.forEach(({ el, left, top, width, height, rot = 0 }) => {
                    const x = Math.round(left * PX_TO_EMU_X);
                    const y = Math.round(top * PX_TO_EMU_Y);
                    const cx = Math.max(100000, Math.round(width * PX_TO_EMU_X));
                    const cy = Math.max(80000, Math.round(height * PX_TO_EMU_Y));

                    const objType = el.getAttribute('data-obj-type');
                    const img = el.tagName === 'IMG' ? el : el.querySelector('img');
                    const tbl = el.tagName === 'TABLE' ? el : el.querySelector('table');

                    if (img && img.src && (objType === 'image' || objType === 'chart' || !objType)) {
                        const relMedia = addMedia(img.src);
                        if (relMedia) {
                            const rid = `rId${rCounter++}`;
                            rels.push(`<Relationship Id="${rid}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../${relMedia}"/>`);
                            let px = x, py = y, pcx = cx, pcy = cy;
                            if (img.naturalWidth > 0 && img.naturalHeight > 0 && cx > 0 && cy > 0) {
                                const boxRatio = cx / cy;
                                const imgRatio = img.naturalWidth / img.naturalHeight;
                                if (imgRatio > boxRatio) {
                                    const fittedH = Math.round(cx / imgRatio);
                                    py += Math.round((cy - fittedH) / 2);
                                    pcy = Math.max(40000, fittedH);
                                } else {
                                    const fittedW = Math.round(cy * imgRatio);
                                    px += Math.round((cx - fittedW) / 2);
                                    pcx = Math.max(40000, fittedW);
                                }
                            }
                            shapesXml += this._pptxPicXml(spId++, `Pic${spId}`, rid, px, py, pcx, pcy, rot);
                        }
                        return;
                    }

                    if (tbl) {
                        shapesXml += this._pptxTableXml(spId++, `Table${spId}`, x, y, cx, cy, tbl);
                        return;
                    }

                    if (objType === 'shape') {
                        const shapeId = el.getAttribute('data-shape') || 'rect';
                        const def = SHAPE_DEFS.find(d => d.id === shapeId) || SHAPE_DEFS[0];
                        const fillHex = shapeId === 'line' ? '' : rgbToHex6(el.getAttribute('data-fill'), '2563EB');
                        const strokeHex = rgbToHex6(el.getAttribute('data-stroke'), '1D4ED8');
                        const lbl = (el.querySelector('.ppt-shape-label') && el.querySelector('.ppt-shape-label').innerText) || '';
                        shapesXml += this._pptxShapeXml(spId++, `Shape${spId}`, def.prst, x, y, cx, cy, fillHex, strokeHex, lbl, rot, shapeId);
                        return;
                    }

                    // Default TextBox / legacy block with inline run formatting
                    const paragraphs = [];
                    const lis = el.querySelectorAll('li');
                    if (lis.length) {
                        lis.forEach(li => {
                            const tx = li.textContent.trim();
                            if (tx) paragraphs.push({ text: '• ' + tx, size: 16, color: pal.text });
                        });
                    } else {
                        const blocks = el.querySelectorAll('p, h1, h2, h3, h4, div');
                        if (blocks.length) {
                            blocks.forEach(blk => {
                                if (blk.querySelector('p, div')) return;
                                const tx = (blk.textContent || '').trim();
                                if (!tx) return;
                                const isBold = blk.tagName.startsWith('H') || blk.style.fontWeight === 'bold' || parseInt(blk.style.fontWeight || '0', 10) >= 600 || blk.classList.contains('font-extrabold') || blk.classList.contains('font-bold');
                                const isItalic = blk.style.fontStyle === 'italic';
                                const pxSize = parseFloat(blk.style.fontSize || '0') || (blk.classList.contains('text-4xl') ? 32 : (blk.classList.contains('text-3xl') ? 28 : 16));
                                const clr = blk.style.color ? rgbToHex6(blk.style.color, pal.text) : (isBold && pxSize >= 24 && s.theme === 'light' ? pal.accent : pal.text);
                                paragraphs.push({ text: tx, size: Math.round(pxSize * 0.75) || 16, bold: isBold, italic: isItalic, color: clr });
                            });
                        }
                        if (!paragraphs.length) {
                            const raw = (el.textContent || '').trim();
                            if (raw) {
                                const isBig = el.innerHTML.includes('text-4xl') || el.innerHTML.includes('text-3xl') || el.innerHTML.includes('font-extrabold');
                                raw.split(/\n+/).forEach(line => {
                                    if (line.trim()) {
                                        paragraphs.push({
                                            text: line.trim(),
                                            size: isBig ? 28 : 16,
                                            bold: isBig,
                                            color: isBig && s.theme === 'light' ? pal.accent : pal.text
                                        });
                                    }
                                });
                            }
                        }
                    }
                    if (paragraphs.length) {
                        shapesXml += this._pptxTextBoxXml(spId++, `Text${spId}`, x, y, cx, cy, paragraphs, rot);
                    }
                });

                // Notes
                if (s.speakerNotes && s.speakerNotes.trim()) {
                    const nNum = noteSlideXmls.length + 1;
                    const nid = `rId${rCounter++}`;
                    rels.push(`<Relationship Id="${nid}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/notesSlide" Target="../notesSlides/notesSlide${nNum}.xml"/>`);
                    noteSlideXmls.push({
                        num: nNum,
                        slideNum: i + 1,
                        text: s.speakerNotes.trim()
                    });
                }

                const trMap = {
                    fade: '<p:transition spd="med"><p:fade/></p:transition>',
                    push: '<p:transition spd="med"><p:push dir="l"/></p:transition>',
                    wipe: '<p:transition spd="med"><p:wipe dir="r"/></p:transition>',
                    zoom: '<p:transition spd="med"><p:zoom/></p:transition>'
                };
                const transitionXml = (s.transition && trMap[s.transition]) ? trMap[s.transition] : '';

                const slideXml = `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld>
    <p:bg><p:bgPr><a:solidFill><a:srgbClr val="${pal.bg}"/></a:solidFill><a:effectLst/></p:bgPr></p:bg>
    <p:spTree>
      <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
      <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>
      ${shapesXml}
    </p:spTree>
  </p:cSld>
  <p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr>
  ${transitionXml}
</p:sld>`;
                slideXmls.push({ num: i + 1, xml: slideXml, rels });
            }

            // Write media files into ppt/media/ matching slide rels (../media/imageN.ext)
            mediaEntries.forEach(m => {
                zip.file(`ppt/media/${m.filename}`, m.base64, { base64: true });
            });

            // Write slides & slide rels
            const sldIdList = [];
            const presRels = [
                `<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="slideMasters/slideMaster1.xml"/>`,
                `<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="theme/theme1.xml"/>`
            ];
            let presRelIdx = 3;
            const ctOverrides = [
                `<Override PartName="/ppt/presentation.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/>`,
                `<Override PartName="/ppt/slideMasters/slideMaster1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideMaster+xml"/>`,
                `<Override PartName="/ppt/slideLayouts/slideLayout1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slideLayout+xml"/>`,
                `<Override PartName="/ppt/theme/theme1.xml" ContentType="application/vnd.openxmlformats-officedocument.theme+xml"/>`,
                `<Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>`
            ];

            slideXmls.forEach((sObj, idx) => {
                zip.file(`ppt/slides/slide${sObj.num}.xml`, sObj.xml);
                zip.file(`ppt/slides/_rels/slide${sObj.num}.xml.rels`,
                    `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>\n<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">${sObj.rels.join('')}</Relationships>`
                );
                const rid = `rId${presRelIdx++}`;
                presRels.push(`<Relationship Id="${rid}" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="slides/slide${sObj.num}.xml"/>`);
                sldIdList.push(`<p:sldId id="${256 + idx}" r:id="${rid}"/>`);
                ctOverrides.push(`<Override PartName="/ppt/slides/slide${sObj.num}.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>`);
            });

            noteSlideXmls.forEach(nObj => {
                zip.file(`ppt/notesSlides/notesSlide${nObj.num}.xml`,
                    `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:notes xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld><p:spTree>
    <p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>
    <p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr>
    <p:sp><p:nvSpPr><p:cNvPr id="2" name="Notes"/><p:cNvSpPr><a:spLocks noGrp="1"/></p:cNvSpPr><p:nvPr><p:ph type="body" idx="1"/></p:nvPr></p:nvSpPr>
      <p:spPr/><p:txBody><a:bodyPr/><a:lstStyle/><a:p><a:r><a:t>${xmlEsc(nObj.text)}</a:t></a:r></a:p></p:txBody>
    </p:sp>
  </p:spTree></p:cSld>
</p:notes>`
                );
                zip.file(`ppt/notesSlides/_rels/notesSlide${nObj.num}.xml.rels`,
                    `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>\n<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="../slides/slide${nObj.slideNum}.xml"/></Relationships>`
                );
                ctOverrides.push(`<Override PartName="/ppt/notesSlides/notesSlide${nObj.num}.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.notesSlide+xml"/>`);
            });

            // Package root files
            zip.file('[Content_Types].xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Default Extension="png" ContentType="image/png"/>
  <Default Extension="jpeg" ContentType="image/jpeg"/>
  <Default Extension="webp" ContentType="image/webp"/>
  <Default Extension="gif" ContentType="image/gif"/>
  ${ctOverrides.join('\n  ')}
</Types>`);

            zip.file('_rels/.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="ppt/presentation.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/>
</Relationships>`);

            zip.file('docProps/core.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/">
  <dc:title>${xmlEsc(title)}</dc:title>
  <dc:creator>OfficeClone PointClone Pro</dc:creator>
</cp:coreProperties>`);

            zip.file('ppt/presentation.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:sldMasterIdLst><p:sldMasterId id="2147483648" r:id="rId1"/></p:sldMasterIdLst>
  <p:sldIdLst>${sldIdList.join('')}</p:sldIdLst>
  <p:sldSz cx="${EMU_W}" cy="${EMU_H}" type="screen16x9"/>
  <p:notesSz cx="6858000" cy="9144000"/>
</p:presentation>`);

            zip.file('ppt/_rels/presentation.xml.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>\n<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">${presRels.join('')}</Relationships>`);

            zip.file('ppt/slideMasters/slideMaster1.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sldMaster xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">
  <p:cSld><p:bg><p:bgRef idx="1001"><a:schemeClr val="bg1"/></p:bgRef></p:bg><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr></p:spTree></p:cSld>
  <p:clrMap bg1="lt1" tx1="dk1" bg2="lt2" tx2="dk2" accent1="accent1" accent2="accent2" accent3="accent3" accent4="accent4" accent5="accent5" accent6="accent6" hlink="hlink" folHlink="folHlink"/>
  <p:sldLayoutIdLst><p:sldLayoutId id="2147483649" r:id="rId1"/></p:sldLayoutIdLst>
</p:sldMaster>`);

            zip.file('ppt/slideMasters/_rels/slideMaster1.xml.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideLayout" Target="../slideLayouts/slideLayout1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/theme" Target="../theme/theme1.xml"/>
</Relationships>`);

            zip.file('ppt/slideLayouts/slideLayout1.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<p:sldLayout xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" type="blank" preserve="1">
  <p:cSld name="Blank"><p:spTree><p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr><p:grpSpPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/><a:chOff x="0" y="0"/><a:chExt cx="0" cy="0"/></a:xfrm></p:grpSpPr></p:spTree></p:cSld>
  <p:clrMapOvr><a:masterClrMapping/></p:clrMapOvr>
</p:sldLayout>`);

            zip.file('ppt/slideLayouts/_rels/slideLayout1.xml.rels', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slideMaster" Target="../slideMasters/slideMaster1.xml"/>
</Relationships>`);

            zip.file('ppt/theme/theme1.xml', `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<a:theme xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" name="OfficeClone Theme">
  <a:themeElements>
    <a:clrScheme name="OfficeClone"><a:dk1><a:sysClr val="windowText" lastClr="000000"/></a:dk1><a:lt1><a:sysClr val="window" lastClr="FFFFFF"/></a:lt1><a:dk2><a:srgbClr val="1E293B"/></a:dk2><a:lt2><a:srgbClr val="F8FAFC"/></a:lt2><a:accent1><a:srgbClr val="C43E1C"/></a:accent1><a:accent2><a:srgbClr val="2563EB"/></a:accent2><a:accent3><a:srgbClr val="059669"/></a:accent3><a:accent4><a:srgbClr val="D97706"/></a:accent4><a:accent5><a:srgbClr val="7C3AED"/></a:accent5><a:accent6><a:srgbClr val="0891B2"/></a:accent6><a:hlink><a:srgbClr val="2563EB"/></a:hlink><a:folHlink><a:srgbClr val="7C3AED"/></a:folHlink></a:clrScheme>
    <a:fontScheme name="Office"><a:majorFont><a:latin typeface="Segoe UI"/><a:ea typeface=""/><a:cs typeface=""/></a:majorFont><a:minorFont><a:latin typeface="Segoe UI"/><a:ea typeface=""/><a:cs typeface=""/></a:minorFont></a:fontScheme>
    <a:fmtScheme name="Office"><a:fillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:fillStyleLst><a:lnStyleLst><a:ln w="9525"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="19050"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln><a:ln w="25400"><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:ln></a:lnStyleLst><a:effectStyleLst><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle><a:effectStyle><a:effectLst/></a:effectStyle></a:effectStyleLst><a:bgFillStyleLst><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill><a:solidFill><a:schemeClr val="phClr"/></a:solidFill></a:bgFillStyleLst></a:fmtScheme>
  </a:themeElements>
</a:theme>`);

            const blob = await zip.generateAsync({ type: 'blob', mimeType: 'application/vnd.openxmlformats-officedocument.presentationml.presentation' });
            if (typeof document !== 'undefined' && !slidesInput) {
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `${title}.pptx`;
                a.click();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                this.toast(`✅ ${this.t('Apresentação exportada:', 'Presentation exported:')} ${title}.pptx`);
            }
            return blob;
        },

        _pptxTextBoxXml(id, name, x, y, cx, cy, paragraphs, rot = 0) {
            const rotAttr = rot ? ` rot="${Math.round(rot * 60000)}"` : '';
            const pXml = paragraphs.map(p => `
      <a:p><a:r><a:rPr lang="pt-BR" sz="${Math.round((p.size || 16) * 100)}" b="${p.bold ? 1 : 0}" i="${p.italic ? 1 : 0}"><a:solidFill><a:srgbClr val="${p.color || '0F172A'}"/></a:solidFill></a:rPr><a:t>${xmlEsc(p.text)}</a:t></a:r></a:p>`).join('');
            return `<p:sp>
  <p:nvSpPr><p:cNvPr id="${id}" name="${xmlEsc(name)}"/><p:cNvSpPr txBox="1"/><p:nvPr/></p:nvSpPr>
  <p:spPr><a:xfrm${rotAttr}><a:off x="${x}" y="${y}"/><a:ext cx="${cx}" cy="${cy}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom><a:noFill/></p:spPr>
  <p:txBody><a:bodyPr wrap="square" rtlCol="0"/><a:lstStyle/>${pXml}</p:txBody>
</p:sp>`;
        },

        _pptxShapeXml(id, name, prst, x, y, cx, cy, fillHex, strokeHex, text, rot = 0, shapeId = '') {
            const rotAttr = rot ? ` rot="${Math.round(rot * 60000)}"` : '';
            const fillXml = fillHex ? `<a:solidFill><a:srgbClr val="${fillHex}"/></a:solidFill>` : '<a:noFill/>';
            let textHex = 'FFFFFF';
            if (fillHex && /^[0-9A-Fa-f]{6}$/.test(fillHex)) {
                const r = parseInt(fillHex.slice(0, 2), 16);
                const g = parseInt(fillHex.slice(2, 4), 16);
                const b = parseInt(fillHex.slice(4, 6), 16);
                const lum = (0.299 * r + 0.587 * g + 0.114 * b);
                if (lum > 170) textHex = '0F172A';
            }
            const tailEnd = (prst === 'line' && /arrow/i.test(shapeId)) ? '<a:tailEnd type="triangle" w="med" len="med"/>' : '';
            const txXml = text ? `<a:p><a:pPr algn="ctr"/><a:r><a:rPr lang="pt-BR" sz="1400"><a:solidFill><a:srgbClr val="${textHex}"/></a:solidFill></a:rPr><a:t>${xmlEsc(text)}</a:t></a:r></a:p>` : '<a:p/>';
            return `<p:sp>
  <p:nvSpPr><p:cNvPr id="${id}" name="${xmlEsc(name)}"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>
  <p:spPr><a:xfrm${rotAttr}><a:off x="${x}" y="${y}"/><a:ext cx="${cx}" cy="${cy}"/></a:xfrm><a:prstGeom prst="${xmlEsc(prst)}"><a:avLst/></a:prstGeom>${fillXml}<a:ln w="19050"><a:solidFill><a:srgbClr val="${strokeHex || '334155'}"/></a:solidFill>${tailEnd}</a:ln></p:spPr>
  ${prst === 'line' ? '' : `<p:txBody><a:bodyPr anchor="ctr"/><a:lstStyle/>${txXml}</p:txBody>`}
</p:sp>`;
        },

        _pptxPicXml(id, name, rId, x, y, cx, cy, rot = 0) {
            const rotAttr = rot ? ` rot="${Math.round(rot * 60000)}"` : '';
            return `<p:pic>
  <p:nvPicPr><p:cNvPr id="${id}" name="${xmlEsc(name)}"/><p:cNvPicPr><a:picLocks noChangeAspect="1"/></p:cNvPicPr><p:nvPr/></p:nvPicPr>
  <p:blipFill><a:blip r:embed="${rId}"/><a:stretch><a:fillRect/></a:stretch></p:blipFill>
  <p:spPr><a:xfrm${rotAttr}><a:off x="${x}" y="${y}"/><a:ext cx="${cx}" cy="${cy}"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></p:spPr>
</p:pic>`;
        },

        _pptxTableXml(id, name, x, y, cx, cy, tableEl) {
            const rows = Array.from(tableEl.querySelectorAll('tr'));
            const colCount = Math.max(1, ...(rows.map(r => r.children.length)));
            const colW = Math.round(cx / colCount);
            const rowH = Math.round(cy / Math.max(1, rows.length));
            const gridCols = Array.from({ length: colCount }, () => `<a:gridCol w="${colW}"/>`).join('');
            const trsXml = rows.map((tr, rIdx) => {
                const cells = Array.from(tr.children).map(cell => `
      <a:tc><a:txBody><a:bodyPr/><a:lstStyle/><a:p><a:r><a:rPr lang="pt-BR" sz="1200" b="${rIdx === 0 ? 1 : 0}"/><a:t>${xmlEsc((cell.textContent || '').trim())}</a:t></a:r></a:p></a:txBody><a:tcPr>${rIdx === 0 ? '<a:solidFill><a:srgbClr val="F1F5F9"/></a:solidFill>' : ''}</a:tcPr></a:tc>`).join('');
                return `<a:tr h="${rowH}">${cells}</a:tr>`;
            }).join('');
            return `<p:graphicFrame>
  <p:nvGraphicFramePr><p:cNvPr id="${id}" name="${xmlEsc(name)}"/><p:cNvGraphicFramePr><a:graphicFrameLocks noGrp="1"/></p:cNvGraphicFramePr><p:nvPr/></p:nvGraphicFramePr>
  <p:xfrm><a:off x="${x}" y="${y}"/><a:ext cx="${cx}" cy="${cy}"/></p:xfrm>
  <a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/table"><a:tbl><a:tblPr firstRow="1" bandRow="1"/><a:tblGrid>${gridCols}</a:tblGrid>${trsXml}</a:tbl></a:graphicData></a:graphic>
</p:graphicFrame>`;
        },

        // ---------- Persistence & OfficeCloud ----------
        saveFromCanvas(skipHistory = false) {
            const canvas = document.getElementById('activeSlideCanvas');
            const slide = this.getCurrentSlide();
            if (!canvas || !slide) return;
            slide.html = this.cleanCanvasHtml(canvas);
            if (this.host) {
                this.host.renderThumbnails();
                this.host.savePresentation(true);
            }
            if (!skipHistory) this.pushHistory();
        },

        getPayload() {
            const titleEl = document.getElementById('pptTitleInput');
            return {
                title: (titleEl && titleEl.value.trim()) || 'Apresentação',
                slides: this.getSlides(),
                master: this.master
            };
        },

        loadPayload(payload, docId = null) {
            if (!payload || !Array.isArray(payload.slides)) return;
            if (docId) this.cloudDocId = docId;
            if (payload.master) {
                this.master = Object.assign({}, this.master, payload.master);
                this.saveMasterToLocal();
            }
            const titleEl = document.getElementById('pptTitleInput');
            if (titleEl && payload.title) {
                titleEl.value = payload.title;
                document.title = `${payload.title} - PointClone`;
            }
            this.host.setSlides(payload.slides);
            this.host.setCurrentIdx(0);
            this.host.selectSlide(0);
            this.host.renderThumbnails();
            this.host.savePresentation(true);
            this.pushHistory();
        },

        async quickSaveToCloud() {
            if (!global.OfficeCloud) return;
            const titleEl = document.getElementById('pptTitleInput');
            const title = (titleEl && titleEl.value.trim()) || 'Apresentação';
            try {
                const res = await global.OfficeCloud.quickSave('point', title, this.getPayload(), this.cloudDocId);
                if (res && res.id) this.cloudDocId = res.id;
                this.toast('☁️ ' + this.t('Salvo na nuvem OfficeCloud!', 'Saved to OfficeCloud!'));
            } catch (err) {
                this.toast('❌ ' + err.message);
            }
        },

        openCloudManager() {
            if (!global.OfficeCloud) return;
            global.OfficeCloud.openManagerModal({
                appType: 'point',
                getCurrentTitle: () => (document.getElementById('pptTitleInput') && document.getElementById('pptTitleInput').value) || 'Apresentação',
                getCurrentData: () => this.getPayload(),
                onSaveComplete: (doc) => { if (doc && doc.id) this.cloudDocId = doc.id; },
                onOpenDoc: (doc) => {
                    this.cloudDocId = doc.id;
                    this.loadPayload(doc.data, doc.id);
                    if (doc.title && document.getElementById('pptTitleInput')) {
                        document.getElementById('pptTitleInput').value = doc.title;
                    }
                }
            });
        },

        bindGlobalShortcuts() {
            document.addEventListener('keydown', (e) => {
                const tag = (e.target && e.target.tagName || '').toLowerCase();
                const inText = tag === 'input' || tag === 'textarea' || (e.target && e.target.isContentEditable);

                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z' && !e.shiftKey && !inText) {
                    e.preventDefault();
                    this.undo();
                    return;
                }
                if ((e.ctrlKey || e.metaKey) && (e.key.toLowerCase() === 'y' || (e.shiftKey && e.key.toLowerCase() === 'z')) && !inText) {
                    e.preventDefault();
                    this.redo();
                    return;
                }
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'g' && !inText) {
                    e.preventDefault();
                    this.toggleGroupSelected();
                    return;
                }
                if ((e.key === 'Delete' || e.key === 'Backspace') && !inText && this.selectedIds.size) {
                    e.preventDefault();
                    this.deleteSelectedObjects();
                }
            });
        },

        toast(msg) {
            if (this.host && this.host.showPointToast) {
                this.host.showPointToast(msg);
            }
        }
    };

    if (typeof module !== 'undefined' && module.exports) module.exports = PointPro;
    global.PointPro = PointPro;
})(typeof window !== 'undefined' ? window : globalThis);
