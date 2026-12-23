#!/usr/bin/env node
/**
 * ルートの package.json で管理するフロントエンド vendor ライブラリを
 * node_modules/ から public/vendor/ へ同期するビルドスクリプト。
 *
 * - public/vendor/ は .gitignore 対象（.gitkeep を除く）
 * - React Web Components（assets/react-web-components）とは独立して管理する
 */

import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);
const ROOT_DIR = path.resolve(__dirname, '..');
const NODE_MODULES_DIR = path.join(ROOT_DIR, 'node_modules');
const VENDOR_OUT_DIR = path.join(ROOT_DIR, 'public', 'vendor');

/**
 * @typedef {{ from: string, to: string }} CopyEntry
 * @typedef {{ name: string, files: CopyEntry[] }} VendorPackage
 */

/** @type {VendorPackage[]} */
const VENDOR_PACKAGES = [
  {
    name: 'animate.css',
    files: [
      { from: 'animate.css/animate.min.css', to: 'animate.css/animate.min.css' },
    ],
  },
  {
    name: 'dompurify',
    files: [
      { from: 'dompurify/dist/purify.min.js', to: 'dompurify/purify.min.js' },
    ],
  },
  {
    name: 'font-awesome',
    files: [
      { from: 'font-awesome/css/font-awesome.min.css', to: 'font-awesome/css/font-awesome.min.css' },
      { from: 'font-awesome/fonts', to: 'font-awesome/fonts' },
    ],
  },
  {
    name: 'jodit',
    files: [
      { from: 'jodit/es2021/jodit.fat.min.js', to: 'jodit/jodit.fat.min.js' },
      { from: 'jodit/es2021/jodit.fat.min.css', to: 'jodit/jodit.fat.min.css' },
    ],
  },
  {
    name: 'luckyexcel',
    files: [
      { from: 'luckyexcel/dist/luckyexcel.umd.js', to: 'luckyexcel/luckyexcel.umd.js' },
    ],
  },
  {
    name: 'luckysheet',
    files: [
      { from: 'luckysheet/dist/css', to: 'luckysheet/css' },
      { from: 'luckysheet/dist/assets/iconfont', to: 'luckysheet/assets/iconfont' },
      { from: 'luckysheet/dist/fonts', to: 'luckysheet/fonts' },
      { from: 'luckysheet/dist/plugins', to: 'luckysheet/plugins' },
      { from: 'luckysheet/dist/luckysheet.umd.js', to: 'luckysheet/luckysheet.umd.js' },
    ],
  },
  {
    name: 'moment',
    files: [
      { from: 'moment/min/moment.min.js', to: 'moment/moment.min.js' },
    ],
  },
  {
    name: 'qrcodejs',
    files: [
      { from: 'qrcodejs/qrcode.min.js', to: 'qrcodejs/qrcode.min.js' },
    ],
  },
  {
    name: 'select2-bootstrap-css',
    files: [
      { from: 'select2-bootstrap-css/select2-bootstrap.css', to: 'select2-bootstrap/select2-bootstrap.css' },
    ],
  },
  {
    name: 'store',
    files: [
      { from: 'store/dist/store.legacy.min.js', to: 'store/store.legacy.min.js' },
    ],
  },
  {
    name: 'video.js',
    files: [
      { from: 'video.js/dist/video.min.js', to: 'video-js/video.min.js' },
      { from: 'video.js/dist/video-js.min.css', to: 'video-js/video-js.min.css' },
      { from: 'video.js/dist/font', to: 'video-js/font' },
    ],
  },
];

function cleanVendorDir() {
  fs.mkdirSync(VENDOR_OUT_DIR, { recursive: true });
  for (const entry of fs.readdirSync(VENDOR_OUT_DIR)) {
    if (entry === '.gitkeep') {
      continue;
    }
    fs.rmSync(path.join(VENDOR_OUT_DIR, entry), { recursive: true, force: true });
  }
}

function syncVendorPackages() {
  cleanVendorDir();

  let copiedCount = 0;
  for (const pkg of VENDOR_PACKAGES) {
    for (const item of pkg.files) {
      const src = path.join(NODE_MODULES_DIR, item.from);
      const dest = path.join(VENDOR_OUT_DIR, item.to);
      if (!fs.existsSync(src)) {
        throw new Error(`[sync-frontend-vendor] Missing source for ${pkg.name}: ${item.from}`);
      }
      fs.mkdirSync(path.dirname(dest), { recursive: true });
      fs.cpSync(src, dest, { recursive: true });
      copiedCount += 1;
    }
  }

  console.log(`[sync-frontend-vendor] Synced ${VENDOR_PACKAGES.length} packages (${copiedCount} entries) -> public/vendor/`);
}

syncVendorPackages();
