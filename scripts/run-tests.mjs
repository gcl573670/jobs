/**
 * Aggregate test runner — runs every test script in sequence with plain node.
 * No test framework dependency; each suite reports its own pass/fail and
 * exits non-zero on failure.
 */
import { spawn } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.join(__dirname, '..');

const suites = [
  ['worker', path.join(__dirname, 'test-worker.mjs')],
  ['api', path.join(__dirname, 'test-api.mjs')],
  ['frontend', path.join(__dirname, 'test-frontend.mjs')],
];

function run(script) {
  return new Promise((resolve) => {
    const child = spawn(process.execPath, [script], { cwd: root, stdio: 'inherit' });
    child.on('exit', (code) => resolve(code ?? 1));
  });
}

const failed = [];
for (const [name, script] of suites) {
  console.log(`\n=== ${name} ===`);
  const code = await run(script);
  if (code !== 0) failed.push(name);
}

console.log('\n=== summary ===');
if (failed.length) {
  console.log(`FAILED: ${failed.join(', ')}`);
  process.exit(1);
}
console.log('All suites passed.');