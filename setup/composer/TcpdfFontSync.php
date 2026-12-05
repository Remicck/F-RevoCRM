<?php

/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

/**
 * TCPDF のフォントを PDF 出力のフォント置き場（libraries/tcpdf/fonts/）へ写す。
 *
 * TCPDF は K_PATH_FONTS（includes/Loader.php で libraries/tcpdf/fonts/ に固定）からしかフォントを
 * 探さない。リポジトリには F-RevoCRM が足した日本語フォント（ume-tgo4）だけを置き、TCPDF 標準の
 * フォントは composer の tecnickcom/tcpdf から composer install / update のたびに写す
 * （composer.json の post-install-cmd / post-update-cmd）。
 *
 * 写し先に同じ内容のファイルがあれば触らない。内容が違えば tecnickcom/tcpdf 側で上書きする。
 * tecnickcom/tcpdf に無いファイル（ume-tgo4 など）には触らない。
 */
final class TcpdfFontSync
{
    /**
     * @return int 写したファイルの数
     */
    public static function sync(string $sourceDir, string $targetDir): int
    {
        if (!is_dir($sourceDir)) {
            throw new RuntimeException('TCPDF のフォントが見つかりません: ' . $sourceDir);
        }
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('フォント置き場を作れません: ' . $targetDir);
        }

        $copied = 0;
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($sourceDir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        foreach ($iterator as $item) {
            if (!$item instanceof SplFileInfo) {
                continue;
            }
            $relativePath = substr($item->getPathname(), strlen(rtrim($sourceDir, '/')) + 1);
            $targetPath = rtrim($targetDir, '/') . '/' . $relativePath;

            if ($item->isDir()) {
                if (!is_dir($targetPath) && !mkdir($targetPath, 0755, true) && !is_dir($targetPath)) {
                    throw new RuntimeException('フォント置き場を作れません: ' . $targetPath);
                }
                continue;
            }
            if (is_file($targetPath) && self::sameContents($item->getPathname(), $targetPath)) {
                continue;
            }
            if (!copy($item->getPathname(), $targetPath)) {
                throw new RuntimeException('フォントを写せません: ' . $relativePath);
            }
            $copied++;
        }

        return $copied;
    }

    private static function sameContents(string $a, string $b): bool
    {
        return filesize($a) === filesize($b) && hash_file('sha256', $a) === hash_file('sha256', $b);
    }
}
