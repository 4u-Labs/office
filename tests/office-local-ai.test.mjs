import test from 'node:test';
import assert from 'node:assert/strict';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const Core = require('../js/office-local-ai-core.js');
const ExcelAI = require('../excel/js/excel-local-ai.js');
const PdfAI = require('../freepdf/js/pdf-local-ai.js');
const PointAI = require('../point/js/point-local-ai.js');
const WordAI = require('../word/js/word-local-ai.js');

test('OfficeLocalAICore sanitizes HTML, extracts entities, and safely rejects HTML API payloads', async () => {
  const dirty = '<div onclick="evil()" oninput="handleSlideContentChange()">Texto</div><script>alert(1)</script>';
  const clean = Core.sanitizeHtml(dirty);
  assert.ok(!clean.includes('<script>'));
  assert.ok(!clean.includes('onclick='));
  assert.ok(clean.includes('oninput="handleSlideContentChange()"'));

  const ents = Core.extractEntities('Contrato de R$ 15.400,00 com prazo de 6 meses até 20/12/2026 e multa de 10%. CNPJ 12.345.678/0001-90.');
  assert.ok(ents.amounts.some(a => a.includes('15.400,00')));
  assert.ok(ents.dates.includes('20/12/2026'));
  assert.ok(ents.percents.some(p => p.includes('10%')));
  assert.ok(ents.ids.includes('12.345.678/0001-90'));

  const fakeHtmlResp = new Response('<!DOCTYPE html><html>500</html>', { status: 500 });
  await assert.rejects(() => Core.parseApiJsonSafe(fakeHtmlResp), /HTML/);
});

test('ExcelLocalAI generates formulas, fixes broken formulas, builds sheets, and analyzes data', () => {
  const f1 = ExcelAI.generateFormula('Somar valores se Status for Pago', 'D2', ['A: Item', 'B: Status', 'C: Valor'], 'pt');
  assert.ok(f1.formula.startsWith('=SOMASES('));
  assert.ok(f1.formula.includes('C2:C100'));

  const fixed = ExcelAI.fixFormula('=SOMA(A2:A10/B2', 'pt');
  assert.ok(fixed.formula.startsWith('=SEERRO('));

  const sheet = ExcelAI.generateSheet('Fluxo de Caixa Mensal para pequena empresa', 8, 'pt');
  assert.equal(sheet.sheetName, 'Fluxo de Caixa');
  assert.ok(sheet.columns.length >= 5);
  assert.ok(sheet.totals.some(v => String(v).startsWith('=SUM(')));

  const analysis = ExcelAI.analyzeData([
    ['Mês', 'Receita'],
    ['Jan', 1000],
    ['Fev', 1200],
    ['Mar', 950],
    ['Abr', -100],
    ['Mai', 9000]
  ], 'pt');
  assert.ok(analysis.summary.includes('5'));
  assert.ok(analysis.anomalies.length >= 2);
  assert.equal(analysis.chartRecommendation.range, 'A1:B6');
});

test('PdfLocalAI builds grounded summaries and answers questions citing PDF page numbers', () => {
  const samplePdf = [
    '--- Página 1 ---',
    'Contrato de Locação Comercial. O locatário pagará aluguel mensal de R$ 4.500,00 com reajuste anual.',
    '--- Página 2 ---',
    'Em caso de rescisão antecipada antes de 12 meses será aplicada multa equivalente a 3 aluguéis em até 15 dias.'
  ].join('\n');

  const summary = PdfAI.summarizePdf(samplePdf, 'pt');
  assert.ok(summary.includes('R$ 4.500,00'));
  assert.ok(summary.includes('2 página'));

  const answer = PdfAI.askPdf(samplePdf, 'Qual a multa em caso de rescisão?', 'pt');
  assert.ok(answer.includes('Pág. 2'));
  assert.ok(answer.includes('3 aluguéis'));
});

