#!/usr/bin/env node
/**
 * テンプレート(.tpl) / PHP ビュー / iframe viewer.html / コンパイル済みスキン CSS が参照する
 * フロントエンドアセット（vendor/・layouts/v7/lib/・libraries/・resources/）が
 * すべて public/ 配下に実在することを検証するスクリプト。
 */

import fs from 'node:fs';
import path from 'node:path';
import { execSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const PUBLIC_DIR = path.join(ROOT_DIR, 'public');

/** 既知の休眠/削除対象モジュール由来の未解決参照（10_Delete_Modules.php 等） */
const IGNORED_FILES = new Set([
  'modules/Settings/ExtensionStore/views/ExtensionStore.php',
  'modules/Settings/Roles/views/Index.php',
]);

/** @type {{ file: string, line: number, ref: string, resolved: string }[]} */
const missing = [];
let checkedCount = 0;

function checkPublicPath(file, line, ref, publicRelPath) {
  checkedCount += 1;
  const full = path.resolve(PUBLIC_DIR, publicRelPath);
  if (!fs.existsSync(full)) {
    missing.push({ file, line, ref, resolved: path.relative(ROOT_DIR, full) });
  }
}

// 1. Smarty .tpl files
const tplFiles = execSync('git ls-files layouts/v7/', { cwd: ROOT_DIR, encoding: 'utf8' })
  .split('\n')
  .filter((f) => f.endsWith('.tpl'));

const tplRegexes = [
  /vresource_url\(\s*['"]((?:vendor|layouts\/v7\/lib|libraries|resources)\/[^'"]+)['"]\s*\)/g,
  /(?:href|src)\s*=\s*['"]((?:vendor|layouts\/v7\/lib|libraries|resources)\/[^'"${}]+)['"]/g,
];

for (const file of tplFiles) {
  const lines = fs.readFileSync(path.join(ROOT_DIR, file), 'utf8').split('\n');
  lines.forEach((text, idx) => {
    for (const re of tplRegexes) {
      re.lastIndex = 0;
      let m;
      while ((m = re.exec(text)) !== null) {
        const raw = m[1].split('?')[0].split('#')[0];
        if (raw.includes('$') || raw.includes('{') || raw.startsWith('resources/web-components/')) {
          continue;
        }
        checkPublicPath(file, idx + 1, raw, raw);
      }
    }
    // Dynamic select2 locale check (ja / en)
    if (text.includes("vendor/select2/select2_locale_")) {
      for (const loc of ['en', 'ja']) {
        checkPublicPath(file, idx + 1, `vendor/select2/select2_locale_${loc}.js`, `vendor/select2/select2_locale_${loc}.js`);
      }
    }
  });
}

// 2. PHP view files (~vendor/..., ~layouts/v7/lib/..., ~libraries/...)
const phpFiles = execSync('git ls-files modules/ includes/', { cwd: ROOT_DIR, encoding: 'utf8' })
  .split('\n')
  .filter((f) => f.endsWith('.php') && !f.startsWith('modules/Migration/') && !IGNORED_FILES.has(f));

const phpStaticRe = /['"]~\/?((?:vendor|layouts\/v7\/lib|libraries)\/[^'"]+\.(?:js|css))['"]/g;
const phpDynamicLayoutRe = /['"]~layouts\/['"]\s*\.\s*Vtiger_Viewer::getDefaultLayoutName\(\)\s*\.\s*['"]\/((?:lib|modules\/[^'"]+)\/[^'"]+\.(?:js|css))['"]/g;

for (const file of phpFiles) {
  const lines = fs.readFileSync(path.join(ROOT_DIR, file), 'utf8').split('\n');
  lines.forEach((text, idx) => {
    const trimmed = text.trim();
    if (trimmed.startsWith('//') || trimmed.startsWith('*')) {
      return;
    }
    for (const re of [phpStaticRe]) {
      re.lastIndex = 0;
      let m;
      while ((m = re.exec(text)) !== null) {
        if (m[1].includes('$')) {
          continue;
        }
        checkPublicPath(file, idx + 1, m[1], m[1]);
      }
    }
    phpDynamicLayoutRe.lastIndex = 0;
    let dm;
    while ((dm = phpDynamicLayoutRe.exec(text)) !== null) {
      checkPublicPath(file, idx + 1, `layouts/v7/${dm[1]}`, `layouts/v7/${dm[1]}`);
    }
    // Dynamic bootstrap-datepicker locale check
    if (text.includes('vendor/bootstrap-datepicker/js/locales/bootstrap-datepicker.')) {
      checkPublicPath(file, idx + 1, 'vendor/bootstrap-datepicker/js/locales/bootstrap-datepicker.ja.js', 'vendor/bootstrap-datepicker/js/locales/bootstrap-datepicker.ja.js');
    }
  });
}

// 3. Preview iframe HTML & worker files
const htmlTargets = [
  'public/libraries/jquery/luckysheet/viewer.html',
  'public/libraries/jquery/luckysheet/js/excel-parse-worker.js',
  'public/libraries/jquery/pptxjs/viewer.html',
];
for (const file of htmlTargets) {
  const absDir = path.dirname(path.join(ROOT_DIR, file));
  const lines = fs.readFileSync(path.join(ROOT_DIR, file), 'utf8').split('\n');
  lines.forEach((text, idx) => {
    const patterns = [
      /(?:href|src)\s*=\s*['"]([^'"]+)['"]/g,
      /url\(\s*['"]([^'"]+)['"]\s*\)/g,
      /importScripts\(\s*['"]([^'"]+)['"]\s*\)/g,
    ];
    for (const re of patterns) {
      let m;
      while ((m = re.exec(text)) !== null) {
        const ref = m[1].split('?')[0].split('#')[0];
        if (/^(https?:|data:|\/\/)/.test(ref)) {
          continue;
        }
        const resolved = path.resolve(absDir, ref);
        checkedCount += 1;
        if (!fs.existsSync(resolved)) {
          missing.push({ file, line: idx + 1, ref, resolved: path.relative(ROOT_DIR, resolved) });
        }
      }
    }
  });
}

// 4. Compiled skin CSS font URLs (vendor/fonts/...)
const skinCssFiles = execSync('git ls-files public/layouts/v7/skins/ public/layouts/v7/resources/custom.css', { cwd: ROOT_DIR, encoding: 'utf8' })
  .split('\n')
  .filter((f) => f.endsWith('.css'));

for (const file of skinCssFiles) {
  const absDir = path.dirname(path.join(ROOT_DIR, file));
  const lines = fs.readFileSync(path.join(ROOT_DIR, file), 'utf8').split('\n');
  lines.forEach((text, idx) => {
    const re = /url\(\s*['"]?([^'")]+vendor\/fonts\/[^'")]+)['"]?\s*\)/g;
    let m;
    while ((m = re.exec(text)) !== null) {
      const ref = m[1].split('?')[0].split('#')[0];
      const resolved = path.resolve(absDir, ref);
      checkedCount += 1;
      if (!fs.existsSync(resolved)) {
        missing.push({ file, line: idx + 1, ref, resolved: path.relative(ROOT_DIR, resolved) });
      }
    }
  });
}

if (missing.length > 0) {
  console.error(`[verify-frontend-assets] FAILED: ${missing.length} missing asset reference(s):`);
  for (const item of missing) {
    console.error(`  - ${item.file}:${item.line} -> ${item.ref} (expected ${item.resolved})`);
  }
  process.exit(1);
}

console.log(`[verify-frontend-assets] OK: verified ${checkedCount} frontend asset references (0 missing).`);
