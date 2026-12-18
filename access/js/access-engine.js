/**
 * AccessClone Relational SQL Engine v2.0 — Pure-JS Table/PK/FK Storage,
 * Full SQL (CREATE/DROP/INSERT/UPDATE/DELETE/SELECT/JOIN/WHERE/GROUP BY/ORDER BY/LIMIT/Aggregates),
 * Starter Loja 4U DB, CSV/SQL Export & Import.
 */
(function (global) {
    'use strict';

    function clone(o) { return JSON.parse(JSON.stringify(o)); }

    function parseScalar(tok) {
        const t = String(tok || '').trim();
        if ((t.startsWith("'") && t.endsWith("'")) || (t.startsWith('"') && t.endsWith('"'))) {
            return t.slice(1, -1).replace(/''/g, "'");
        }
        if (/^null$/i.test(t)) return null;
        if (/^true$/i.test(t)) return true;
        if (/^false$/i.test(t)) return false;
        if (/^-?\d+(\.\d+)?$/.test(t)) return Number(t);
        return t;
    }

    function splitArgsRespectingQuotes(str) {
        const res = [];
        let cur = '';
        let quote = null;
        let depth = 0;
        for (let i = 0; i < str.length; i++) {
            const ch = str[i];
            if (quote) {
                cur += ch;
                if (ch === quote && str[i + 1] !== quote) quote = null;
                else if (ch === quote && str[i + 1] === quote) { cur += str[++i]; }
            } else if (ch === "'" || ch === '"') {
                quote = ch;
                cur += ch;
            } else if (ch === '(') {
                depth++;
                cur += ch;
            } else if (ch === ')') {
                depth = Math.max(0, depth - 1);
                cur += ch;
            } else if (ch === ',' && depth === 0) {
                res.push(cur.trim());
                cur = '';
            } else {
                cur += ch;
            }
        }
        if (cur.trim() !== '') res.push(cur.trim());
        return res;
    }

    function resolveColVal(row, expr) {
        const key = String(expr || '').trim();
        if (!key) return undefined;
        // Arithmetic expression e.g. p.qtd * pr.preco
        const arith = key.match(/^(.+?)\s*([*+\-/])\s*(.+)$/);
        if (arith && !key.startsWith("'")) {
            const a = Number(resolveColVal(row, arith[1])) || 0;
            const b = Number(resolveColVal(row, arith[3])) || 0;
            if (arith[2] === '*') return a * b;
            if (arith[2] === '/') return b !== 0 ? a / b : 0;
            if (arith[2] === '+') return a + b;
            if (arith[2] === '-') return a - b;
        }
        if (/^['"]/.test(key) || /^-?\d+(\.\d+)?$/.test(key)) return parseScalar(key);
        if (key in row) return row[key];
        const lower = key.toLowerCase();
        for (const k of Object.keys(row)) {
            if (k.toLowerCase() === lower) return row[k];
        }
        if (!key.includes('.')) {
            const suffix = '.' + lower;
            for (const k of Object.keys(row)) {
                if (k.toLowerCase().endsWith(suffix)) return row[k];
            }
        }
        return undefined;
    }

    function splitLogicalRespectingQuotes(str, kw) {
        const parts = [];
        let cur = '';
        let quote = null;
        let depth = 0;
        const re = new RegExp('^\\s+' + kw + '\\s+', 'i');
        for (let i = 0; i < str.length; i++) {
            const ch = str[i];
            if (quote) {
                cur += ch;
                if (ch === quote && str[i + 1] !== quote) quote = null;
                else if (ch === quote && str[i + 1] === quote) cur += str[++i];
                continue;
            }
            if (ch === "'" || ch === '"') { quote = ch; cur += ch; continue; }
            if (ch === '(') { depth++; cur += ch; continue; }
            if (ch === ')') { depth = Math.max(0, depth - 1); cur += ch; continue; }
            if (depth === 0) {
                const sub = str.slice(i);
                const m = sub.match(re);
                if (m && cur.trim() !== '') {
                    parts.push(cur.trim());
                    cur = '';
                    i += m[0].length - 1;
                    continue;
                }
            }
            cur += ch;
        }
        if (cur.trim() !== '') parts.push(cur.trim());
        return parts;
    }

    function extractTuplesRespectingQuotes(str) {
        const tuples = [];
        let i = 0;
        while (i < str.length) {
            while (i < str.length && str[i] !== '(') i++;
            if (i >= str.length) break;
            i++; // skip '('
            let depth = 1;
            let quote = null;
            let inner = '';
            while (i < str.length && depth > 0) {
                const ch = str[i];
                if (quote) {
                    inner += ch;
                    if (ch === quote && str[i + 1] !== quote) quote = null;
                    else if (ch === quote && str[i + 1] === quote) inner += str[++i];
                } else if (ch === "'" || ch === '"') {
                    quote = ch;
                    inner += ch;
                } else if (ch === '(') {
                    depth++;
                    inner += ch;
                } else if (ch === ')') {
                    depth--;
                    if (depth > 0) inner += ch;
                } else {
                    inner += ch;
                }
                i++;
            }
            if (depth === 0) tuples.push(inner);
        }
        return tuples;
    }

    function evalCondition(row, condStr) {
        const s = String(condStr || '').trim();
        if (!s) return true;
        // Split on OR at top level respecting quotes & parens
        const orParts = splitLogicalRespectingQuotes(s, 'OR');
        if (orParts.length > 1) return orParts.some(p => evalCondition(row, p));
        // Split on AND at top level respecting quotes & parens
        const andParts = splitLogicalRespectingQuotes(s, 'AND');
        if (andParts.length > 1) return andParts.every(p => evalCondition(row, p));

        let m;
        if ((m = s.match(/^(.+?)\s+IS\s+NOT\s+NULL$/i))) return resolveColVal(row, m[1]) != null;
        if ((m = s.match(/^(.+?)\s+IS\s+NULL$/i))) return resolveColVal(row, m[1]) == null;
        if ((m = s.match(/^(.+?)\s+IN\s*\((.+)\)$/i))) {
            const v = resolveColVal(row, m[1]);
            const list = splitArgsRespectingQuotes(m[2]).map(parseScalar);
            return list.some(x => x == v);
        }
        if ((m = s.match(/^(.+?)\s+LIKE\s+(.+)$/i))) {
            const v = String(resolveColVal(row, m[1]) ?? '');
            const pat = String(parseScalar(m[2])).replace(/[.*+?^${}()|[\]\\]/g, '\\$&').replace(/%/g, '.*').replace(/_/g, '.');
            return new RegExp('^' + pat + '$', 'i').test(v);
        }
        if ((m = s.match(/^(.+?)\s*(=|!=|<>|<=|>=|<|>)\s*(.+)$/))) {
            const lv = resolveColVal(row, m[1]);
            const rv = resolveColVal(row, m[3]);
            const op = m[2];
            if (op === '=') return lv == rv;
            if (op === '!=' || op === '<>') return lv != rv;
            const ln = Number(lv), rn = Number(rv);
            const bothNum = !isNaN(ln) && !isNaN(rn) && lv !== '' && rv !== '';
            const a = bothNum ? ln : String(lv ?? '');
            const b = bothNum ? rn : String(rv ?? '');
            if (op === '<') return a < b;
            if (op === '<=') return a <= b;
            if (op === '>') return a > b;
            if (op === '>=') return a >= b;
        }
        return true;
    }

    const AccessEngine = {
        createStarterDb() {
            return {
                name: 'Loja_4U',
                tables: {
                    clientes: {
                        name: 'clientes',
                        x: 60, y: 60,
                        columns: [
                            { name: 'id', type: 'INTEGER', pk: true },
                            { name: 'nome', type: 'TEXT', pk: false },
                            { name: 'cidade', type: 'TEXT', pk: false },
                            { name: 'email', type: 'TEXT', pk: false }
                        ],
                        rows: [
                            { id: 1, nome: 'Ana Silva', cidade: 'São Paulo', email: 'ana@4u.ia.br' },
                            { id: 2, nome: 'Bruno Costa', cidade: 'Curitiba', email: 'bruno@empresa.com' },
                            { id: 3, nome: 'Carla Mendes', cidade: 'Belo Horizonte', email: 'carla@tech.io' }
                        ]
                    },
                    produtos: {
                        name: 'produtos',
                        x: 560, y: 60,
                        columns: [
                            { name: 'id', type: 'INTEGER', pk: true },
                            { name: 'nome', type: 'TEXT', pk: false },
                            { name: 'categoria', type: 'TEXT', pk: false },
                            { name: 'preco', type: 'REAL', pk: false }
                        ],
                        rows: [
                            { id: 10, nome: 'Notebook Pro 15', categoria: 'Hardware', preco: 5400 },
                            { id: 11, nome: 'Licença OfficeClone', categoria: 'Software', preco: 299 },
                            { id: 12, nome: 'Monitor 27 4K', categoria: 'Hardware', preco: 2100 }
                        ]
                    },
                    pedidos: {
                        name: 'pedidos',
                        x: 310, y: 260,
                        columns: [
                            { name: 'id', type: 'INTEGER', pk: true },
                            { name: 'cliente_id', type: 'INTEGER', pk: false, fk: 'clientes.id' },
                            { name: 'produto_id', type: 'INTEGER', pk: false, fk: 'produtos.id' },
                            { name: 'qtd', type: 'INTEGER', pk: false },
                            { name: 'data', type: 'DATE', pk: false }
                        ],
                        rows: [
                            { id: 101, cliente_id: 1, produto_id: 10, qtd: 2, data: '2026-11-10' },
                            { id: 102, cliente_id: 1, produto_id: 11, qtd: 5, data: '2026-11-12' },
                            { id: 103, cliente_id: 2, produto_id: 12, qtd: 1, data: '2026-11-15' },
                            { id: 104, cliente_id: 3, produto_id: 10, qtd: 1, data: '2026-11-18' }
                        ]
                    }
                },
                savedQueries: [
                    {
                        name: 'Faturamento por Cliente (JOIN)',
                        sql: 'SELECT c.nome AS cliente, c.cidade, SUM(p.qtd * pr.preco) AS total_vendas FROM pedidos p INNER JOIN clientes c ON p.cliente_id = c.id INNER JOIN produtos pr ON p.produto_id = pr.id GROUP BY c.nome, c.cidade ORDER BY total_vendas DESC'
                    },
                    {
                        name: 'Produtos acima de R$ 500',
                        sql: 'SELECT nome, categoria, preco FROM produtos WHERE preco >= 500 ORDER BY preco DESC'
                    }
                ]
            };
        },

        executeSql(db, rawSql) {
            const sql = String(rawSql || '').trim().replace(/;+\s*$/, '');
            if (!sql) throw new Error('Consulta SQL vazia.');

            // 1. CREATE TABLE
            let m;
            if ((m = sql.match(/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?([a-zA-Z_][a-zA-Z0-9_]*)\s*\(([\s\S]+)\)$/i))) {
                const tName = m[1];
                const colDefs = splitArgsRespectingQuotes(m[2]).map(cd => {
                    const parts = cd.trim().split(/\s+/);
                    const cName = parts[0].replace(/[`"\[\]]/g, '');
                    const cType = (parts[1] || 'TEXT').toUpperCase();
                    const isPk = /PRIMARY\s+KEY/i.test(cd);
                    const fkMatch = cd.match(/REFERENCES\s+([a-zA-Z_][a-zA-Z0-9_]*)\s*\(\s*([a-zA-Z_][a-zA-Z0-9_]*)\s*\)/i);
                    const col = { name: cName, type: cType, pk: isPk };
                    if (fkMatch) col.fk = `${fkMatch[1]}.${fkMatch[2]}`;
                    return col;
                });
                const idx = Object.keys(db.tables).length;
                db.tables[tName] = {
                    name: tName,
                    x: 80 + (idx % 3) * 260,
                    y: 60 + Math.floor(idx / 3) * 200,
                    columns: colDefs,
                    rows: []
                };
                return { type: 'ddl', message: `Tabela '${tName}' criada com ${colDefs.length} colunas.`, columns: [], rows: [] };
            }

            // 2. DROP TABLE
            if ((m = sql.match(/^DROP\s+TABLE\s+(?:IF\s+EXISTS\s+)?([a-zA-Z_][a-zA-Z0-9_]*)$/i))) {
                const tName = m[1];
                delete db.tables[tName];
                return { type: 'ddl', message: `Tabela '${tName}' removida.`, columns: [], rows: [] };
            }

            // 3. INSERT INTO
            if ((m = sql.match(/^INSERT\s+INTO\s+([a-zA-Z_][a-zA-Z0-9_]*)\s*(?:\(([^)]+)\))?\s*VALUES\s*([\s\S]+)$/i))) {
                const tName = m[1];
                const tbl = db.tables[tName];
                if (!tbl) throw new Error(`Tabela '${tName}' não encontrada.`);
                const colNames = m[2]
                    ? splitArgsRespectingQuotes(m[2]).map(c => c.replace(/[`"\[\]]/g, '').trim())
                    : tbl.columns.map(c => c.name);
                const tuples = extractTuplesRespectingQuotes(m[3]);
                if (!tuples.length) throw new Error('Nenhuma tupla de valores válida em INSERT.');
                const pendingRows = [];
                tuples.forEach(inner => {
                    const vals = splitArgsRespectingQuotes(inner).map(parseScalar);
                    const row = {};
                    tbl.columns.forEach(c => { row[c.name] = null; });
                    colNames.forEach((cn, idx) => { row[cn] = vals[idx] !== undefined ? vals[idx] : null; });
                    const pkCol = tbl.columns.find(c => c.pk);
                    if (pkCol && (row[pkCol.name] === null || row[pkCol.name] === undefined || row[pkCol.name] === '')) {
                        const maxId = tbl.rows.concat(pendingRows).reduce((mx, r) => Math.max(mx, Number(r[pkCol.name]) || 0), 0);
                        row[pkCol.name] = maxId + 1;
                    }
                    this.validateRowConstraints(db, tbl, row, -1, pendingRows);
                    pendingRows.push(row);
                });
                pendingRows.forEach(r => tbl.rows.push(r));
                return { type: 'dml', message: `${pendingRows.length} registro(s) inserido(s) em '${tName}'.`, affected: pendingRows.length, columns: [], rows: [] };
            }

            // 4. UPDATE
            if ((m = sql.match(/^UPDATE\s+([a-zA-Z_][a-zA-Z0-9_]*)\s+SET\s+([\s\S]+?)(?:\s+WHERE\s+([\s\S]+))?$/i))) {
                const tName = m[1];
                const tbl = db.tables[tName];
                if (!tbl) throw new Error(`Tabela '${tName}' não encontrada.`);
                const assigns = splitArgsRespectingQuotes(m[2]).map(a => {
                    const eq = a.indexOf('=');
                    return { col: a.slice(0, eq).trim(), expr: a.slice(eq + 1).trim() };
                });
                const whereExpr = m[3] || '';
                let updated = 0;
                tbl.rows.forEach((r, rIdx) => {
                    if (!whereExpr || evalCondition(r, whereExpr)) {
                        const cand = clone(r);
                        assigns.forEach(a => { cand[a.col] = resolveColVal(r, a.expr); });
                        this.validateRowConstraints(db, tbl, cand, rIdx);
                        Object.assign(r, cand);
                        updated++;
                    }
                });
                return { type: 'dml', message: `${updated} registro(s) atualizado(s) em '${tName}'.`, affected: updated, columns: [], rows: [] };
            }

            // 5. DELETE FROM
            if ((m = sql.match(/^DELETE\s+FROM\s+([a-zA-Z_][a-zA-Z0-9_]*)(?:\s+WHERE\s+([\s\S]+))?$/i))) {
                const tName = m[1];
                const tbl = db.tables[tName];
                if (!tbl) throw new Error(`Tabela '${tName}' não encontrada.`);
                const whereExpr = m[2] || '';
                const toDelete = whereExpr ? tbl.rows.filter(r => evalCondition(r, whereExpr)) : tbl.rows.slice();
                this.validateDeleteConstraints(db, tName, toDelete);
                const before = tbl.rows.length;
                tbl.rows = whereExpr ? tbl.rows.filter(r => !evalCondition(r, whereExpr)) : [];
                const removed = before - tbl.rows.length;
                return { type: 'dml', message: `${removed} registro(s) removido(s) de '${tName}'.`, affected: removed, columns: [], rows: [] };
            }

            // 6. SELECT
            const selMatch = sql.match(/^SELECT\s+([\s\S]+?)\s+FROM\s+([a-zA-Z_][a-zA-Z0-9_]*)(?:\s+(?:AS\s+)?([a-zA-Z_][a-zA-Z0-9_]*))?([\s\S]*)$/i);
            if (!selMatch) throw new Error('Sintaxe SQL não reconhecida.');

            const selectRaw = selMatch[1].trim();
            const baseTableName = selMatch[2];
            const baseTbl = db.tables[baseTableName];
            if (!baseTbl) throw new Error(`Tabela '${baseTableName}' não encontrada.`);
            const baseAlias = (selMatch[3] && !/^(INNER|LEFT|WHERE|GROUP|ORDER|LIMIT)$/i.test(selMatch[3])) ? selMatch[3] : baseTableName;
            let rest = (selMatch[3] && /^(INNER|LEFT|WHERE|GROUP|ORDER|LIMIT)$/i.test(selMatch[3])) ? (selMatch[3] + ' ' + selMatch[4]) : selMatch[4];
            rest = rest.trim();

            // Build initial joined rows with namespace keys
            let workingRows = baseTbl.rows.map(r => {
                const nr = {};
                Object.entries(r).forEach(([k, v]) => {
                    nr[k] = v;
                    nr[`${baseAlias}.${k}`] = v;
                    nr[`${baseTableName}.${k}`] = v;
                });
                return nr;
            });

            // Handle JOIN clauses sequentially
            const joinRe = /^(INNER|LEFT)?\s*JOIN\s+([a-zA-Z_][a-zA-Z0-9_]*)(?:\s+(?:AS\s+)?([a-zA-Z_][a-zA-Z0-9_]*))?\s+ON\s+([^\s]+)\s*=\s*([^\s]+)/i;
            while (true) {
                const jm = rest.match(joinRe);
                if (!jm) break;
                const isLeft = /^LEFT$/i.test(jm[1] || '');
                const jName = jm[2];
                const jTbl = db.tables[jName];
                if (!jTbl) throw new Error(`Tabela JOIN '${jName}' não encontrada.`);
                const jAlias = (jm[3] && !/^(INNER|LEFT|WHERE|GROUP|ORDER|LIMIT)$/i.test(jm[3])) ? jm[3] : jName;
                const onLeft = jm[4].trim();
                const onRight = jm[5].trim();
                rest = rest.slice(jm[0].length).trim();

                const nextRows = [];
                workingRows.forEach(wr => {
                    let matched = false;
                    jTbl.rows.forEach(jr => {
                        const cand = Object.assign({}, wr);
                        Object.entries(jr).forEach(([k, v]) => {
                            if (!(k in cand)) cand[k] = v;
                            cand[`${jAlias}.${k}`] = v;
                            cand[`${jName}.${k}`] = v;
                        });
                        if (resolveColVal(cand, onLeft) == resolveColVal(cand, onRight)) {
                            nextRows.push(cand);
                            matched = true;
                        }
                    });
                    if (!matched && isLeft) {
                        const cand = Object.assign({}, wr);
                        jTbl.columns.forEach(c => {
                            cand[`${jAlias}.${c.name}`] = null;
                            cand[`${jName}.${c.name}`] = null;
                        });
                        nextRows.push(cand);
                    }
                });
                workingRows = nextRows;
            }

            // Parse WHERE, GROUP BY, ORDER BY, LIMIT
            let whereStr = '', groupStr = '', orderStr = '', limitNum = null;
            const lm = rest.match(/\s*LIMIT\s+(\d+)\s*$/i);
            if (lm) { limitNum = parseInt(lm[1], 10); rest = rest.slice(0, rest.length - lm[0].length).trim(); }
            const om = rest.match(/(?:^|\s+)ORDER\s+BY\s+([\s\S]+)$/i);
            if (om) { orderStr = om[1].trim(); rest = rest.slice(0, rest.length - om[0].length).trim(); }
            const gm = rest.match(/(?:^|\s+)GROUP\s+BY\s+([\s\S]+)$/i);
            if (gm) { groupStr = gm[1].trim(); rest = rest.slice(0, rest.length - gm[0].length).trim(); }
            const wm = rest.match(/^WHERE\s+([\s\S]+)$/i);
            if (wm) { whereStr = wm[1].trim(); }

            if (whereStr) {
                workingRows = workingRows.filter(r => evalCondition(r, whereStr));
            }

            // Projection specs
            let projSpecs;
            if (selectRaw === '*') {
                const seenAliases = new Set();
                const allKeys = workingRows[0]
                    ? Object.keys(workingRows[0]).filter(k => k.includes('.'))
                    : baseTbl.columns.map(c => `${baseAlias}.${c.name}`);
                const orderedSpecs = [];
                allKeys.forEach(k => {
                    const [tPrefix, colPart] = k.split('.');
                    if (tPrefix === baseTableName && baseAlias !== baseTableName) return;
                    const alias = seenAliases.has(colPart) ? k : colPart;
                    if (!seenAliases.has(alias)) {
                        seenAliases.add(alias);
                        orderedSpecs.push({ expr: k, alias });
                    }
                });
                projSpecs = orderedSpecs;
            } else {
                projSpecs = splitArgsRespectingQuotes(selectRaw).map(item => {
                    const am = item.match(/^([\s\S]+?)\s+AS\s+([a-zA-Z_][a-zA-Z0-9_]*)$/i);
                    const expr = am ? am[1].trim() : item.trim();
                    const alias = am ? am[2].trim() : expr.replace(/^[a-zA-Z0-9_]+\./, '');
                    return { expr, alias };
                });
            }

            const hasAggregate = projSpecs.some(p => /^(COUNT|SUM|AVG|MIN|MAX)\s*\(/i.test(p.expr));

            const computeAgg = (grpRows, expr) => {
                const am = expr.match(/^(COUNT|SUM|AVG|MIN|MAX)\s*\(([\s\S]+)\)$/i);
                if (!am) return grpRows.length ? resolveColVal(grpRows[0], expr) : null;
                const fn = am[1].toUpperCase();
                const inner = am[2].trim();
                if (fn === 'COUNT') {
                    if (inner === '*') return grpRows.length;
                    return grpRows.filter(r => resolveColVal(r, inner) != null).length;
                }
                const vals = grpRows.map(r => resolveColVal(r, inner)).filter(v => v !== null && v !== undefined && v !== '' && !isNaN(Number(v))).map(Number);
                if (!vals.length) return null;
                if (fn === 'SUM') return Math.round(vals.reduce((a, b) => a + b, 0) * 1e6) / 1e6;
                if (fn === 'AVG') return Math.round((vals.reduce((a, b) => a + b, 0) / vals.length) * 1e6) / 1e6;
                if (fn === 'MIN') return Math.min(...vals);
                if (fn === 'MAX') return Math.max(...vals);
                return null;
            };

            let resultRows = [];
            if (groupStr || hasAggregate) {
                const groupCols = groupStr ? splitArgsRespectingQuotes(groupStr) : [];
                const buckets = new Map();
                workingRows.forEach(r => {
                    const gKey = groupCols.length ? JSON.stringify(groupCols.map(gc => resolveColVal(r, gc))) : '__ALL__';
                    if (!buckets.has(gKey)) buckets.set(gKey, []);
                    buckets.get(gKey).push(r);
                });
                if (!buckets.size && !groupCols.length) buckets.set('__ALL__', []);
                buckets.forEach(grpRows => {
                    const out = {};
                    projSpecs.forEach(p => { out[p.alias] = computeAgg(grpRows, p.expr); });
                    if (grpRows[0]) Object.defineProperty(out, '__raw', { value: grpRows[0], enumerable: false });
                    resultRows.push(out);
                });
            } else {
                resultRows = workingRows.map(r => {
                    const out = {};
                    projSpecs.forEach(p => { out[p.alias] = resolveColVal(r, p.expr); });
                    Object.defineProperty(out, '__raw', { value: r, enumerable: false });
                    return out;
                });
            }

            if (orderStr) {
                const ordParts = splitArgsRespectingQuotes(orderStr).map(o => {
                    const om2 = o.match(/^(.+?)\s+(ASC|DESC)$/i);
                    return {
                        rawCol: (om2 ? om2[1] : o).trim(),
                        col: (om2 ? om2[1] : o).trim().replace(/^[a-zA-Z0-9_]+\./, ''),
                        dir: (om2 && /DESC/i.test(om2[2])) ? -1 : 1
                    };
                });
                resultRows.sort((a, b) => {
                    for (const op of ordParts) {
                        let va = resolveColVal(a, op.col);
                        if (va === undefined && a.__raw) va = resolveColVal(a.__raw, op.rawCol);
                        let vb = resolveColVal(b, op.col);
                        if (vb === undefined && b.__raw) vb = resolveColVal(b.__raw, op.rawCol);
                        if (va === vb) continue;
                        const na = Number(va), nb = Number(vb);
                        if (!isNaN(na) && !isNaN(nb)) return (na - nb) * op.dir;
                        return String(va ?? '').localeCompare(String(vb ?? '')) * op.dir;
                    }
                    return 0;
                });
            }

            if (limitNum !== null && limitNum >= 0) {
                resultRows = resultRows.slice(0, limitNum);
            }

            return {
                type: 'select',
                columns: projSpecs.map(p => p.alias),
                rows: resultRows
            };
        },

        validateRowConstraints(db, tbl, row, skipRowIndex = -1, extraRows = []) {
            if (!tbl || !Array.isArray(tbl.columns)) return;
            const pkCol = tbl.columns.find(c => c.pk);
            if (pkCol) {
                const pkVal = row[pkCol.name];
                if (pkVal === null || pkVal === undefined || pkVal === '') {
                    throw new Error(`Chave primária '${tbl.name}.${pkCol.name}' não pode ser nula.`);
                }
                const conflictExisting = tbl.rows.some((r, idx) => idx !== skipRowIndex && r[pkCol.name] == pkVal);
                const conflictPending = extraRows.some(r => r[pkCol.name] == pkVal);
                if (conflictExisting || conflictPending) {
                    throw new Error(`Violação de chave primária: '${pkVal}' já existe em '${tbl.name}.${pkCol.name}'.`);
                }
            }
            for (const col of tbl.columns) {
                if (!col.fk) continue;
                const val = row[col.name];
                if (val === null || val === undefined || val === '') continue;
                const [refTblName, refColName] = String(col.fk).split('.');
                const refTbl = db && db.tables ? db.tables[refTblName] : null;
                if (!refTbl) {
                    throw new Error(`Tabela referenciada '${refTblName}' não encontrada para FK '${col.name}'.`);
                }
                const exists = refTbl.rows.some(r => r[refColName] == val);
                if (!exists) {
                    throw new Error(`Violação de chave estrangeira: '${tbl.name}.${col.name}=${val}' não existe em '${col.fk}'.`);
                }
            }
        },

        validateDeleteConstraints(db, tblName, deletedRows) {
            if (!db || !db.tables || !deletedRows || !deletedRows.length) return;
            const targetTbl = db.tables[tblName];
            if (!targetTbl) return;
            for (const [childName, childTbl] of Object.entries(db.tables)) {
                if (childName === tblName) continue;
                for (const col of (childTbl.columns || [])) {
                    if (!col.fk) continue;
                    const [refTblName, refColName] = String(col.fk).split('.');
                    if (refTblName !== tblName) continue;
                    for (const delRow of deletedRows) {
                        const pkVal = delRow[refColName];
                        const inUse = (childTbl.rows || []).some(cr => cr[col.name] == pkVal);
                        if (inUse) {
                            throw new Error(`Integridade referencial: '${tblName}.${refColName}=${pkVal}' é referenciado por '${childName}.${col.name}'.`);
                        }
                    }
                }
            }
        },

        exportSqlDump(db) {
            let out = `-- OfficeClone AccessClone SQL Dump (${db.name || 'database'})\n\n`;
            Object.values(db.tables || {}).forEach(tbl => {
                const cols = tbl.columns.map(c => `${c.name} ${c.type}${c.pk ? ' PRIMARY KEY' : ''}`).join(', ');
                out += `CREATE TABLE ${tbl.name} (${cols});\n`;
                (tbl.rows || []).forEach(r => {
                    const colNames = tbl.columns.map(c => c.name);
                    const vals = colNames.map(cn => {
                        const v = r[cn];
                        if (v === null || v === undefined) return 'NULL';
                        if (typeof v === 'number') return String(v);
                        return `'${String(v).replace(/'/g, "''")}'`;
                    }).join(', ');
                    out += `INSERT INTO ${tbl.name} (${colNames.join(', ')}) VALUES (${vals});\n`;
                });
                out += '\n';
            });
            return out;
        },

        tableToCsv(tbl) {
            if (!tbl) return '';
            const cols = tbl.columns.map(c => c.name);
            const lines = [cols.join(';')];
            (tbl.rows || []).forEach(r => {
                lines.push(cols.map(c => `"${String(r[c] ?? '').replace(/"/g, '""')}"`).join(';'));
            });
            return '\uFEFF' + lines.join('\n');
        },

        cloneDb: clone
    };

    if (typeof module !== 'undefined' && module.exports) module.exports = AccessEngine;
    global.AccessEngine = AccessEngine;
})(typeof window !== 'undefined' ? window : globalThis);
