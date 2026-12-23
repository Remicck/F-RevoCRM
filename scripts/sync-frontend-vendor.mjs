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
    name: '@fontsource/lato',
    files: [
      { from: '@fontsource/lato/files/lato-latin-400-normal.woff2', to: 'fonts/lato/lato-latin-400-normal.woff2' },
      { from: '@fontsource/lato/files/lato-latin-400-normal.woff', to: 'fonts/lato/lato-latin-400-normal.woff' },
    ],
  },
  {
    name: '@fontsource/open-sans',
    files: [
      { from: '@fontsource/open-sans/files/open-sans-latin-400-normal.woff2', to: 'fonts/open-sans/open-sans-latin-400-normal.woff2' },
      { from: '@fontsource/open-sans/files/open-sans-latin-400-normal.woff', to: 'fonts/open-sans/open-sans-latin-400-normal.woff' },
      { from: '@fontsource/open-sans/files/open-sans-latin-600-normal.woff2', to: 'fonts/open-sans/open-sans-latin-600-normal.woff2' },
      { from: '@fontsource/open-sans/files/open-sans-latin-600-normal.woff', to: 'fonts/open-sans/open-sans-latin-600-normal.woff' },
    ],
  },
  {
    name: '@fontsource/oswald',
    files: [
      { from: '@fontsource/oswald/files/oswald-latin-400-normal.woff2', to: 'fonts/oswald/oswald-latin-400-normal.woff2' },
      { from: '@fontsource/oswald/files/oswald-latin-400-normal.woff', to: 'fonts/oswald/oswald-latin-400-normal.woff' },
      { from: '@fontsource/oswald/files/oswald-latin-700-normal.woff2', to: 'fonts/oswald/oswald-latin-700-normal.woff2' },
      { from: '@fontsource/oswald/files/oswald-latin-700-normal.woff', to: 'fonts/oswald/oswald-latin-700-normal.woff' },
    ],
  },
  {
    name: 'animate.css',
    files: [
      { from: 'animate.css/animate.min.css', to: 'animate.css/animate.min.css' },
    ],
  },
  {
    name: 'bootbox',
    files: [
      { from: 'bootbox/bootbox.js', to: 'bootbox/bootbox.js' },
    ],
  },
  {
    name: 'bootstrap',
    files: [
      { from: 'bootstrap/dist/js/bootstrap.min.js', to: 'bootstrap/js/bootstrap.min.js' },
    ],
  },
  {
    name: 'bootstrap-datepicker',
    files: [
      { from: 'bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js', to: 'bootstrap-datepicker/js/bootstrap-datepicker.min.js' },
      { from: 'bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css', to: 'bootstrap-datepicker/css/bootstrap-datepicker3.min.css' },
      { from: 'bootstrap-datepicker/js/locales', to: 'bootstrap-datepicker/js/locales' },
    ],
  },
  {
    name: 'bootstrap-daterangepicker',
    files: [
      { from: 'bootstrap-daterangepicker/daterangepicker.js', to: 'bootstrap-daterangepicker/daterangepicker.js' },
      { from: 'bootstrap-daterangepicker/daterangepicker.css', to: 'bootstrap-daterangepicker/daterangepicker.css' },
    ],
  },
  {
    name: 'bootstrap-notify',
    files: [
      { from: 'bootstrap-notify/bootstrap-notify.min.js', to: 'bootstrap-notify/bootstrap-notify.min.js' },
    ],
  },
  {
    name: 'bootstrap-switch',
    files: [
      { from: 'bootstrap-switch/dist/js/bootstrap-switch.min.js', to: 'bootstrap-switch/js/bootstrap-switch.min.js' },
      { from: 'bootstrap-switch/dist/css/bootstrap2/bootstrap-switch.min.css', to: 'bootstrap-switch/css/bootstrap2/bootstrap-switch.min.css' },
      { from: 'bootstrap-switch/dist/css/bootstrap3/bootstrap-switch.min.css', to: 'bootstrap-switch/css/bootstrap3/bootstrap-switch.min.css' },
    ],
  },
  {
    name: 'bxslider',
    files: [
      { from: 'bxslider/dist/jquery.bxslider.min.js', to: 'bxslider/jquery.bxslider.min.js' },
      { from: 'bxslider/dist/jquery.bxslider.min.css', to: 'bxslider/jquery.bxslider.min.css' },
      { from: 'bxslider/dist/images', to: 'bxslider/images' },
    ],
  },
  {
    name: 'dompurify',
    files: [
      { from: 'dompurify/dist/purify.min.js', to: 'dompurify/purify.min.js' },
    ],
  },
  {
    name: 'dsmorse-gridster',
    files: [
      { from: 'dsmorse-gridster/dist/jquery.dsmorse-gridster.min.js', to: 'gridster/jquery.gridster.min.js' },
      { from: 'dsmorse-gridster/dist/jquery.dsmorse-gridster.min.css', to: 'gridster/jquery.gridster.min.css' },
    ],
  },
  {
    name: 'floatthead',
    files: [
      { from: 'floatthead/dist/jquery.floatThead.min.js', to: 'floatthead/jquery.floatThead.min.js' },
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
    name: 'fullcalendar',
    files: [
      { from: 'fullcalendar/dist/fullcalendar.min.js', to: 'fullcalendar/fullcalendar.min.js' },
      { from: 'fullcalendar/dist/fullcalendar.min.css', to: 'fullcalendar/fullcalendar.min.css' },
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
    name: 'jquery',
    files: [
      { from: 'jquery/dist/jquery.min.js', to: 'jquery/jquery.min.js' },
    ],
  },
  {
    name: 'jquery-date-range-picker',
    files: [
      { from: 'jquery-date-range-picker/dist/jquery.daterangepicker.min.js', to: 'jquery-date-range-picker/jquery.daterangepicker.min.js' },
      { from: 'jquery-date-range-picker/dist/daterangepicker.min.css', to: 'jquery-date-range-picker/daterangepicker.min.css' },
    ],
  },
  {
    name: 'jquery-migrate',
    files: [
      { from: 'jquery-migrate/dist/jquery-migrate.min.js', to: 'jquery-migrate/jquery-migrate.min.js' },
    ],
  },
  {
    name: 'jquery-mousewheel',
    files: [
      { from: 'jquery-mousewheel/jquery.mousewheel.min.js', to: 'jquery-mousewheel/jquery.mousewheel.min.js' },
    ],
  },
  {
    name: 'jquery-multifile',
    files: [
      { from: 'jquery-multifile/jquery.MultiFile.js', to: 'jquery-multifile/jquery.MultiFile.js' },
    ],
  },
  {
    name: 'jquery-slimscroll',
    files: [
      { from: 'jquery-slimscroll/jquery.slimscroll.min.js', to: 'jquery-slimscroll/jquery.slimscroll.min.js' },
    ],
  },
  {
    name: 'jquery-sticky',
    files: [
      { from: 'jquery-sticky/jquery.sticky.js', to: 'jquery-sticky/jquery.sticky.js' },
    ],
  },
  {
    name: 'jquery-textcomplete',
    files: [
      { from: 'jquery-textcomplete/dist/jquery.textcomplete.min.js', to: 'jquery-textcomplete/jquery.textcomplete.min.js' },
    ],
  },
  {
    name: 'jquery-ui-dist',
    files: [
      { from: 'jquery-ui-dist/jquery-ui.min.js', to: 'jquery-ui/jquery-ui.min.js' },
      { from: 'jquery-ui-dist/jquery-ui.min.css', to: 'jquery-ui/jquery-ui.min.css' },
      { from: 'jquery-ui-dist/images', to: 'jquery-ui/images' },
    ],
  },
  {
    name: 'jquery-validation',
    files: [
      { from: 'jquery-validation/dist/jquery.validate.min.js', to: 'jquery-validation/jquery.validate.min.js' },
    ],
  },
  {
    name: 'jquery-visibility',
    files: [
      { from: 'jquery-visibility/jquery-visibility.min.js', to: 'jquery-visibility/jquery-visibility.min.js' },
    ],
  },
  {
    name: 'jstorage',
    files: [
      { from: 'jstorage/jstorage.min.js', to: 'jstorage/jstorage.min.js' },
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
    name: 'malihu-custom-scrollbar-plugin',
    files: [
      { from: 'malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.js', to: 'malihu-custom-scrollbar/jquery.mCustomScrollbar.js' },
      { from: 'malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css', to: 'malihu-custom-scrollbar/jquery.mCustomScrollbar.css' },
      { from: 'malihu-custom-scrollbar-plugin/mCSB_buttons.png', to: 'malihu-custom-scrollbar/mCSB_buttons.png' },
    ],
  },
  {
    name: 'moment',
    files: [
      { from: 'moment/min/moment.min.js', to: 'moment/moment.min.js' },
    ],
  },
  {
    name: 'perfect-scrollbar',
    files: [
      { from: 'perfect-scrollbar/dist/js/perfect-scrollbar.jquery.js', to: 'perfect-scrollbar/js/perfect-scrollbar.jquery.js' },
      { from: 'perfect-scrollbar/dist/css/perfect-scrollbar.min.css', to: 'perfect-scrollbar/css/perfect-scrollbar.min.css' },
    ],
  },
  {
    name: 'popper.js',
    files: [
      { from: 'popper.js/dist/umd/popper.min.js', to: 'popper.js/popper.min.js' },
    ],
  },
  {
    name: 'qrcodejs',
    files: [
      { from: 'qrcodejs/qrcode.min.js', to: 'qrcodejs/qrcode.min.js' },
    ],
  },
  {
    name: 'select2',
    files: [
      { from: 'select2/select2.js', to: 'select2/select2.js' },
      { from: 'select2/select2.css', to: 'select2/select2.css' },
      { from: 'select2/select2.png', to: 'select2/select2.png' },
      { from: 'select2/select2x2.png', to: 'select2/select2x2.png' },
      { from: 'select2/select2-spinner.gif', to: 'select2/select2-spinner.gif' },
      { dir: 'select2', match: /^select2_locale_.*\.js$/, toDir: 'select2' },
    ],
  },
  {
    name: 'select2-bootstrap-css',
    files: [
      { from: 'select2-bootstrap-css/select2-bootstrap.css', to: 'select2-bootstrap/select2-bootstrap.css' },
    ],
  },
  {
    name: 'sticky-table-headers',
    files: [
      { from: 'sticky-table-headers/js/jquery.stickytableheaders.min.js', to: 'sticky-table-headers/jquery.stickytableheaders.min.js' },
    ],
  },
  {
    name: 'store',
    files: [
      { from: 'store/dist/store.legacy.min.js', to: 'store/store.legacy.min.js' },
    ],
  },
  {
    name: 'timeago',
    files: [
      { from: 'timeago/jquery.timeago.js', to: 'timeago/jquery.timeago.js' },
    ],
  },
  {
    name: 'timepicker',
    files: [
      { from: 'timepicker/jquery.timepicker.min.js', to: 'timepicker/jquery.timepicker.min.js' },
      { from: 'timepicker/jquery.timepicker.min.css', to: 'timepicker/jquery.timepicker.min.css' },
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
  {
    name: 'webui-popover',
    files: [
      { from: 'webui-popover/dist/jquery.webui-popover.min.js', to: 'webui-popover/jquery.webui-popover.min.js' },
      { from: 'webui-popover/dist/jquery.webui-popover.min.css', to: 'webui-popover/jquery.webui-popover.min.css' },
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
      if ('dir' in item && 'match' in item && 'toDir' in item) {
        const srcDir = path.join(NODE_MODULES_DIR, item.dir);
        const destDir = path.join(VENDOR_OUT_DIR, item.toDir);
        if (!fs.existsSync(srcDir)) {
          throw new Error(`[sync-frontend-vendor] Missing source dir for ${pkg.name}: ${item.dir}`);
        }
        fs.mkdirSync(destDir, { recursive: true });
        let matched = 0;
        for (const entry of fs.readdirSync(srcDir)) {
          if (item.match.test(entry)) {
            fs.cpSync(path.join(srcDir, entry), path.join(destDir, entry));
            matched += 1;
            copiedCount += 1;
          }
        }
        if (matched === 0) {
          throw new Error(`[sync-frontend-vendor] No files matched ${item.match} in ${item.dir}`);
        }
        continue;
      }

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
