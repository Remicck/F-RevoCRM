<?php

/*
 * PHPUnit の clover（composer test:coverage が tests/.phpunit.cache/clover.xml に書く）を読み、
 * 行カバレッジを全体・ディレクトリ別の Markdown の表にして標準出力へ出す。
 * CI（.github/workflows/phpunit.yml）ではこの出力をジョブのサマリに足す。
 *
 * 使い方: php tests/coverage-summary.php [clover.xml のパス]
 *
 * ディレクトリの分け方: 最上位（include, modules, vtlib ...）と、modules/ はその下のモジュール単位。
 * modules/ の下は数が多いため、文の数が多い順に上位だけを出す。
 */

declare(strict_types=1);

$cloverPath = $argv[1] ?? __DIR__ . '/.phpunit.cache/clover.xml';
if (!is_file($cloverPath)) {
    fwrite(STDERR, "clover が見つかりません: {$cloverPath}\n");
    exit(1);
}

$xml = simplexml_load_file($cloverPath);
if ($xml === false) {
    fwrite(STDERR, "clover を読めません: {$cloverPath}\n");
    exit(1);
}

$root = dirname(__DIR__) . '/';

/**
 * @param array<string, array{statements: int, covered: int}> $groups
 */
$add = static function (array &$groups, string $key, int $statements, int $covered): void {
    $groups[$key] ??= ['statements' => 0, 'covered' => 0];
    $groups[$key]['statements'] += $statements;
    $groups[$key]['covered'] += $covered;
};

/** @var array<string, array{statements: int, covered: int}> $topLevel */
$topLevel = [];
/** @var array<string, array{statements: int, covered: int}> $modules */
$modules = [];
$total = ['statements' => 0, 'covered' => 0];

foreach ($xml->xpath('//file') ?: [] as $file) {
    $name = (string) $file['name'];
    // CI の runner とコンテナでルートの場所が違うため、clover の絶対パスから相対パスを作る。
    // まず実行環境のルートを外し、それで外れなければ /var/www/html（開発コンテナ）を外す。
    foreach ([$root, '/var/www/html/'] as $prefix) {
        if (str_starts_with($name, $prefix)) {
            $name = substr($name, strlen($prefix));
            break;
        }
    }
    $metrics = $file->metrics;
    if ($metrics === null) {
        continue;
    }
    $statements = (int) $metrics['statements'];
    $covered = (int) $metrics['coveredstatements'];
    $total['statements'] += $statements;
    $total['covered'] += $covered;

    $parts = explode('/', $name);
    $add($topLevel, count($parts) > 1 ? $parts[0] . '/' : '(ルート)', $statements, $covered);
    if ($parts[0] === 'modules' && count($parts) > 2) {
        $add($modules, 'modules/' . $parts[1] . '/', $statements, $covered);
    }
}

$rate = static function (int $covered, int $statements): string {
    return $statements === 0 ? '-' : sprintf('%.2f%%', $covered / $statements * 100);
};

$lines = [];
$lines[] = '## 📊 カバレッジ（行・Unit）';
$lines[] = '';
$lines[] = sprintf(
    '全体: **%s**（%d / %d 行）',
    $rate($total['covered'], $total['statements']),
    $total['covered'],
    $total['statements']
);
$lines[] = '';
$lines[] = '| ディレクトリ | 率 | 通った行 | 行 |';
$lines[] = '|---|---:|---:|---:|';
ksort($topLevel);
foreach ($topLevel as $key => $group) {
    $lines[] = sprintf('| %s | %s | %d | %d |', $key, $rate($group['covered'], $group['statements']), $group['covered'], $group['statements']);
}

// modules/ はモジュール単位で、行の多い順に上位 20 件と、1 行でも通っているモジュールを出す
uasort($modules, static fn (array $a, array $b): int => $b['statements'] <=> $a['statements']);
$shown = [];
$rank = 0;
foreach ($modules as $key => $group) {
    $rank++;
    if ($rank <= 20 || $group['covered'] > 0) {
        $shown[$key] = $group;
    }
}
$lines[] = '';
$lines[] = '<details><summary>modules/ のモジュール別（行の多い上位 20 件と、テストが通っているモジュール）</summary>';
$lines[] = '';
$lines[] = '| モジュール | 率 | 通った行 | 行 |';
$lines[] = '|---|---:|---:|---:|';
foreach ($shown as $key => $group) {
    $lines[] = sprintf('| %s | %s | %d | %d |', $key, $rate($group['covered'], $group['statements']), $group['covered'], $group['statements']);
}
$lines[] = '';
$lines[] = '</details>';

echo implode("\n", $lines) . "\n";
