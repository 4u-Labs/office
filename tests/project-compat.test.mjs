import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';

const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');

function loadProjectModules() {
  const storage = new Map();
  const sandbox = {
    window: {},
    localStorage: {
      getItem: (k) => storage.get(k) ?? null,
      setItem: (k, v) => storage.set(k, String(v))
    },
    I18N: { currentLang: 'pt', t: (k) => k },
    App: { showToast: () => {} },
    DOMParser: class {
      parseFromString(xml) {
        // Lightweight XML query helper not needed for export/engine unit checks; tested via regex/custom parser below
        return { xml };
      }
    },
    alert: () => {},
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(fs.readFileSync(path.join(OFFICE_ROOT, 'project/js/engine.js'), 'utf8'), sandbox);
  vm.runInNewContext(fs.readFileSync(path.join(OFFICE_ROOT, 'project/js/state.js'), 'utf8'), sandbox);
  vm.runInNewContext(fs.readFileSync(path.join(OFFICE_ROOT, 'project/js/io-msproject.js'), 'utf8'), sandbox);
  return sandbox;
}

test('ProjectEngine computes topological Forward/Backward Pass, FS/SS/FF/SF with lags/leads, and Slack', () => {
  const { ProjectEngine, State } = loadProjectModules();
  const tasks = [
    { id: 1, name: 'A', start: '2026-01-05', end: '2026-01-07', duration: 3, progress: 0, level: 0, predecessors: '' },
    { id: 2, name: 'B (FS+1)', start: '2026-01-05', end: '2026-01-06', duration: 2, progress: 0, level: 0, predecessors: '1FS+1' },
    { id: 3, name: 'C (SS+1)', start: '2026-01-05', end: '2026-01-06', duration: 2, progress: 0, level: 0, predecessors: '1SS+1' },
    { id: 4, name: 'D (FF)', start: '2026-01-05', end: '2026-01-05', duration: 1, progress: 0, level: 0, predecessors: '1FF' },
    { id: 5, name: 'Milestone', start: '2026-01-05', end: '2026-01-05', duration: 0, milestone: true, progress: 0, level: 0, predecessors: '2FS' },
  ];

  ProjectEngine.recalculateAll({ project: { startDate: '2026-01-05' }, tasks, resources: [] });

  // A: Jan 5..Jan 7 (Mon-Wed)
  assert.equal(tasks[0].start, '2026-01-05');
  assert.equal(tasks[0].end, '2026-01-07');
  // B (1FS+1): starts 2 workdays after Jan 7 = Jan 9 (Fri), 2d -> ends Jan 12 (Mon)
  assert.equal(tasks[1].start, '2026-01-09');
  assert.equal(tasks[1].end, '2026-01-12');
  // C (1SS+1): starts Jan 6 (Tue), 2d -> ends Jan 7 (Wed), has positive slack!
  assert.equal(tasks[2].start, '2026-01-06');
  assert.ok(tasks[2].totalSlack > 0, 'C should have positive totalSlack');
  assert.equal(tasks[2].isCritical, false);
  // D (1FF): ends Jan 7, 1d -> starts Jan 7
  assert.equal(tasks[3].end, '2026-01-07');
  // Milestone after B: starts Jan 13
  assert.equal(tasks[4].start, '2026-01-13');
  assert.equal(tasks[4].end, '2026-01-13');
  assert.equal(tasks[4].isCritical, true);
  assert.equal(tasks[1].isCritical, true);
  assert.equal(tasks[0].isCritical, true);

  // State.updateTask end date edit preserves End Date and updates duration
  State.tasks = tasks;
  State.project = { startDate: '2026-01-05', view: 'gantt' };
  State.updateTask(3, { end: '2026-01-09' });
  assert.equal(State.tasks[2].end, '2026-01-09');
  assert.equal(State.tasks[2].duration, 4);

  // State.setView accepts pert
  State.setView('pert');
  assert.equal(State.project.view, 'pert');
});

test('ProjectIO exports valid MSPDI XML with standard PredecessorLink Types (0=FF,1=FS,2=SF,3=SS), LinkLag*4800, Resources, Assignments & Baseline', () => {
  const { State, ProjectIO } = loadProjectModules();
  let downloadedXml = '';
  ProjectIO.downloadFile = (content) => { downloadedXml = content; };

  State.project = {
    name: 'Projeto Ref',
    startDate: '2026-01-05',
    currency: 'BRL',
    calendarSettings: { workDays: [1, 2, 3, 4, 5], customHolidays: ['2026-01-20'] }
  };
  State.resources = [{ id: 10, name: 'Dev 1', role: 'Eng', costRate: 120, maxUnits: 100 }];
  State.tasks = [
    { id: 1, name: 'T1', start: '2026-01-05', end: '2026-01-07', duration: 3, progress: 50, level: 0, baselineStart: '2026-01-05', baselineEnd: '2026-01-06', resourceIds: [10] },
    { id: 2, name: 'T2', start: '2026-01-08', end: '2026-01-09', duration: 2, progress: 0, level: 0, predecessors: '1SS+2, 1FF-1', resourceIds: [] },
    { id: 3, name: 'M1', start: '2026-01-09', end: '2026-01-09', duration: 0, milestone: true, progress: 0, level: 0, predecessors: '2SF', resourceIds: [] }
  ];

  ProjectIO.exportMsProjectXml();

  assert.match(downloadedXml, /<UID>0<\/UID>/, 'Must include UID=0 root summary task');
  assert.match(downloadedXml, /<Type>3<\/Type>[\s\S]*?<LinkLag>9600<\/LinkLag>[\s\S]*?<LagFormat>7<\/LagFormat>/, 'SS+2 must export Type=3 and LinkLag=9600 with LagFormat=7');
  assert.match(downloadedXml, /<Type>0<\/Type>[\s\S]*?<LinkLag>-4800<\/LinkLag>/, 'FF-1 must export Type=0 and LinkLag=-4800');
  assert.match(downloadedXml, /<Type>2<\/Type>/, 'SF must export Type=2');
  assert.match(downloadedXml, /<Baseline>[\s\S]*?<Start>2026-01-05T08:00:00<\/Start>/, 'Must export Baseline');
  assert.match(downloadedXml, /<Resource>[\s\S]*?<Name>Dev 1<\/Name>/, 'Must export Resources');
  assert.match(downloadedXml, /<Assignment>[\s\S]*?<TaskUID>1<\/TaskUID>[\s\S]*?<ResourceUID>10<\/ResourceUID>/, 'Must export Assignments');
  assert.match(downloadedXml, /<Duration>PT0H0M0S<\/Duration>[\s\S]*?<Milestone>1<\/Milestone>/, 'Milestone must export PT0H0M0S');
});
