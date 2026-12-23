#!/usr/bin/env node
/**
 * public/layouts/v7/skins/*\/style.less および public/layouts/v7/resources/custom.less を
 * ビルド時に CSS へコンパイルするスクリプト。
 *
 * クライアントサイド less.js (v1.3.0) によるブラウザ実行時コンパイルを廃止するために使用する。
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import less from 'less';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const SKINS_DIR = path.join(ROOT_DIR, 'public', 'layouts', 'v7', 'skins');

/** @type {string[]} */
const targets = [];

for (const entry of fs.readdirSync(SKINS_DIR, { withFileTypes: true }).sort((a, b) => a.name.localeCompare(b.name))) {
  if (!entry.isDirectory()) {
    continue;
  }
  const lessPath = path.join(SKINS_DIR, entry.name, 'style.less');
  if (fs.existsSync(lessPath)) {
    targets.push(lessPath);
  }
}

const customLessPath = path.join(ROOT_DIR, 'public', 'layouts', 'v7', 'resources', 'custom.less');
if (fs.existsSync(customLessPath)) {
  targets.push(customLessPath);
}

for (const lessFile of targets) {
  const source = fs.readFileSync(lessFile, 'utf8');
  const output = await less.render(source, {
    filename: lessFile,
    math: 'always',
  });
  const cssFile = lessFile.replace(/\.less$/, '.css');
  fs.writeFileSync(cssFile, output.css, 'utf8');
}

console.log(`[build-skins] Compiled ${targets.length} LESS stylesheets -> CSS`);