test('PointLocalAI generates slide decks, converts text to slides, enhances slides, and drafts speaker notes', () => {
  const deck = PointAI.generateDeck('Pitch deck para startup SaaS de saúde', 5, 'orange', 'pt');
  assert.equal(deck.slides.length, 5);
  assert.ok(deck.slides.every(s => s.html.includes('contenteditable="true"') && s.speakerNotes.length > 10));

  const converted = PointAI.textToSlides('Titulo Principal\nPrimeiro ponto importante do projeto.\nSegundo ponto claro.\n\nSegunda Secao\nMetas de entrega em 30 dias.\nAcompanhamento semanal.', 'blue', 'pt');
  assert.ok(converted.slides.length >= 2);

  const enhanced = PointAI.enhanceSlide('<h3>Resultados</h3><p>Receita cresceu 25% no trimestre. Retencao subiu para 94%.</p>', 'pt');
  assert.ok(enhanced.enhancedHtml.includes('<ul'));
  assert.ok(enhanced.tips.length > 10);

  const notes = PointAI.generateSpeakerNotes('<h3>Plano de Ação</h3><p>Executar fase 1 ainda esta semana.</p>', 'pt');
  assert.ok(notes.includes('Plano de Ação'));
});

test('WordLocalAI drafts formal HTML documents, proofreads typos, adapts tone, expands, and summarizes', () => {
  const doc = WordAI.generateDocument('Acordo de Confidencialidade NDA com prazo de 24 meses e sigilo <script>', 'formal', 'pt');
  assert.ok(doc.html.includes('<h1'));
  assert.ok(doc.html.includes('24 meses'));
  assert.ok(!doc.html.includes('<script>'));

  const proof = WordAI.proofread('concerteza  haveriam   excessão no texto.', 'pt');
  assert.ok(proof.correctedText.includes('Com certeza'));
  assert.ok(proof.correctedText.includes('haveria'));
  assert.ok(proof.correctedText.includes('exceção'));
  assert.ok(proof.changesCount >= 3);

  const toneRes = WordAI.changeTone('Precisamos fechar o contrato hoje.', 'commercial', 'pt');
  assert.ok(toneRes.resultText.length > 35);

  const exp = WordAI.expand('A equipe entregará o relatório semanal.', 'pt');
  assert.ok(exp.resultText.length > 60);

  const sum = WordAI.summarize('O contrato estabelece entrega em 30 dias. O pagamento será de R$ 10.000,00. A garantia cobre 12 meses.', 'pt');
  assert.ok(sum.summaryHtml.includes('<ul>'));
});

test('WordLocalAI generates vehicle purchase and sale contract with extracted parties and vehicle details', () => {
  const prompt = 'Contrato de compra e venda de veiculo ford ka 2014 entre fabiano braga (vendedor) e carla conceicao (compradora)';
  const doc = WordAI.generateDocument(prompt, 'commercial', 'pt');
  assert.ok(doc.title.includes('Compra e Venda de Veículo'));
  assert.ok(doc.html.includes('CONTRATO PARTICULAR DE COMPRA E VENDA DE VEÍCULO'));
  assert.ok(doc.html.includes('Fabiano Braga'));
  assert.ok(doc.html.includes('Carla Conceicao'));
  assert.ok(doc.html.includes('Ford Ka 2014'));
  assert.ok(doc.html.includes('DETRAN'));
  assert.ok(!doc.html.includes('PRESTAÇÃO DE SERVIÇOS'));
  assert.ok(!doc.html.includes('valor de conforme'));
});

test('WordLocalAI converts markdown to safe styled Word HTML and Core formats fallback reasons', () => {
  const md = [
    '# Contrato de Compra e Venda',
    '',
    '## Cláusula Primeira',
    'Venda do **Ford Ka 2014** <script>alert(1)</script>.',
    '- Item 1',
    '- Item 2'
  ].join('\n');
  const parsed = WordAI.markdownToWordHtml(md, 'Fallback');
  assert.equal(parsed.title, 'Contrato de Compra e Venda');
  assert.ok(parsed.html.includes('<h1'));
  assert.ok(parsed.html.includes('<h2'));
  assert.ok(parsed.html.includes('<strong>Ford Ka 2014</strong>'));
  assert.ok(parsed.html.includes('<ul'));
  assert.ok(!parsed.html.includes('<script>'));

  const reason = Core.formatFallbackReason(new Error('Sem adaptador gráfico WebGPU ativo'), 'pt');
  assert.ok(reason.includes('WebGPU'));
});

test('OfficeLocalAICore exposes only Fast Local AI and Groq Cloud options', () => {
  const barHtml = Core.buildEngineBarHtml('pt');
  assert.ok(barHtml.includes('value="local-fast"'));
  assert.ok(barHtml.includes('value="cloud"'));
  assert.ok(barHtml.includes('Groq'));
  assert.ok(!barHtml.includes('value="local-webgpu"'));
  assert.equal(Core.setEngineMode('local-webgpu'), 'local-fast');
  assert.equal(Core.setEngineMode('cloud'), 'cloud');
});
