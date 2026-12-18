import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');
const SCRATCH_DIR = '/home/fabiano/.gemini/antigravity/brain/725601d5-494e-456f-839e-e1d26774af8e/scratch';
const JSZip = require(path.join(OFFICE_ROOT, 'js/jszip.min.js'));

test('PointClone exportPptx stores media in ppt/media/ matching slide rels, preserves transition & speaker notes', async () => {
  const code = fs.readFileSync(path.join(OFFICE_ROOT, 'point/js/point-pro.js'), 'utf8');
  const sandbox = {
    window: {},
    document: undefined,
    localStorage: { getItem: () => 'pt' },
    JSZip,
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(code, sandbox);

  const PointPro = sandbox.window.PointPro;
  const pngB64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
  PointPro.master = {
    enabled: true,
    accentColor: '#C43E1C',
    footerText: 'OfficeClone Rodape',
    showSlideNumber: true,
    logoDataUrl: `data:image/png;base64,${pngB64}`
  };

  const slides = [
    {
      id: 1,
      theme: 'light',
      transition: 'fade',
      speakerNotes: 'Notas verificadas do apresentador',
      html: '<h1>Titulo de Apresentacao</h1><p>Conteudo de teste PPTX</p>'
    }
  ];

  const blob = await PointPro.exportPptx(slides, 'ref_point');
  const buf = Buffer.from(await blob.arrayBuffer());
  fs.mkdirSync(SCRATCH_DIR, { recursive: true });
  fs.writeFileSync(path.join(SCRATCH_DIR, 'ref_point.pptx'), buf);

  const zip = await JSZip.loadAsync(buf);
  assert.ok(zip.file('ppt/media/image1.png'), 'Media must be written to ppt/media/image1.png');
  assert.equal(zip.file('ppt/image1.png'), null, 'Media must NOT be written directly under ppt/');

  const relsXml = await zip.file('ppt/slides/_rels/slide1.xml.rels').async('string');
  assert.match(relsXml, /Target="\.\.\/media\/image1\.png"/, 'Slide rels must point to ../media/image1.png');

  const slideXml = await zip.file('ppt/slides/slide1.xml').async('string');
  assert.match(slideXml, /<p:transition\b[\s\S]*<p:fade\/>/, 'Slide must include OOXML fade transition');

  const notesXml = await zip.file('ppt/notesSlides/notesSlide1.xml').async('string');
  assert.match(notesXml, /Notas verificadas do apresentador/, 'Notes XML must preserve speaker notes');
});
