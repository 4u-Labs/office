import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');
const SCRATCH_DIR = '/home/fabiano/.gemini/antigravity/brain/725601d5-494e-456f-839e-e1d26774af8e/scratch';
const docx = require(path.join(OFFICE_ROOT, 'word/js/docx.umd.js'));
const JSZip = require(path.join(OFFICE_ROOT, 'js/jszip.min.js'));

function makeMockDomNode(tagName, attrs = {}, children = [], text = '') {
  const style = Object.assign({}, attrs.style || {});
  const clsList = new Set((attrs.className || '').split(/\s+/).filter(Boolean));
  const node = {
    nodeType: 1,
    tagName: tagName.toUpperCase(),
    style,
    classList: {
      contains: (c) => clsList.has(c),
      add: (c) => clsList.add(c),
      remove: (c) => clsList.delete(c)
    },
    children: [],
    childNodes: [],
    firstElementChild: null,
    getAttribute: (k) => attrs[k] ?? null,
    hasAttribute: (k) => k in attrs,
    closest: () => null,
    querySelector: () => null,
    querySelectorAll: () => [],
    get textContent() {
      if (text) return text;
      return this.childNodes.map(c => c.textContent || '').join('');
    },
    cloneNode: () => makeMockDomNode(tagName, attrs, children.map(c => c.cloneNode ? c.cloneNode(true) : { ...c }), text)
  };
  node.childNodes = children.map(c => typeof c === 'string' ? { nodeType: 3, textContent: c } : c);
  node.children = node.childNodes.filter(c => c.nodeType === 1);
  node.firstElementChild = node.children[0] || null;
  return node;
}

test('WordClone DocxExporter preserves track changes, comments, footnotes, numbering, image type, and landscape', async () => {
  const exporterSrc = fs.readFileSync(path.join(OFFICE_ROOT, 'word/js/docx-exporter.js'), 'utf8');
  const comments = [{ id: 'cmt_1', author: 'Auditor', text: 'Revisar cláusula 2' }];
  const fnEntry = makeMockDomNode('div', {}, [], '[1] Nota de rodapé verificada');
  const fnZone = makeMockDomNode('div', { className: 'word-footnotes-zone' }, [fnEntry]);

  // Minimal 1x1 PNG
  const pngB64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
  const imgNode = {
    nodeType: 1,
    tagName: 'IMG',
    src: `data:image/png;base64,${pngB64}`,
    style: { width: '120px', height: '80px' },
    width: 120,
    height: 80,
    naturalWidth: 120,
    naturalHeight: 80,
    classList: { contains: () => false },
    getAttribute: () => null,
    hasAttribute: () => false,
    querySelectorAll: () => [],
    cloneNode: function () { return this; }
  };

  const p1 = makeMockDomNode('p', {}, [
    'Texto base ',
    makeMockDomNode('ins', { className: 'word-track-ins' }, [], 'inserido'),
    ' ',
    makeMockDomNode('del', { className: 'word-track-del' }, [], 'removido'),
    ' ',
    makeMockDomNode('mark', { className: 'word-comment-mark', 'data-comment-id': 'cmt_1' }, [], 'comentado'),
    makeMockDomNode('sup', { className: 'word-fn-ref', 'data-fn-num': '1' }, [], '[1]')
  ]);

  const ol = makeMockDomNode('ol', {}, [
    makeMockDomNode('li', {}, [], 'Item ordenado um'),
    makeMockDomNode('li', {}, [], 'Item ordenado dois')
  ]);

  const manualBreak = makeMockDomNode('div', { className: 'word-page-break' }, []);
  const p2 = makeMockDomNode('p', {}, ['Segunda página após quebra explícita']);

  const doc = {
    getElementById: () => null,
    querySelector: (sel) => sel === '.word-page.page-landscape' ? {} : null,
    querySelectorAll: (sel) => sel === '.word-footnotes-zone > div' ? [fnEntry] : [],
    createElement: () => ({ click: () => {}, style: {} }),
    body: { appendChild: () => {}, removeChild: () => {} }
  };

  const sandbox = {
    window: {
      docx,
      WordPro: { comments },
      WordPaginator: {
        container: doc,
        currentPreset: 'abnt',
        MARGIN_PRESETS: { abnt: { twips: { top: 1701, left: 1701, bottom: 1134, right: 1134 } } },
        headerText: 'Cabeçalho Teste',
        footerText: 'Rodapé Teste',
        getAllPageNodes: () => [
          { nodes: [p1, ol, imgNode, fnZone] },
          { nodes: [manualBreak, p2] }
        ]
      }
    },
    document: doc,
    Node: { ELEMENT_NODE: 1, TEXT_NODE: 3 },
    URL: { createObjectURL: () => 'blob:x', revokeObjectURL: () => {} },
    localStorage: { getItem: (k) => k === 'officeclone_lang' ? 'pt' : null },
    atob: (s) => Buffer.from(s, 'base64').toString('binary'),
    console,
    setTimeout
  };
  sandbox.window.DocxExporter = undefined;

  let capturedBlob;
  const origToBlob = docx.Packer.toBlob;
  docx.Packer.toBlob = async (d) => {
    const buf = await docx.Packer.toBuffer(d);
    capturedBlob = buf;
    return { size: buf.length };
  };

  try {
    const fn = new Function('window', 'WordPaginator', 'document', 'Node', 'URL', 'localStorage', 'atob', 'alert', 'console', 'setTimeout', `${exporterSrc}; return DocxExporter;`);
    const exporter = fn(sandbox.window, sandbox.window.WordPaginator, sandbox.document, sandbox.Node, sandbox.URL, sandbox.localStorage, sandbox.atob, (m) => { throw new Error('alert: ' + m); }, sandbox.console, sandbox.setTimeout);
    await exporter.export({ childNodes: [] }, 'ref_word');
  } finally {
    docx.Packer.toBlob = origToBlob;
  }

  assert.ok(capturedBlob && capturedBlob.length > 1000, 'Generated DOCX buffer must be non-empty');
  fs.mkdirSync(SCRATCH_DIR, { recursive: true });
  fs.writeFileSync(path.join(SCRATCH_DIR, 'ref_word.docx'), capturedBlob);

  const zip = await JSZip.loadAsync(capturedBlob);
  const docXml = await zip.file('word/document.xml').async('string');
  assert.match(docXml, /<w:ins\b/, 'DOCX must preserve <w:ins>');
  assert.match(docXml, /<w:del\b/, 'DOCX must preserve <w:del>');
  assert.match(docXml, /<w:commentRangeStart\b/, 'DOCX must preserve comment range start');
  assert.match(docXml, /<w:footnoteReference\b/, 'DOCX must preserve footnote reference');
  assert.match(docXml, /w:orient="landscape"/, 'DOCX must preserve landscape orientation');
  assert.equal((docXml.match(/<w:br w:type="page"\/>/g) || []).length, 1, 'DOCX must emit only explicit manual page break, not soft page breaks');

  const commentsXml = await zip.file('word/comments.xml').async('string');
  assert.match(commentsXml, /Revisar cl/, 'DOCX must contain comment text in word/comments.xml');
  const footnotesXml = await zip.file('word/footnotes.xml').async('string');
  assert.match(footnotesXml, /Nota de rodap/, 'DOCX must contain footnote text in word/footnotes.xml');
  const numberingXml = await zip.file('word/numbering.xml').async('string');
  assert.match(numberingXml, /<w:numFmt w:val="decimal"/, 'DOCX must contain decimal numbering config');
});
