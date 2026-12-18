/**
 * FreePDF - Motor de IA Local 100% Gratuito
 * - Resumo Executivo extrativo grounded (sem alucinacoes, cita valores, datas e clausulas reais)
 * - Q&A com ranking BM25/TF por pagina + suporte opcional a WebGPU (RAG local no PC)
 */
(function (root, factory) {
  const api = factory(root);
  if (typeof module !== 'undefined' && module.exports) module.exports = api;
  if (root) root.PdfLocalAI = api;
})(typeof globalThis !== 'undefined' ? globalThis : this, function (root) {
  function core() {
    if (root && root.OfficeLocalAICore) return root.OfficeLocalAICore;
    if (typeof require === 'function') return require('../../js/office-local-ai-core.js');
    throw new Error('OfficeLocalAICore não carregado.');
  }

  function summarizePdf(pdfText, lang = 'pt') {
    const c = core();
    const resolvedLang = c.detectLanguage(pdfText, lang);
    const isEn = resolvedLang === 'en';
    const text = String(pdfText || '').trim();
    if (!text) {
      throw new Error(isEn ? 'No extractable text found in this PDF.' : 'Nenhum texto extraível encontrado neste PDF.');
    }

    const pageMatches = text.match(/---\s*Página\s*\d+\s*---/gi) || [];
    const pageCount = pageMatches.length || 1;
    const words = text.split(/\s+/).filter(Boolean).length;
    const entities = c.extractEntities(text);
    const keyPoints = c.extractiveSummarize(text.replace(/---\s*Página\s*\d+\s*---/gi, ' '), resolvedLang, 6);

    const lines = [];
    lines.push(isEn
      ? `📄 EXECUTIVE SUMMARY (Local Analysis — ${pageCount} page(s), ~${words} words)`
      : `📄 RESUMO EXECUTIVO (Análise Local — ${pageCount} página(s), ~${words} palavras)`);
    lines.push('');

    if (keyPoints.length) {
      lines.push(isEn ? '📌 Core Points & Key Excerpts:' : '📌 Pontos Principais e Cláusulas Centrais:');
      keyPoints.forEach(p => lines.push(`• ${p}`));
      lines.push('');
    }

    const hasMeta = entities.amounts.length || entities.dates.length || entities.deadlines.length || entities.ids.length;
    if (hasMeta) {
      lines.push(isEn ? '📊 Dates, Deadlines & Values Detected:' : '📊 Datas, Prazos e Valores Identificados:');
      if (entities.amounts.length) lines.push(`• ${isEn ? 'Amounts' : 'Valores'}: ${entities.amounts.join(' | ')}`);
      if (entities.dates.length) lines.push(`• ${isEn ? 'Dates' : 'Datas'}: ${entities.dates.join(' | ')}`);
      if (entities.deadlines.length) lines.push(`• ${isEn ? 'Deadlines/Terms' : 'Prazos/Durações'}: ${entities.deadlines.join(' | ')}`);
      if (entities.percents.length) lines.push(`• ${isEn ? 'Rates/%' : 'Percentuais'}: ${entities.percents.join(' | ')}`);
      if (entities.ids.length) lines.push(`• ${isEn ? 'Document IDs' : 'CNPJ/CPF'}: ${entities.ids.join(' | ')}`);
      lines.push('');
    }

    const riskSentences = c.splitSentences(text).filter(s =>
      /(multa|rescis|penalidade|juros|obrigac|indeniz|confidencial|penalty|termination|liability|breach|confidential)/i.test(c.normalizeText(s))
    ).slice(0, 3);

    if (riskSentences.length) {
      lines.push(isEn ? '⚠️ Clauses Requiring Attention:' : '⚠️ Cláusulas e Pontos de Atenção:');
      riskSentences.forEach(r => lines.push(`• ${r}`));
    }

    return lines.join('\n').trim();
  }

  function askPdf(pdfText, question, lang = 'pt') {
    const c = core();
    const resolvedLang = c.detectLanguage(question + ' ' + pdfText, lang);
    const res = c.extractiveAnswer(pdfText, question, resolvedLang);
    return res.answer;
  }

  return {
    summarizePdf,
    askPdf
  };
});
