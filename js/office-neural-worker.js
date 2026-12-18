/**
 * OfficeClone - Worker Neural CPU (WebAssembly / @huggingface/transformers)
 * Executa LLM local gratuito na CPU quando o dispositivo nao possui WebGPU ativo.
 */
import { pipeline, env, TextStreamer } from 'https://cdn.jsdelivr.net/npm/@huggingface/transformers@3/+esm';

const MODEL_ID = 'onnx-community/Qwen2.5-0.5B-Instruct';

env.allowLocalModels = false;
env.useBrowserCache = true;
if (!self.crossOriginIsolated && env.backends && env.backends.onnx && env.backends.onnx.wasm) {
  // Evita erro de SharedArrayBuffer quando a página não envia COOP/COEP
  env.backends.onnx.wasm.numThreads = 1;
}

let generatorPromise = null;

function formatProgressText(info) {
  const status = info && info.status ? String(info.status) : '';
  const file = info && info.file ? String(info.file).split('/').pop() : '';

  if (status === 'initiate' || status === 'download') {
    return file
      ? `Preparando ${file}...`
      : 'Preparando modelo neural na CPU...';
  }
  if (status === 'progress') {
    return file && file.endsWith('.onnx')
      ? 'Baixando modelo neural CPU (~488 MB, só na 1ª vez)...'
      : 'Baixando arquivos do modelo neural CPU...';
  }
  if (status === 'done') {
    return 'Arquivo baixado; preparando WebAssembly...';
  }
  if (status === 'ready') {
    return 'Modelo neural CPU pronto! Gerando...';
  }
  return 'Inicializando IA Neural na CPU (WebAssembly)...';
}

async function getGenerator(onProgress) {
  if (!generatorPromise) {
    generatorPromise = pipeline('text-generation', MODEL_ID, {
      dtype: 'q8',
      device: 'wasm',
      progress_callback: (info) => {
        if (onProgress) onProgress(info);
      }
    }).catch((err) => {
      generatorPromise = null;
      throw err;
    });
  }
  return generatorPromise;
}

self.onmessage = async (event) => {
  const data = event && event.data ? event.data : {};
  if (data.type !== 'generate') return;

  const { requestId, messages, maxNewTokens, temperature } = data;
  const postProgress = (progress, text) => {
    self.postMessage({ type: 'progress', requestId, progress, text });
  };

  try {
    postProgress(0.03, 'Carregando IA Neural na CPU (WebAssembly)...');

    const generator = await getGenerator((info) => {
      let progress = 0.05;
      if (typeof info?.progress === 'number') {
        progress = Math.min(0.94, Math.max(0.05, (info.progress / 100) * 0.9 + 0.04));
      } else if (info?.status === 'done') {
        progress = 0.92;
      } else if (info?.status === 'ready') {
        progress = 0.95;
      }
      postProgress(progress, formatProgressText(info));
    });

    postProgress(0.96, 'Gerando resposta na CPU...');

    let tokenCount = 0;
    const streamer = new TextStreamer(generator.tokenizer, {
      skip_prompt: true,
      skip_special_tokens: true,
      callback_function: () => {
        tokenCount++;
        if (tokenCount % 4 === 0) {
          postProgress(0.98, `Gerando na CPU (${tokenCount} tokens)...`);
        }
      }
    });

    const temp = typeof temperature === 'number' ? temperature : 0.3;
    const cappedTokens = Math.min(Math.max(120, Number(maxNewTokens) || 520), 900);
    const out = await generator(messages, {
      max_new_tokens: cappedTokens,
      temperature: temp,
      do_sample: temp > 0,
      top_p: 0.9,
      repetition_penalty: 1.12,
      return_full_text: false,
      streamer
    });

    const rawGen = Array.isArray(out) && out[0] ? out[0].generated_text : '';
    const extracted = Array.isArray(rawGen)
      ? String((rawGen[rawGen.length - 1] && rawGen[rawGen.length - 1].content) || '')
      : String(rawGen || '');

    self.postMessage({
      type: 'result',
      requestId,
      text: extracted.trim()
    });
  } catch (err) {
    self.postMessage({
      type: 'error',
      requestId,
      message: (err && err.message) ? err.message : String(err || 'Erro no worker neural CPU.')
    });
  }
};
