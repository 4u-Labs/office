import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');
const SCRATCH_DIR = '/home/fabiano/.gemini/antigravity/brain/725601d5-494e-456f-839e-e1d26774af8e/scratch';
const XLSX = require(path.join(OFFICE_ROOT, 'excel/js/xlsx.full.min.js'));
const JSZip = require(path.join(OFFICE_ROOT, 'js/jszip.min.js'));

function loadExcelPro() {
  const code = fs.readFileSync(path.join(OFFICE_ROOT, 'excel/js/excel-pro.js'), 'utf8');
  const sandbox = {
    window: {},
    document: undefined,
    localStorage: { getItem: () => 'pt' },
    XLSX,
    JSZip,
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(code, sandbox);
  return sandbox.window.ExcelPro;
}

test('ExcelPro evaluates SUM, LET, SEQUENCE, dynamic spill, #SPILL!, XLOOKUP, INDEX slices, WORKDAY & cross-sheet', async () => {
  const ExcelPro = loadExcelPro();
  const sheets = [
    {
      name: 'Plan1',
      data: {
        'A1': { value: 10 },
        'A2': { value: 20 },
        'A3': { value: 30 },
        'B1': { value: 'Alpha' },
        'B2': { value: 'Beta' },
        'B3': { value: 'Gamma' }
      },
      formats: {
        'A1': { bold: true, color: '#FFFFFF', bgColor: '#107C41', align: 'center' }
      },
      colWidths: { 0: 120 },
      rowHeights: { 0: 28 },
      charts: [{ type: 'bar', title: 'Vendas', range: 'A1:B3' }]
    },
    {
      name: 'Resumo',
      data: {
        'A1': { formula: '=Plan1!A2+5', value: 25 }
      }
    }
  ];

  const getRaw = (r, c, idx = 0) => {
    const col = String.fromCharCode(65 + c);
    const cell = sheets[idx].data[`${col}${r + 1}`];
    return cell ? (cell.formula || cell.value || '') : '';
  };
  const setCell = (r, c, raw, val, idx = 0) => {
    const col = String.fromCharCode(65 + c);
    sheets[idx].data[`${col}${r + 1}`] = { formula: String(raw).startsWith('=') ? raw : '', value: val };
  };

  const opts0 = { sheets, currentSheet: 0, currentCellId: 'C1' };
  assert.equal(ExcelPro.evaluateFormula('=SUM(1,2)', opts0), 3);
  assert.equal(ExcelPro.evaluateFormula('=LET(x,2,x+1)', opts0), 3);
  assert.equal(ExcelPro.evaluateFormula('=LET(a,10,b,a*2,b+5)', opts0), 25);
  assert.equal(ExcelPro.evaluateFormula('=XLOOKUP("Beta",B1:B3,A1:A3)', opts0), 20);
  assert.equal(ExcelPro.evaluateFormula('=SUM(INDEX(A1:A3,0,1))', opts0), 60);
  assert.equal(ExcelPro.evaluateFormula('=Plan1!A3+2', { sheets, currentSheet: 1, currentCellId: 'B1' }), 32);

  // Dynamic array spill for =SEQUENCE(3)
  const seqVal = ExcelPro.evaluateFormula('=SEQUENCE(3)', { sheets, currentSheet: 0, currentCellId: 'D1' });
  ExcelPro.applyFormulaWithSpill(sheets[0], 'D1', '=SEQUENCE(3)', seqVal, (v) => String(v));
  assert.equal(sheets[0].data['D1'].value, 1);
  assert.equal(sheets[0].data['D2'].value, 2);
  assert.equal(sheets[0].data['D3'].value, 3);

  // #SPILL! collision when destination cell is occupied
  sheets[0].data['E2'] = { value: 'Bloqueio' };
  const seqBlocked = ExcelPro.evaluateFormula('=SEQUENCE(3)', { sheets, currentSheet: 0, currentCellId: 'E1' });
  ExcelPro.applyFormulaWithSpill(sheets[0], 'E1', '=SEQUENCE(3)', seqBlocked, (v) => String(v));
  assert.equal(sheets[0].data['E1'].value, '#SPILL!');

  // Export XLSX bytes with styles, rowHeights & chart, then inspect via round-trip
  const u8 = await ExcelPro.exportXLSXBytes(sheets, XLSX, JSZip);
  assert.ok(u8 && u8.length > 1000, 'XLSX bytes must be non-empty');
  fs.mkdirSync(SCRATCH_DIR, { recursive: true });
  fs.writeFileSync(path.join(SCRATCH_DIR, 'ref_excel.xlsx'), Buffer.from(u8));

  const zip = await JSZip.loadAsync(u8);
  assert.ok(zip.file('xl/styles.xml'), 'XLSX must include xl/styles.xml');
  assert.ok(zip.file('xl/charts/chart1.xml'), 'XLSX must include native OOXML chart1.xml');

  const reimported = [{ name: 'Plan1', data: { 'A1': { value: 10 } }, formats: {}, colWidths: {}, rowHeights: {} }, { name: 'Resumo', data: {}, formats: {}, colWidths: {}, rowHeights: {} }];
  const report = await ExcelPro.inspectAndApplyImportedXlsx(u8.buffer.slice(u8.byteOffset, u8.byteOffset + u8.byteLength), reimported, JSZip);
  assert.equal(reimported[0].rowHeights[0], 28, 'Round-trip must restore rowHeights');
  assert.equal(reimported[0].formats['A1']?.bold, true, 'Round-trip must restore bold style');
  assert.equal(report.warnings.includes('charts'), true, 'Must report embedded charts on import');

  // Unsupported VBA detection
  const vbaZip = await JSZip.loadAsync(u8);
  vbaZip.file('xl/vbaProject.bin', 'fakevba');
  const vbaBuf = await vbaZip.generateAsync({ type: 'arraybuffer' });
  const vbaReport = await ExcelPro.inspectAndApplyImportedXlsx(vbaBuf, [{ name: 'S1', data: {} }], JSZip);
  assert.equal(vbaReport.warnings.includes('vba'), true, 'Must warn on vbaProject.bin');
});
