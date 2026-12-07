<?php

declare(strict_types=1);
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  F-RevoCRM Open Source
 * The Initial Developer of the Original Code is F-RevoCRM.
 * Portions created by thinkingreed are Copyright (C) F-RevoCRM.
 * All Rights Reserved.
 ************************************************************************************/

namespace Tests\Unit\Logging;

use Logger;
use LoggerPropertyConfigurator;
use Monolog\Logger as MonologLogger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * アプリ全体のロガー（Logger / LoggerPropertyConfigurator）の動作を固定する。
 *
 * 名前は log4php だが、中身は F-RevoCRM が書いた Monolog のラッパー。設定は log4php.properties を
 * 読み、ロガー名ごとにレベル・出力先・残す日数を決める。
 *
 *   1  log4php.properties の rootLogger・logger.<名前> から、レベル・ファイル・MaxBackupIndex を読む
 *   2  設定に無い名前は ROOT の設定になる
 *   3  リポジトリの log4php.properties の内容（ROOT は FATAL で logs/vtigercrm.log など）
 *   4  出力は <ファイル名>_<YYYYMMDD>.log に [日時][レベル][ロガー名] メッセージ の 1 行
 *   5  レベル文字列と Monolog のレベルの対応（FATAL は CRITICAL、不明な文字列は INFO）
 *   6  設定したレベル未満のメッセージは出さない
 *   7  改行を含むメッセージは改行のまま出す
 *   8  メッセージの中の {} や % はそのまま出す。文字列にできるオブジェクトも渡せる
 *   9  古い日付のファイルは MaxBackupIndex の数だけ残し、ほかは消す（その日の最初の書き込みのとき）
 */
final class LoggerBehaviorTest extends TestCase
{
    private const SOURCE = '/include/logger/Logger.php';

    private string $tmpDir = '';

    protected function setUp(): void
    {
        parent::setUp();

        require_once dirname(__DIR__, 3) . self::SOURCE;

        $this->tmpDir = sys_get_temp_dir() . '/frevo_logger_' . uniqid('', true);
        if (!mkdir($this->tmpDir, 0700, true) && !is_dir($this->tmpDir)) {
            $this->fail('一時ディレクトリを作成できませんでした: ' . $this->tmpDir);
        }
    }

    protected function tearDown(): void
    {
        foreach (scandir($this->tmpDir) ?: [] as $name) {
            if ($name !== '.' && $name !== '..') {
                unlink($this->tmpDir . '/' . $name);
            }
        }
        rmdir($this->tmpDir);

        // 他のテストに設定を持ち越さない
        LoggerPropertyConfigurator::getInstance()->configure(dirname(__DIR__, 3) . '/log4php.properties');

        parent::tearDown();
    }

    private function configure(string $properties): void
    {
        $file = $this->tmpDir . '/test.properties';
        file_put_contents($file, $properties);
        Logger::configure($file);
    }

    public function testReadsRootAndNamedLoggers(): void
    {
        $this->configure(implode("\n", [
            'log4php.rootLogger=FATAL,A1',
            'log4php.appender.A1.MaxBackupIndex=7',
            'log4php.appender.A1.File=logs/root.log',
            'log4php.logger.SQLTIME=DEBUG,A2',
            'log4php.appender.A2.MaxBackupIndex=3',
            'log4php.appender.A2.File=logs/sqltime.log',
        ]) . "\n");

        $configurator = LoggerPropertyConfigurator::getInstance();
        self::assertSame(
            ['level' => 'FATAL', 'MaxBackupIndex' => '7', 'File' => 'logs/root.log'],
            $configurator->getConfigInfo('ROOT')
        );
        self::assertSame(
            ['level' => 'DEBUG', 'MaxBackupIndex' => '3', 'File' => 'logs/sqltime.log'],
            $configurator->getConfigInfo('SQLTIME')
        );
        self::assertSame($configurator->getConfigInfo('ROOT'), $configurator->getConfigInfo('UNKNOWN'));
    }

    public function testRepositoryPropertiesFile(): void
    {
        Logger::configure(dirname(__DIR__, 3) . '/log4php.properties');
        $configurator = LoggerPropertyConfigurator::getInstance();

        $expected = [
            'ROOT' => ['FATAL', '7', 'logs/vtigercrm.log'],
            'SECURITY' => ['FATAL', '10', 'logs/security.log'],
            'INSTALL' => ['DEBUG', '10', 'logs/installation.log'],
            'MIGRATION' => ['DEBUG', '7', 'logs/migration.log'],
            'SOAP' => ['FATAL', '7', 'logs/soap.log'],
            'PLATFORM' => ['INFO', '7', 'logs/platform.log'],
            'SQLTIME' => ['DEBUG', '7', 'logs/sqltime.log'],
        ];
        foreach ($expected as $name => [$level, $backup, $file]) {
            self::assertSame(
                ['level' => $level, 'MaxBackupIndex' => $backup, 'File' => $file],
                $configurator->getConfigInfo($name),
                $name
            );
        }
    }

