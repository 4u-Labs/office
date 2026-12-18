import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');
const JSZip = require(path.join(OFFICE_ROOT, 'js/jszip.min.js'));

function makeXmlDomParser() {
  // Minimal XML DOMParser for visio page1.xml in Node tests
  return class {
    parseFromString(xml) {
      const parseNodes = (str, tag) => {
        const re = new RegExp(`<${tag}([^>]*)>([\\s\\S]*?)<\\/${tag}>|<${tag}([^>]*)\\/>`, 'g');
        const out = [];
        let m;
        while ((m = re.exec(str)) !== null) {
          const attrStr = m[1] || m[3] || '';
          const inner = m[2] || '';
          const attrs = {};
          attrStr.replace(/([a-zA-Z0-9_:]+)="([^"]*)"/g, (_, k, v) => { attrs[k] = v; });
          const children = [];
          const cellRe = /<Cell\s+([^>]*)\/>/g;
          let cm;
          while ((cm = cellRe.exec(inner)) !== null) {
            const cAttrs = {};
            cm[1].replace(/([a-zA-Z0-9_:]+)="([^"]*)"/g, (_, k, v) => { cAttrs[k] = v; });
            children.push({ tagName: 'Cell', getAttribute: (k) => cAttrs[k] ?? null });
          }
          const tm = inner.match(/<Text>([\s\S]*?)<\/Text>/);
          if (tm) children.push({ tagName: 'Text', textContent: tm[1] });
          out.push({
            tagName: tag,
            getAttribute: (k) => attrs[k] ?? null,
            children
          });
        }
        return out;
      };
      return {
        getElementsByTagName: (tag) => parseNodes(xml, tag)
      };
    }
  };
}

test('VisioClone VSDX export emits 2D Geometry, 1D connector Shapes matching Connects, 1080x700 coords, and round-trips', async () => {
  const code = fs.readFileSync(path.join(OFFICE_ROOT, 'visio/js/visio-engine.js'), 'utf8');
  const sandbox = {
    window: {},
    document: { getElementById: () => null },
    localStorage: { getItem: () => 'pt' },
    JSZip,
    DOMParser: makeXmlDomParser(),
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(code, sandbox);
  const VisioEngine = sandbox.window.VisioEngine;

  const diag = {
    title: 'Fluxo Teste',
    nodes: [
      { id: 'n1', shape: 'rect', x: 100, y: 100, w: 140, h: 60, fill: '#EFF6FF', stroke: '#2563EB', label: 'Inicio' },
      { id: 'n2', shape: 'diamond', x: 400, y: 200, w: 120, h: 80, fill: '#FEF3C7', stroke: '#D97706', label: 'Decisao' }
    ],
    edges: [
      { id: 'e1', from: 'n1', to: 'n2', label: 'Sim' }
    ]
  };

  VisioEngine.diagram = JSON.parse(JSON.stringify(diag));
  const gid = VisioEngine.groupNodes(['n1', 'n2'], 'Bloco');
  assert.ok(gid && VisioEngine.diagram.nodes.every(n => n.groupId === gid), 'groupNodes must assign groupId');
  VisioEngine.ungroupNodes(gid);
  assert.ok(VisioEngine.diagram.nodes.every(n => !n.groupId), 'ungroupNodes must clear groupId');

  const blob = await VisioEngine.exportVsdx(diag, 'fluxo_teste');
  const buf = Buffer.from(await blob.arrayBuffer());
  const zip = await JSZip.loadAsync(buf);

  const pageXml = await zip.file('visio/pages/page1.xml').async('string');
  assert.match(pageXml, /<Section N="Geometry" IX="0">/, '2D shapes must include Geometry section');
  assert.match(pageXml, /<Cell N="LocPinX"/, '2D shapes must include LocPinX');
  assert.match(pageXml, /<Shape ID="3" Type="Shape" NameU="Dynamic connector">/, 'Connector must have its own <Shape ID="3">');
  assert.match(pageXml, /<Connect FromSheet="3" FromCell="BeginX" ToSheet="1" ToCell="PinX"\/>/, 'Connect must reference Shape ID="3"');

  const pagesXml = await zip.file('visio/pages/pages.xml').async('string');
  assert.match(pagesXml, /V="11\.2500"/, 'PageWidth must match 1080px (11.2500 in)');
  assert.match(pagesXml, /V="7\.2917"/, 'PageHeight must match 700px (7.2917 in)');

  const imported = await VisioEngine.importVsdxBuffer(buf, 'Reimportado');
  assert.equal(imported.nodes.length, 2, 'VSDX import must recover 2 nodes');
  assert.equal(imported.edges.length, 1, 'VSDX import must recover 1 connector edge');
  assert.ok(Math.abs(imported.nodes[0].x - 100) <= 2, 'Node X coordinate must round-trip accurately');
  assert.ok(Math.abs(imported.nodes[0].y - 100) <= 2, 'Node Y coordinate must round-trip accurately');
  assert.equal(imported.edges[0].label, 'Sim', 'Connector label must round-trip');
});
