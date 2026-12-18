/**
 * OfficeClone Suite — Unified Cloud Storage Client SDK (OfficeCloud)
 * Connects Hub and all apps to /app/office/api/documents.php
 */
(function (global) {
    'use strict';

    const GUEST_KEY = 'officeclone_guest_id';
    const SUBAPP_DIRS = new Set(['word', 'excel', 'point', 'project', 'freepdf', 'keepai', 'visio', 'forms', 'access']);

    function detectApiUrl() {
        try {
            const parts = (global.location?.pathname || '').split('/').filter(Boolean);
            const last = parts[parts.length - 1] || '';
            const prev = parts[parts.length - 2] || '';
            const folder = last.includes('.') ? prev : last;
            if (SUBAPP_DIRS.has(folder)) {
                return '../api/documents.php';
            }
            if (parts.includes('office')) {
                const idx = parts.indexOf('office');
                return '/' + parts.slice(0, idx + 1).join('/') + '/api/documents.php';
            }
        } catch (_) {}
        return 'api/documents.php';
    }

    function getGuestId() {
        let id = '';
        try {
            id = global.localStorage.getItem(GUEST_KEY) || '';
            if (!id) {
                id = 'g_' + Math.random().toString(36).slice(2, 10) + Date.now().toString(36);
                global.localStorage.setItem(GUEST_KEY, id);
            }
        } catch (_) {
            id = 'g_ephemeral_' + Date.now().toString(36);
        }
        return id;
    }

    function getAuthHeaders(extra = {}) {
        const headers = {
            'Content-Type': 'application/json',
            'X-Office-Guest': getGuestId(),
            ...extra
        };
        try {
            const token = global.localStorage.getItem('user_token') || global.localStorage.getItem('keepai_token') || '';
            if (token) headers['Authorization'] = 'Bearer ' + token;
        } catch (_) {}
        return headers;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatBytes(bytes) {
        const b = Number(bytes) || 0;
        if (b < 1024) return b + ' B';
        if (b < 1024 * 1024) return (b / 1024).toFixed(1) + ' KB';
        return (b / (1024 * 1024)).toFixed(2) + ' MB';
    }

    const APP_META = {
        word:    { label: 'WordClone',    icon: 'fa-file-word',       badge: 'bg-blue-500/15 text-blue-400 border-blue-500/30',       url: 'word/index.php' },
        excel:   { label: 'ExcelClone',   icon: 'fa-file-excel',      badge: 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30', url: 'excel/index.php' },
        point:   { label: 'PointClone',   icon: 'fa-file-powerpoint', badge: 'bg-orange-500/15 text-orange-400 border-orange-500/30',  url: 'point/index.php' },
        project: { label: 'ProjectClone', icon: 'fa-chart-gantt',     badge: 'bg-purple-500/15 text-purple-400 border-purple-500/30',  url: 'project/index.php' },
        freepdf: { label: 'FreePdf',      icon: 'fa-file-pdf',        badge: 'bg-rose-500/15 text-rose-400 border-rose-500/30',        url: 'freepdf/index.php' },
        keepai:  { label: 'KeepAi',       icon: 'fa-lightbulb',       badge: 'bg-amber-500/15 text-amber-400 border-amber-500/30',     url: 'keepai/index.php' },
        visio:   { label: 'VisioClone',   icon: 'fa-diagram-project', badge: 'bg-cyan-500/15 text-cyan-400 border-cyan-500/30',        url: 'visio/index.php' },
        forms:   { label: 'FormsClone',   icon: 'fa-list-check',      badge: 'bg-teal-500/15 text-teal-400 border-teal-500/30',        url: 'forms/index.php' },
        access:  { label: 'AccessClone',  icon: 'fa-database',        badge: 'bg-fuchsia-500/15 text-fuchsia-400 border-fuchsia-500/30', url: 'access/index.php' }
    };

    const OfficeCloud = {
        APP_META,
        currentDocId: null,

        get apiUrl() {
            return detectApiUrl();
        },

        getGuestId,

        getDocIdFromUrl() {
            try {
                const params = new URLSearchParams(global.location.search || '');
                return params.get('doc') || '';
            } catch (_) {
                return '';
            }
        },

        setDocIdInUrl(id) {
            this.currentDocId = id || null;
            try {
                const url = new URL(global.location.href);
                if (id) url.searchParams.set('doc', id);
                else url.searchParams.delete('doc');
                global.history.replaceState({}, '', url.toString());
            } catch (_) {}
        },

        async _request(method, action, params = {}, body = null) {
            const url = new URL(this.apiUrl, global.location.href);
            url.searchParams.set('action', action);
            for (const [k, v] of Object.entries(params || {})) {
                if (v !== undefined && v !== null && v !== '') url.searchParams.set(k, String(v));
            }
            const opts = {
                method,
                headers: getAuthHeaders()
            };
            if (body !== null && method === 'POST') {
                opts.body = JSON.stringify(body);
            }
            const res = await fetch(url.toString(), opts);
            let data = null;
            try {
                data = await res.json();
            } catch (_) {
                throw new Error('HTTP ' + res.status);
            }
            if (!res.ok || !data || !data.success) {
                throw new Error((data && data.error) || ('HTTP ' + res.status));
            }
            return data;
        },

        async list(app = '', q = '') {
            return this._request('GET', 'list', { app, q });
        },

        async get(id) {
            const res = await this._request('GET', 'get', { id });
            if (res.document && res.document.payload !== undefined && res.document.data === undefined) {
                try {
                    res.document.data = typeof res.document.payload === 'string'
                        ? JSON.parse(res.document.payload)
                        : res.document.payload;
                } catch (_) {
                    res.document.data = res.document.payload;
                }
            }
            return res;
        },

        async create(appType, { title = '', payload = '', meta = {} } = {}) {
            const res = await this._request('POST', 'create', {}, {
                app_type: appType,
                title,
                payload: typeof payload === 'string' ? payload : JSON.stringify(payload),
                meta,
                force_new: true
            });
            if (res.doc && res.doc.id) {
                this.setDocIdInUrl(res.doc.id);
            }
            return res;
        },

        async update(appType, { id = null, title = '', payload = '', meta = {} } = {}) {
            const docId = id || this.currentDocId || '';
            if (!docId) {
                return this.create(appType, { title, payload, meta });
            }
            const res = await this._request('POST', 'update', {}, {
                id: docId,
                app_type: appType,
                title,
                payload: typeof payload === 'string' ? payload : JSON.stringify(payload),
                meta
            });
            if (res.doc && res.doc.id) {
                this.setDocIdInUrl(res.doc.id);
            }
            return res;
        },

        async save(appType, { id = null, title = '', payload = '', meta = {}, forceNew = false } = {}) {
            if (forceNew === true || id === '') {
                return this.create(appType, { title, payload, meta });
            }
            const docId = id || this.currentDocId || '';
            if (!docId) {
                return this.create(appType, { title, payload, meta });
            }
            return this.update(appType, { id: docId, title, payload, meta });
        },

        async rename(id, title) {
            return this._request('POST', 'rename', {}, { id, title });
        },

        async duplicate(id) {
            return this._request('POST', 'duplicate', {}, { id });
        },

        async remove(id) {
            const res = await this._request('POST', 'delete', {}, { id });
            if (id && id === this.currentDocId) {
                this.setDocIdInUrl('');
            }
            return res;
        },

        async claimGuestIfLoggedIn() {
            let hasToken = false;
            try {
                hasToken = !!(global.localStorage.getItem('user_token') || global.localStorage.getItem('keepai_token'));
            } catch (_) {}
            if (!hasToken) return { success: false, migrated: 0 };
            try {
                return await this._request('POST', 'claim_guest', {}, { guest_id: getGuestId() });
            } catch (_) {
                return { success: false, migrated: 0 };
            }
        },

        async autoLoadFromUrl(appOrCb, maybeCb) {
            const onLoadDoc = typeof appOrCb === 'function' ? appOrCb : maybeCb;
            const docId = this.getDocIdFromUrl();
            if (!docId || typeof onLoadDoc !== 'function') return null;
            try {
                const { document: doc } = await this.get(docId);
                if (doc) {
                    this.currentDocId = doc.id;
                    await onLoadDoc(doc);
                    return doc;
                }
            } catch (err) {
                console.warn('[OfficeCloud] autoLoad failed:', err.message || err);
            }
            return null;
        },

        async quickSave(appType, arg2, arg3, arg4, lang = 'pt') {
            if (typeof arg2 === 'function') {
                const current = arg2();
                const isEn = (arg3 || lang) === 'en';
                const res = await this.save(appType, current);
                return { id: res.doc?.id, doc: res.doc, res, message: isEn ? `Saved to OfficeCloud: "${res.doc.title}"` : `Salvo no OfficeCloud: "${res.doc.title}"` };
            }
            const res = await this.save(appType, { id: arg4 || null, title: String(arg2 || 'Documento'), payload: arg3 });
            return { id: res.doc?.id, doc: res.doc, res };
        },

        openManagerModal(opts = {}) {
            const { onLoadDoc, onOpenDoc, onSaveComplete, lang = (localStorage.getItem('officeclone_lang') || localStorage.getItem('office_lang') || localStorage.getItem('4u_lang') || 'pt') } = opts;
            const app = opts.app || opts.appType || '';
            const getCurrentDoc = typeof opts.getCurrentDoc === 'function'
                ? opts.getCurrentDoc
                : () => ({
                    title: typeof opts.getCurrentTitle === 'function' ? opts.getCurrentTitle() : 'Documento',
                    payload: typeof opts.getCurrentData === 'function' ? opts.getCurrentData() : ''
                });
            const isEn = lang === 'en';
            const existing = document.getElementById('officeCloudManagerModal');
            if (existing) existing.remove();

            const modal = document.createElement('div');
            modal.id = 'officeCloudManagerModal';
            modal.style.cssText = 'position:fixed;inset:0;z-index:9999;background:rgba(2,6,23,0.78);backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:center;padding:16px;font-family:system-ui,-apple-system,sans-serif;';

            const curDoc = typeof getCurrentDoc === 'function' ? getCurrentDoc() : { title: 'Documento', payload: '' };
            const appInfo = APP_META[app] || { label: app || 'OfficeCloud' };

            modal.innerHTML = `
                <div style="background:#0f172a;color:#e2e8f0;border:1px solid #334155;border-radius:16px;width:100%;max-width:680px;max-height:88vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.65);">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #1e293b;background:#0b1120;">
                        <div>
                            <div style="font-size:16px;font-weight:800;color:#fff;">☁️ OfficeCloud — ${escapeHtml(appInfo.label)}</div>
                            <div style="font-size:12px;color:#94a3b8;margin-top:2px;">${isEn ? 'Save, sync and reopen documents across devices' : 'Salve, sincronize e reabra documentos em qualquer dispositivo'}</div>
                        </div>
                        <button type="button" id="ocCloseBtn" style="background:#1e293b;border:1px solid #334155;color:#cbd5e1;width:32px;height:32px;border-radius:8px;cursor:pointer;font-size:16px;">✕</button>
                    </div>
                    <div style="padding:14px 20px;border-bottom:1px solid #1e293b;display:flex;gap:8px;flex-wrap:wrap;align-items:center;background:#0f172a;">
                        <input id="ocTitleInput" type="text" value="${escapeHtml(curDoc.title || '')}" placeholder="${isEn ? 'Document title...' : 'Título do documento...'}" style="flex:1;min-width:180px;background:#1e293b;border:1px solid #334155;color:#fff;padding:8px 12px;border-radius:8px;font-size:13px;outline:none;">
                        <button id="ocSaveCurrentBtn" type="button" style="background:#2563eb;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-weight:700;font-size:12px;cursor:pointer;">💾 ${isEn ? 'Save / Update' : 'Salvar / Atualizar'}</button>
                        <button id="ocSaveNewBtn" type="button" style="background:#0f766e;color:#fff;border:none;padding:8px 14px;border-radius:8px;font-weight:700;font-size:12px;cursor:pointer;">＋ ${isEn ? 'Save Copy' : 'Salvar Novo'}</button>
                    </div>
                    <div style="padding:10px 20px;display:flex;gap:8px;align-items:center;border-bottom:1px solid #1e293b;">
                        <input id="ocSearchInput" type="text" placeholder="${isEn ? 'Search saved documents...' : 'Buscar documentos salvos...'}" style="flex:1;background:#0b1120;border:1px solid #334155;color:#e2e8f0;padding:7px 11px;border-radius:8px;font-size:12px;outline:none;">
                        <span id="ocStatusMsg" style="font-size:11px;color:#38bdf8;"></span>
                    </div>
                    <div id="ocListContainer" style="padding:12px 20px;overflow-y:auto;flex:1;min-height:220px;display:flex;flex-direction:column;gap:8px;">
                        <div style="color:#94a3b8;font-size:13px;padding:24px;text-align:center;">${isEn ? 'Loading cloud documents...' : 'Carregando documentos na nuvem...'}</div>
                    </div>
                </div>
            `;

            document.body.appendChild(modal);

            const close = () => modal.remove();
            modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
            modal.querySelector('#ocCloseBtn').onclick = close;

            const statusEl = modal.querySelector('#ocStatusMsg');
            const listEl = modal.querySelector('#ocListContainer');
            const titleEl = modal.querySelector('#ocTitleInput');
            const searchEl = modal.querySelector('#ocSearchInput');

            const refreshList = async () => {
                try {
                    const data = await this.list(app, searchEl.value.trim());
                    const docs = data.documents || [];
                    if (!docs.length) {
                        listEl.innerHTML = `<div style="color:#64748b;font-size:13px;padding:30px;text-align:center;border:1px dashed #334155;border-radius:12px;">${isEn ? 'No saved cloud documents for this app yet.' : 'Nenhum documento salvo na nuvem para este app ainda.'}</div>`;
                        return;
                    }
                    listEl.innerHTML = docs.map(d => {
                        const isCur = d.id === this.currentDocId;
                        return `
                            <div data-doc-id="${escapeHtml(d.id)}" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;background:#1e293b;border:1px solid ${isCur ? '#38bdf8' : '#334155'};border-radius:10px;">
                                <div style="min-width:0;flex:1;">
                                    <div style="font-weight:700;font-size:13px;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(d.title)}${isCur ? ' <span style="font-size:10px;color:#38bdf8;">(Atual)</span>' : ''}</div>
                                    <div style="font-size:11px;color:#94a3b8;">${escapeHtml(d.updated_at)} • ${formatBytes(d.size_bytes)}</div>
                                </div>
                                <div style="display:flex;gap:6px;flex-shrink:0;">
                                    <button type="button" class="oc-open-btn" style="background:#2563eb;color:#fff;border:none;padding:5px 10px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">${isEn ? 'Open' : 'Abrir'}</button>
                                    <button type="button" class="oc-ren-btn" title="${isEn ? 'Rename' : 'Renomear'}" style="background:#334155;color:#e2e8f0;border:none;padding:5px 8px;border-radius:6px;font-size:11px;cursor:pointer;">✏️</button>
                                    <button type="button" class="oc-del-btn" title="${isEn ? 'Delete' : 'Excluir'}" style="background:#7f1d1d;color:#fecaca;border:none;padding:5px 8px;border-radius:6px;font-size:11px;cursor:pointer;">🗑️</button>
                                </div>
                            </div>
                        `;
                    }).join('');

                    listEl.querySelectorAll('[data-doc-id]').forEach(row => {
                        const docId = row.getAttribute('data-doc-id');
                        const docMeta = docs.find(x => x.id === docId);
                        row.querySelector('.oc-open-btn').onclick = async () => {
                            statusEl.textContent = isEn ? 'Opening...' : 'Abrindo...';
                            const res = await this.get(docId);
                            this.setDocIdInUrl(docId);
                            if (typeof onLoadDoc === 'function') await onLoadDoc(res.document);
                            if (typeof onOpenDoc === 'function') await onOpenDoc(res.document);
                            close();
                        };
                        row.querySelector('.oc-ren-btn').onclick = async () => {
                            const newName = global.prompt(isEn ? 'New document name:' : 'Novo nome do documento:', docMeta?.title || '');
                            if (newName && newName.trim()) {
                                await this.rename(docId, newName.trim());
                                statusEl.textContent = isEn ? 'Renamed!' : 'Renomeado!';
                                refreshList();
                            }
                        };
                        row.querySelector('.oc-del-btn').onclick = async () => {
                            if (global.confirm(isEn ? `Delete "${docMeta?.title}" from cloud?` : `Excluir "${docMeta?.title}" da nuvem?`)) {
                                await this.remove(docId);
                                statusEl.textContent = isEn ? 'Deleted!' : 'Excluído!';
                                refreshList();
                            }
                        };
                    });
                } catch (err) {
                    listEl.innerHTML = `<div style="color:#f87171;font-size:12px;padding:16px;">${escapeHtml(err.message)}</div>`;
                }
            };

            const doSave = async (forceNew) => {
                try {
                    statusEl.style.color = '#38bdf8';
                    statusEl.textContent = isEn ? 'Saving...' : 'Salvando...';
                    const latest = typeof getCurrentDoc === 'function' ? getCurrentDoc() : {};
                    const title = titleEl.value.trim() || latest.title || (isEn ? 'Untitled Document' : 'Documento');
                    const res = forceNew
                        ? await this.create(app, {
                            title,
                            payload: latest.payload ?? '',
                            meta: latest.meta || {}
                        })
                        : await this.save(app, {
                            id: this.currentDocId || null,
                            title,
                            payload: latest.payload ?? '',
                            meta: latest.meta || {}
                        });
                    statusEl.style.color = '#34d399';
                    statusEl.textContent = forceNew
                        ? (isEn ? 'New copy saved!' : 'Nova cópia salva!')
                        : (isEn ? 'Saved!' : 'Salvo!');
                    if (res.doc?.id) this.setDocIdInUrl(res.doc.id);
                    if (typeof onSaveComplete === 'function') onSaveComplete(res.doc);
                    await refreshList();
                } catch (err) {
                    statusEl.style.color = '#f87171';
                    statusEl.textContent = (isEn ? 'Save failed (local edits preserved): ' : 'Falha ao salvar (edições locais preservadas): ') + (err?.message || 'Erro de rede');
                }
            };

            modal.querySelector('#ocSaveCurrentBtn').onclick = () => doSave(false);
            modal.querySelector('#ocSaveNewBtn').onclick = () => doSave(true);
            searchEl.oninput = () => refreshList();
            refreshList();
        }
    };

    global.OfficeCloud = OfficeCloud;
})(typeof window !== 'undefined' ? window : globalThis);