    public function testWritesFormattedLineToDatedFile(): void
    {
        $this->configure(implode("\n", [
            'log4php.rootLogger=DEBUG,A1',
            'log4php.appender.A1.MaxBackupIndex=2',
            'log4php.appender.A1.File=' . $this->tmpDir . '/app.log',
        ]) . "\n");

        $logger = Logger::getLogger('PLATFORM');
        $logger->info('日本語のメッセージ');
        $logger->debug("1 行目\n2 行目");

        $file = $this->tmpDir . '/app_' . date('Ymd') . '.log';
        self::assertFileExists($file);
        $contents = (string) file_get_contents($file);

        self::assertMatchesRegularExpression(
            '/\A\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]\[INFO\]\[PLATFORM\] 日本語のメッセージ\n'
            . '\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]\[DEBUG\]\[PLATFORM\] 1 行目\n2 行目\n\z/u',
            $contents
        );
    }

    public function testSkipsMessagesBelowConfiguredLevel(): void
    {
        $logger = new Logger('SECURITY', [
            'File' => $this->tmpDir . '/level.log',
            'MaxBackupIndex' => 1,
            'level' => 'WARN',
        ]);
        $logger->debug('debug');
        $logger->info('info');
        $logger->warn('warn');
        $logger->error('error');
        $logger->fatal('fatal');

        $contents = (string) file_get_contents($this->tmpDir . '/level_' . date('Ymd') . '.log');
        preg_match_all('/\]\[([A-Z]+)\]\[SECURITY\] (\w+)$/m', $contents, $matches, PREG_SET_ORDER);

        self::assertSame(
            [['WARNING', 'warn'], ['ERROR', 'error'], ['CRITICAL', 'fatal']],
            array_map(static fn (array $m): array => [$m[1], $m[2]], $matches)
        );
    }

    public function testWritesPlaceholdersAndStringableAsIs(): void
    {
        $logger = new Logger('PLATFORM', [
            'File' => $this->tmpDir . '/raw.log',
            'MaxBackupIndex' => 1,
            'level' => 'DEBUG',
        ]);
        $logger->info('{placeholder} %s %d 100% [] {}');
        $logger->error(new class () implements \Stringable {
            public function __toString(): string
            {
                return 'stringable message';
            }
        });
        $logger->warn('');

        $contents = (string) file_get_contents($this->tmpDir . '/raw_' . date('Ymd') . '.log');
        self::assertMatchesRegularExpression(
            '/\A\[[^\]]+\]\[INFO\]\[PLATFORM\] \{placeholder\} %s %d 100% \[\] \{\}\n'
            . '\[[^\]]+\]\[ERROR\]\[PLATFORM\] stringable message\n'
            . '\[[^\]]+\]\[WARNING\]\[PLATFORM\] \n\z/u',
            $contents
        );
    }

    public function testKeepsMaxBackupIndexOldFiles(): void
    {
        foreach (['20200101', '20200102', '20200103', '20200104'] as $day) {
            file_put_contents($this->tmpDir . '/rot_' . $day . '.log', $day . "\n");
            touch($this->tmpDir . '/rot_' . $day . '.log', (int) strtotime($day));
        }
        file_put_contents($this->tmpDir . '/other_20200101.log', "other\n");

        $logger = new Logger('PLATFORM', [
            'File' => $this->tmpDir . '/rot.log',
            'MaxBackupIndex' => 2,
            'level' => 'DEBUG',
        ]);
        $logger->info('today');

        $files = array_values(array_diff(scandir($this->tmpDir) ?: [], ['.', '..']));
        sort($files);
        self::assertSame(['other_20200101.log', 'rot_20200104.log', 'rot_' . date('Ymd') . '.log'], $files);
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function levelProvider(): array
    {
        return [
            'ERROR' => ['ERROR', MonologLogger::ERROR],
            'WARN' => ['WARN', MonologLogger::WARNING],
            'INFO' => ['INFO', MonologLogger::INFO],
            'DEBUG' => ['DEBUG', MonologLogger::DEBUG],
            'FATAL' => ['FATAL', MonologLogger::CRITICAL],
            '不明な文字列' => ['TRACE', MonologLogger::INFO],
            '小文字' => ['debug', MonologLogger::INFO],
        ];
    }

    #[DataProvider('levelProvider')]
    public function testMapsLevelNames(string $level, int $expected): void
    {
        $logger = new Logger('TEST', [
            'File' => $this->tmpDir . '/map.log',
            'MaxBackupIndex' => 1,
            'level' => 'DEBUG',
        ]);

        self::assertSame($expected, $logger->getLogLevel($level));
    }
}
