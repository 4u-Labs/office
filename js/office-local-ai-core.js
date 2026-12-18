/**
 * OfficeClone Shared Local AI Core (100% Free Client-Side)
 * Compartilhado entre ProjectClone, ExcelClone, FreePDF, PointClone e WordClone:
 * - ⚡ Modo Padrao: IA Local Instantanea (JS puro, offline, 0 MB download)
 * - 🧠 Modo Opcional no PC: IA Neural Local WebGPU (@mlc-ai/web-llm sob demanda)
 * - ☁️ Modo Opcional Nuvem: Parse seguro de JSON com fallback automatico para IA Local
 */
(function (root, factory) {
  const api = factory(root);
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  if (root) root.OfficeLocalAICore = api;
})(typeof globalThis !== 'undefined' ? globalThis : this, function (root) {
  const STORAGE_KEY = 'officeclone_ai_engine';
  const CORE_SCRIPT_URL = (typeof document !== 'undefined' && document.currentScript && document.currentScript.src)
    ? document.currentScript.src
    : '';

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function sanitizeHtml(html) {
    return String(html || '')
      .replace(/<script[\s\S]*?>[\s\S]*?<\/script>/gi, '')
      .replace(/<(iframe|object|embed|link|meta)[^>]*>/gi, '')
      .replace(/\son[a-z]+\s*=\s*(['"]).*?\1/gi, (match) => {
        // Preserva handlers internos seguros do editor PointClone (ex: oninput="handleSlideContentChange()")
        if (/handleSlideContentChange\(\)/i.test(match)) return match;
        return '';
      })
      .replace(/javascript:/gi, '');
  }

  function normalizeText(str) {
    return String(str || '')
      .toLowerCase()
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '');
  }

  function detectLanguage(text, preferredLang = 'pt') {
    const norm = normalizeText(text);
    if (/(\bin english\b|\benglish version\b|\bem ingles\b|\btranslate to english\b)/.test(norm)) return 'en';
    if (/(\bin portuguese\b|\bem portugues\b|\bversao em portugues\b|\bpara portugues\b)/.test(norm)) return 'pt';
    const enHits = (norm.match(/\b(the|with|and|from|for|calculate|revenue|sales|margin|summarize|explain|create|slide|pitch|agreement|contract|report|formula|average|inventory|budget)\b/g) || []).length;
    const ptHits = (norm.match(/\b(de|da|do|em|com|para|calcular|vendas|receita|margem|resumir|explique|criar|apresentacao|contrato|minuta|relatorio|formula|media|estoque|orcamento|fluxo)\b/g) || []).length;
    if (enHits > ptHits + 1) return 'en';
    if (ptHits > 0) return 'pt';
    return preferredLang === 'en' ? 'en' : 'pt';
  }

  function getEngineMode() {
    if (typeof localStorage === 'undefined') return 'local-fast';
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved === 'local-fast' || saved === 'cloud') {
      return saved;
    }
    return 'local-fast';
  }

  function setEngineMode(mode) {
    const allowed = ['local-fast', 'cloud'];
    const next = allowed.includes(mode) ? mode : 'local-fast';
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem(STORAGE_KEY, next);
    }
    syncAllSelectors(next);
    return next;
  }

  function syncAllSelectors(mode = getEngineMode(), lang = 'pt') {
    if (typeof document === 'undefined') return;
    const isEn = lang === 'en';
    const resolved = mode === 'cloud' ? 'cloud' : 'local-fast';
    document.querySelectorAll('[data-office-ai-select]').forEach((sel) => {
      if (sel.querySelector(`option[value="${resolved}"]`)) {
        sel.value = resolved;
      } else {
        sel.value = 'local-fast';
      }
    });
    document.querySelectorAll('[data-office-ai-pill]').forEach((pill) => {
      if (resolved === 'cloud') {
        pill.textContent = isEn ? '☁️ Groq Cloud AI (Free)' : '☁️ IA Groq Cloud (Grátis)';
      } else {
        pill.textContent = isEn ? '⚡ Fast Local AI (Free / Offline)' : '⚡ IA Local Rápida (Grátis / Offline)';
      }
    });
  }

  function buildEngineBarHtml(lang = 'pt') {
    const isEn = lang === 'en';
    return `
      <div class="office-ai-bar" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;border-radius:10px;background:rgba(16,185,129,0.10);border:1px solid rgba(16,185,129,0.30);margin-bottom:8px;">
        <span data-office-ai-pill style="font-size:11px;font-weight:700;color:#10b981;">${isEn ? '⚡ Fast Local AI (Free / Offline)' : '⚡ IA Local Rápida (Grátis / Offline)'}</span>
        <select data-office-ai-select aria-label="Modo da IA" style="font-size:11px;font-weight:600;padding:4px 8px;border-radius:7px;border:1px solid rgba(148,163,184,0.35);background:rgba(15,23,42,0.06);color:inherit;cursor:pointer;">
          <option value="local-fast">${isEn ? '⚡ Fast Local AI (Free / Offline)' : '⚡ IA Local Rápida (Grátis / Offline)'}</option>
          <option value="cloud">${isEn ? '☁️ Cloud AI — Groq (Free / Fast)' : '☁️ IA na Nuvem — Groq (Grátis / Rápida)'}</option>
        </select>
      </div>
    `;
  }

  function mountEngineBar(targetEl, lang = 'pt', _unused = false, position = 'prepend') {
    if (!targetEl || targetEl.querySelector('.office-ai-bar')) return;
    const wrap = document.createElement('div');
    wrap.innerHTML = buildEngineBarHtml(lang).trim();
    const bar = wrap.firstElementChild;
    const select = bar.querySelector('[data-office-ai-select]');
    if (select) {
      select.value = getEngineMode();
      select.addEventListener('change', (e) => setEngineMode(e.target.value));
    }
    if (position === 'append') targetEl.appendChild(bar);
    else targetEl.prepend(bar);
    syncAllSelectors(getEngineMode(), lang);
  }

  function formatFallbackReason(err, lang = 'pt') {
    const isEn = lang === 'en';
    const raw = String(err && err.message ? err.message : err || '').trim();
    if (!raw) return isEn ? 'Local neural engine unavailable' : 'Motor neural local indisponível';
    if (/adapter|adaptador|webgpu/i.test(raw)) {
      return isEn ? 'No active WebGPU adapter detected' : 'Sem adaptador gráfico WebGPU ativo neste navegador';
    }
    if (/timeout|tempo limite|sem progresso/i.test(raw)) {
      return isEn ? 'CPU neural model timed out without progress' : 'Tempo limite sem progresso no modelo neural CPU';
    }
    if (/fetch|network|failed to fetch|import|404/i.test(raw)) {
      return isEn ? 'Network error downloading CPU neural model' : 'Erro de rede ao baixar modelo neural CPU';
    }
    return raw.slice(0, 90);
  }

  async function parseApiJsonSafe(response) {
    const raw = await response.text();
    const trimmed = String(raw || '').trim();
    if (!trimmed || trimmed.startsWith('<')) {
      throw new Error(`Servidor retornou HTML em vez de JSON (HTTP ${response.status}).`);
    }
    let parsed;
    try {
      parsed = JSON.parse(trimmed);
    } catch (_) {
      throw new Error(`Resposta inválida da API (HTTP ${response.status}).`);
    }
    if (!response.ok && !parsed.error) {
      throw new Error(`Erro HTTP ${response.status} na API.`);
    }
    return parsed;
  }

  function extractJsonBlock(rawText) {
    const text = String(rawText || '').trim();
    const fenced = text.match(/```(?:json)?\s*([\s\S]*?)```/i);
    const candidate = (fenced ? fenced[1] : text).trim();
    const first = candidate.indexOf('{');
    const last = candidate.lastIndexOf('}');
    if (first === -1 || last <= first) return null;
    try {
      return JSON.parse(candidate.slice(first, last + 1));
    } catch (_) {
      return null;
    }
  }

  function splitSentences(text) {
    return String(text || '')
      .replace(/\s+/g, ' ')
      .split(/(?<=[.!?])\s+|\n+/)
      .map(s => s.trim())
      .filter(s => s.length >= 18);
  }

  function extractEntities(text) {
    const src = String(text || '');
    const amounts = [...new Set(src.match(/(?:R\$|US\$|USD|EUR|€|\$)\s?\d[\d.,]*/gi) || [])].slice(0, 8);
    const dates = [...new Set(src.match(/\b(?:\d{1,2}[\/-]\d{1,2}[\/-]\d{2,4}|\d{4}-\d{2}-\d{2}|\d{1,2}\s+de\s+[a-zç]+(?:\s+de\s+\d{4})?)\b/gi) || [])].slice(0, 8);
    const percents = [...new Set(src.match(/\b\d+(?:[.,]\d+)?\s?%/g) || [])].slice(0, 6);
    const ids = [...new Set(src.match(/\b(?:\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}|\d{3}\.\d{3}\.\d{3}-\d{2})\b/g) || [])].slice(0, 5);
    const deadlines = [...new Set(src.match(/\b\d+\s*(?:dias?\s*(?:úteis|uteis|corridos)?|meses|semanas|horas|anos|days?|months?|weeks?)\b/gi) || [])].slice(0, 6);
    return { amounts, dates, percents, ids, deadlines };
  }

  function extractiveSummarize(text, lang = 'pt', maxPoints = 5) {
    const sentences = splitSentences(text);
    if (!sentences.length) return [];
    const keywords = [
      'objetivo', 'objeto', 'prazo', 'valor', 'total', 'pagamento', 'multa', 'rescis', 'contrato',
      'entrega', 'meta', 'resultado', 'receita', 'custo', 'conclus', 'obrigac', 'garantia',
      'objective', 'scope', 'deadline', 'payment', 'amount', 'penalty', 'termination', 'revenue', 'result', 'summary'
    ];
    const scored = sentences.map((s, idx) => {
      const n = normalizeText(s);
      let score = idx < 3 ? 3 : 0;
      if (/\d/.test(s)) score += 2;
      if (/(r\$|usd|\$|%|cnpj|cpf)/i.test(s)) score += 2.5;
      keywords.forEach(kw => { if (n.includes(kw)) score += 1.5; });
      if (s.length >= 45 && s.length <= 220) score += 1;
      return { s, idx, score };
    });

    return scored
      .sort((a, b) => b.score - a.score)
      .slice(0, maxPoints)
      .sort((a, b) => a.idx - b.idx)
      .map(x => x.s);
  }

  function extractiveAnswer(text, question, lang = 'pt') {
    const isEn = lang === 'en';
    const pages = String(text || '').split(/---\s*Página\s*(\d+)\s*---/i);
    const chunks = [];
    if (pages.length > 1) {
      for (let i = 1; i < pages.length; i += 2) {
        const pageNum = pages[i];
        const body = pages[i + 1] || '';
        body.split(/\n+|(?<=[.!?])\s{2,}/).forEach(para => {
          const clean = para.trim();
          if (clean.length >= 15) chunks.push({ page: pageNum, text: clean });
        });
      }
    } else {
      splitSentences(text).forEach((s, idx) => chunks.push({ page: Math.floor(idx / 5) + 1, text: s }));
    }

    const qTokens = normalizeText(question)
      .replace(/[^\w\s]/g, ' ')
      .split(/\s+/)
      .filter(w => w.length >= 3 && !/^(qual|quais|como|onde|quando|sobre|para|what|which|when|where|how|does|this|that|the|and|with)$/.test(w));

    const askMoney = /(valor|preco|custo|total|pagamento|multa|r\$|amount|price|cost|fee|total|payment)/.test(normalizeText(question));
    const askDate = /(data|prazo|vencimento|vigencia|quando|dias|meses|date|deadline|when|term|duration)/.test(normalizeText(question));

    const ranked = chunks.map(c => {
      const n = normalizeText(c.text);
      let score = 0;
      qTokens.forEach(tok => {
        if (n.includes(tok)) score += 3;
      });
      if (askMoney && /(r\$|us\$|\$|€|valor|total|reais|pagamento|multa|\d+,\d{2})/i.test(c.text)) score += 3.5;
      if (askDate && /(\d{2}\/\d{2}\/\d{2,4}|\d+\s*(?:dias|meses|anos|days|months)|prazo|vigencia|vencimento)/i.test(n)) score += 3.5;
      return { ...c, score };
    }).filter(x => x.score > 0).sort((a, b) => b.score - a.score);

    if (!ranked.length) {
      return {
        found: false,
        answer: isEn
          ? 'No direct match for that question was found in the extracted PDF text. Try using exact keywords or terms present in the document.'
          : 'Não encontrei referência direta a essa pergunta no texto extraído do PDF. Tente usar palavras-chave específicas presentes no documento.',
        matches: []
      };
    }

    const top = ranked.slice(0, 3);
    const lines = top.map(m => `• [${isEn ? 'Page' : 'Pág.'} ${m.page}] ${m.text}`);
    return {
      found: true,
      answer: (isEn ? 'Relevant excerpts found in the document:\n\n' : 'Trechos relevantes encontrados no documento:\n\n') + lines.join('\n\n'),
      matches: top
    };
  }

  // Shared on-demand Neural LLM engine (WebGPU primary + CPU/WebAssembly Worker fallback)
  const Neural = {
    engine: null,
    loadingPromise: null,
    gpuAdapterChecked: null,
    modelId: 'Qwen2.5-1.5B-Instruct-q4f16_1-MLC',
    wasmModelId: 'onnx-community/Qwen2.5-0.5B-Instruct',
    activeBackend: null,
    wasmWorker: null,
    workerReqId: 0,
    workerPending: new Map(),

    isWebGpuSupported() {
      return typeof navigator !== 'undefined' && typeof navigator.gpu !== 'undefined';
    },

    isWasmSupported() {
      return typeof WebAssembly !== 'undefined' && typeof Worker !== 'undefined';
    },

    getWorkerUrl() {
      if (CORE_SCRIPT_URL) {
        try {
          return new URL('office-neural-worker.js', CORE_SCRIPT_URL).href;
        } catch (_) {}
      }
      if (typeof window !== 'undefined' && window.location) {
        return new URL('../js/office-neural-worker.js', window.location.href).href;
      }
      return '../js/office-neural-worker.js';
    },

    getActiveBackendLabel(lang = 'pt') {
      if (this.activeBackend === 'webgpu') return 'WebGPU';
      if (this.activeBackend === 'wasm') return 'CPU / WebAssembly';
      return lang === 'en' ? 'Local PC' : 'PC';
    },

    async probeGpuSupport() {
      if (typeof this.gpuAdapterChecked === 'boolean') return this.gpuAdapterChecked;
      if (!this.isWebGpuSupported() || typeof navigator.gpu.requestAdapter !== 'function') {
        this.gpuAdapterChecked = false;
        return false;
      }
      try {
        const adapter = await navigator.gpu.requestAdapter();
        this.gpuAdapterChecked = Boolean(adapter);
      } catch (_) {
        this.gpuAdapterChecked = false;
      }
      return this.gpuAdapterChecked;
    },

    async ensureEngine(onProgress) {
      if (!this.isWebGpuSupported()) {
        throw new Error('Navegador ou dispositivo sem suporte WebGPU.');
      }
      const hasAdapter = await this.probeGpuSupport();
      if (!hasAdapter) {
        throw new Error('Sem adaptador gráfico WebGPU ativo neste navegador (Linux/driver).');
      }
      if (this.engine) return this.engine;
      if (this.loadingPromise) return this.loadingPromise;

      this.loadingPromise = (async () => {
        if (onProgress) onProgress(0.02, 'Inicializando motor WebGPU...');
        const webllm = await import('https://esm.run/@mlc-ai/web-llm');
        const engine = await webllm.CreateMLCEngine(this.modelId, {
          initProgressCallback: (report) => {
            if (onProgress) {
              const pct = typeof report?.progress === 'number' ? report.progress : 0;
              onProgress(pct, report?.text || 'Baixando/inicializando modelo neural local...');
            }
          }
        });
        this.engine = engine;
        return engine;
      })().catch((err) => {
        this.loadingPromise = null;
        throw err;
      });

      return this.loadingPromise;
    },

    ensureWasmWorker() {
      if (!this.isWasmSupported()) {
        throw new Error('Navegador sem suporte a WebAssembly Workers.');
      }
      if (this.wasmWorker) return this.wasmWorker;

      const worker = new Worker(this.getWorkerUrl(), { type: 'module' });
      worker.onmessage = (event) => {
        const msg = event && event.data ? event.data : {};
        const pending = this.workerPending.get(msg.requestId);
        if (!pending) return;

        if (msg.type === 'progress') {
          if (pending.resetWatchdog) pending.resetWatchdog();
          if (pending.onProgress) {
            pending.onProgress(typeof msg.progress === 'number' ? msg.progress : 0, msg.text || '');
          }
        } else if (msg.type === 'result') {
          clearTimeout(pending.timer);
          this.workerPending.delete(msg.requestId);
          pending.resolve(msg.text || '');
        } else if (msg.type === 'error') {
          clearTimeout(pending.timer);
          this.workerPending.delete(msg.requestId);
          pending.reject(new Error(msg.message || 'Erro no motor neural CPU (WebAssembly).'));
        }
      };
      worker.onerror = (err) => {
        const message = (err && err.message) ? err.message : 'Falha ao carregar worker neural CPU.';
        this.workerPending.forEach((pending) => {
          clearTimeout(pending.timer);
          pending.reject(new Error(message));
        });
        this.workerPending.clear();
        this.wasmWorker = null;
      };

      this.wasmWorker = worker;
      return worker;
    },

    askWasm(messages, { onProgress, temperature = 0.3, maxNewTokens = 520 } = {}) {
      const worker = this.ensureWasmWorker();
      const requestId = ++this.workerReqId;

      return new Promise((resolve, reject) => {
        let timer = null;
        const resetWatchdog = () => {
          if (timer) clearTimeout(timer);
          // Só expira se ficar 180s sem nenhum progresso (download ou tokens)
          timer = setTimeout(() => {
            this.workerPending.delete(requestId);
            reject(new Error('Tempo limite sem progresso no processamento neural na CPU.'));
          }, 180000);
        };
        resetWatchdog();

        this.workerPending.set(requestId, {
          resolve,
          reject,
          onProgress,
          resetWatchdog,
          get timer() { return timer; }
        });
        worker.postMessage({
          type: 'generate',
          requestId,
          messages,
          maxNewTokens,
          temperature
        });
      });
    },

    async runChat(messages, { onProgress, temperature = 0.3, maxWebGpuTokens = 1400, maxWasmTokens = 520 } = {}) {
      const hasGpu = await this.probeGpuSupport();
      if (hasGpu) {
        try {
          const engine = await this.ensureEngine(onProgress);
          const reply = await engine.chat.completions.create({
            messages,
            temperature,
            max_tokens: maxWebGpuTokens
          });
          this.activeBackend = 'webgpu';
          return String(reply?.choices?.[0]?.message?.content || '');
        } catch (gpuErr) {
          if (!this.isWasmSupported()) throw gpuErr;
          if (onProgress) onProgress(0.02, 'Alternando para IA Neural CPU (WebAssembly)...');
        }
      }

      if (this.isWasmSupported()) {
        this.activeBackend = 'wasm';
        return this.askWasm(messages, {
          onProgress,
          temperature,
          maxNewTokens: maxWasmTokens
        });
      }

      throw new Error('Sem suporte a WebGPU nem WebAssembly Worker neste navegador.');
    },

    async askJson(systemPrompt, userPrompt, fallbackObj, onProgress, temperature = 0.2) {
      const content = await this.runChat(
        [
          { role: 'system', content: systemPrompt },
          { role: 'user', content: userPrompt }
        ],
        { onProgress, temperature, maxWebGpuTokens: 1800, maxWasmTokens: 420 }
      );
      const parsed = extractJsonBlock(content);
      return parsed || fallbackObj;
    },

    async askText(systemPrompt, userPrompt, fallbackText, onProgress, temperature = 0.3, opts = {}) {
      const content = await this.runChat(
        [
          { role: 'system', content: systemPrompt },
          { role: 'user', content: userPrompt }
        ],
        {
          onProgress,
          temperature,
          maxWebGpuTokens: opts.maxWebGpuTokens || 1400,
          maxWasmTokens: opts.maxWasmTokens || 520
        }
      );
      const trimmed = String(content || '').trim();
      return trimmed || fallbackText;
    }
  };

  return {
    escapeHtml,
    sanitizeHtml,
    normalizeText,
    detectLanguage,
    getEngineMode,
    setEngineMode,
    syncAllSelectors,
    buildEngineBarHtml,
    mountEngineBar,
    formatFallbackReason,
    parseApiJsonSafe,
    extractJsonBlock,
    splitSentences,
    extractEntities,
    extractiveSummarize,
    extractiveAnswer,
    Neural
  };
});
