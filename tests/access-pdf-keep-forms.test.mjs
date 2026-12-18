import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');
const SCRATCH_DIR = '/home/fabiano/.gemini/antigravity/brain/725601d5-494e-456f-839e-e1d26774af8e/scratch';

test('AccessClone SQL parser, JOIN/ORDER BY, NULL agg & PK/FK referential integrity', () => {
  const code = fs.readFileSync(path.join(OFFICE_ROOT, 'access/js/access-engine.js'), 'utf8');
  const sandbox = { window: {}, console };
  sandbox.window = sandbox;
  vm.runInNewContext(code, sandbox);
  const AccessEngine = sandbox.window.AccessEngine;

  const db = AccessEngine.createStarterDb();

  // Quoted OR / parens must not break parser
  AccessEngine.executeSql(db, "INSERT INTO clientes (id, nome, cidade, email) VALUES (4, 'A or B (SP)', 'São Paulo', 'a@b.com')");
  const q1 = AccessEngine.executeSql(db, "SELECT id, nome FROM clientes WHERE nome = 'A or B (SP)'");
  assert.equal(q1.rows.length, 1);

  // Expression UPDATE
  AccessEngine.executeSql(db, 'UPDATE produtos SET preco = preco * 1.1 WHERE id = 10');
  const q2 = AccessEngine.executeSql(db, 'SELECT preco FROM produtos WHERE id = 10');
  assert.ok(Math.abs(q2.rows[0].preco - 5940) < 1e-6);

  // Empty aggregate returns NULL, not 0
  const q3 = AccessEngine.executeSql(db, 'SELECT SUM(preco) AS total FROM produtos WHERE id = 9999');
  assert.equal(q3.rows[0].total, null);

  // ORDER BY on non-projected column
  const q4 = AccessEngine.executeSql(db, 'SELECT nome FROM produtos ORDER BY preco DESC');
  assert.equal(q4.rows[0].nome, 'Notebook Pro 15');

  // PK duplicate rejected
  assert.throws(() => {
    AccessEngine.executeSql(db, "INSERT INTO clientes (id, nome) VALUES (1, 'Dup')");
  }, /chave prim/i);

  // FK violation on INSERT rejected
  assert.throws(() => {
    AccessEngine.executeSql(db, "INSERT INTO pedidos (id, cliente_id, produto_id, qtd) VALUES (999, 8888, 10, 1)");
  }, /chave estrangeira/i);

  // FK violation on DELETE parent rejected
  assert.throws(() => {
    AccessEngine.executeSql(db, 'DELETE FROM clientes WHERE id = 1');
  }, /Integridade referencial/i);
});

test('FreePDF honest visual-signature labels, TLS verification & vector pdf-lib export', async () => {
  const idxHtml = fs.readFileSync(path.join(OFFICE_ROOT, 'freepdf/index.php'), 'utf8');
  assert.match(idxHtml, /Assinatura Visual \(Imagem\)/);
  assert.match(idxHtml, /CURLOPT_SSL_VERIFYPEER,\s*true/);
  assert.equal(/CURLOPT_SSL_VERIFYPEER,\s*false/i.test(idxHtml), false);
  assert.match(idxHtml, /PDFLib\.PDFDocument\.load\(currentPdfBytes\.slice\(0\)\)/, 'downloadModifiedNativePdf must load original PDF bytes via pdf-lib instead of full-page PNG rasterization');
  assert.match(idxHtml, /pdfPage\.drawText\(/, 'FreePDF must draw vector text annotations');
});

test('KeepAi app-v46.js removes hardcoded email fallback, clones edit modal, awaits tx, and tracks tombstones', () => {
  const src = fs.readFileSync(path.join(OFFICE_ROOT, 'keepai/app-v46.js'), 'utf8');
  assert.equal(src.includes("|| 'fbr4g4@gmail.com'"), false, 'Must not fallback backup email to personal address');
  assert.match(src, /state\.editingNote\s*=\s*JSON\.parse\(JSON\.stringify\(note\)\)/, 'openEditModal must clone note');
  assert.match(src, /tx\.oncomplete\s*=\s*\(\)\s*=>\s*resolve\(true\)/, 'OfflineStore.saveNotes must await tx.oncomplete');
  assert.match(src, /keepai_deleted_ids/, 'Must persist deletion tombstones');
  assert.match(src, /await OfflineStore\.clearNotes\(\)/, 'Logout must clear IndexedDB notes');
});

test('FormsClone CSV formula escaping & server-side required/quiz/ID validation', () => {
  const formsJs = fs.readFileSync(path.join(OFFICE_ROOT, 'forms/js/forms-app.js'), 'utf8');
  const sandbox = {
    window: {},
    localStorage: { getItem: () => 'pt' },
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(formsJs, sandbox);
  const FormsApp = sandbox.window.FormsApp;

  assert.equal(FormsApp._sanitizeCsvCell('=CMD("calc")'), `"'=CMD(""calc"")"`);
  assert.equal(FormsApp._sanitizeCsvCell('+1+1'), `"'+1+1"`);
  assert.equal(FormsApp._sanitizeCsvCell('Normal'), `"Normal"`);

  const formsPhp = fs.readFileSync(path.join(OFFICE_ROOT, 'forms/api/forms.php'), 'utf8');
  assert.match(formsPhp, /Invalid form ID format/);
  assert.match(formsPhp, /guest_id = CASE WHEN \? IS NOT NULL THEN NULL ELSE guest_id END/);
  assert.match(formsPhp, /sort\(\$arr\)/);
});
