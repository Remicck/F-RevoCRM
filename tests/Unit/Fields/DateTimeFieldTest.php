<?php

declare(strict_types=1);

namespace Tests\Unit\Fields;

use DateTimeField;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * include/fields/DateTimeField.php の日付・時刻の書式変換とタイムゾーン変換の特性テスト。
 *
 * 期待値は今の動作を実際に動かして取り、コードを読んで確かめたもの。
 * DB のタイムゾーン（DateTimeField::$databaseTimeZone）はテストの間だけ UTC に固定する。
 * bootstrap は include/utils/utils.php 経由で DateTimeField を読み込み済み。
 */
final class DateTimeFieldTest extends TestCase
{
    use CapturesPhpWarnings;

    private ?string $savedDbTimeZone = null;

    private mixed $savedCurrentUser = null;

    protected function setUp(): void
    {
        $property = new ReflectionProperty(DateTimeField::class, 'databaseTimeZone');
        $saved = $property->getValue();
        $this->savedDbTimeZone = is_string($saved) ? $saved : null;
        $property->setValue(null, 'UTC');

        $this->savedCurrentUser = $GLOBALS['current_user'] ?? null;
        $GLOBALS['current_user'] = self::user('yyyy-mm-dd', 'UTC');
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(DateTimeField::class, 'databaseTimeZone'))->setValue(null, $this->savedDbTimeZone);
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    /**
     * DB を使わずに日付の書式とタイムゾーンだけを持つユーザーを作る。
     */
    private static function user(string $dateFormat, string $timeZone): Users
    {
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $user->{'date_format'} = $dateFormat;
        $user->time_zone = $timeZone;

        return $user;
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function userFormatProvider(): array
    {
        return [
            'dd.mm.yyyy' => ['dd.mm.yyyy', '04.03.2026'],
            'mm.dd.yyyy' => ['mm.dd.yyyy', '03.04.2026'],
            'yyyy.mm.dd' => ['yyyy.mm.dd', '2026.03.04'],
            'dd/mm/yyyy' => ['dd/mm/yyyy', '04/03/2026'],
            'mm/dd/yyyy' => ['mm/dd/yyyy', '03/04/2026'],
            'yyyy/mm/dd' => ['yyyy/mm/dd', '2026/03/04'],
            'dd-mm-yyyy' => ['dd-mm-yyyy', '04-03-2026'],
            'mm-dd-yyyy' => ['mm-dd-yyyy', '03-04-2026'],
            'yyyy-mm-dd' => ['yyyy-mm-dd', '2026-03-04'],
            // 知らない書式は並べ替えずにそのまま返す
            '未知の書式' => ['bogus', '2026-03-04'],
        ];
    }

    #[DataProvider('userFormatProvider')]
    public function test_DB形式の日付をユーザーの書式に並べ替える(string $format, string $expectedDate): void
    {
        $this->assertSame($expectedDate . ' 10:20:30', DateTimeField::__convertToUserFormat('2026-03-04 10:20:30', $format));
        // explode 済みの配列（時刻が空）も受け付け、時刻が空なら日付だけを返す
        $this->assertSame($expectedDate, DateTimeField::__convertToUserFormat(['2026-03-04', ''], $format));
    }

    public function test_ユーザー書式への変換で日付だけの文字列を渡すと警告が出る(): void
    {
        // 今の動作: 時刻の無い文字列では $date[1] が無く「Undefined array key 1」の警告が出る（結果は正しい）
        [$result, $warnings] = $this->captureWarnings(
            static fn (): string => DateTimeField::convertToUserFormat('2026-03-04', self::user('dd-mm-yyyy', 'UTC'))
        );

        $this->assertSame('04-03-2026', $result);
        $this->assertSame(['Undefined array key 1'], $warnings);
    }

    public function test_ユーザー書式への変換でTODAYは並べ替えない(): void
    {
        // 'TODAY' は特別な値として扱いそのまま返す。ただし先に explode('-') の分解をするため警告が出る（今の動作）
        [$result, $warnings] = $this->captureWarnings(
            static fn (): string => DateTimeField::__convertToUserFormat(['TODAY', ''], 'dd-mm-yyyy')
        );

        $this->assertSame('TODAY', $result);
        $this->assertSame(['Undefined array key 1', 'Undefined array key 2'], $warnings);
    }

    public function test_ユーザーの書式が空なら_dd_mm_yyyy_を使う(): void
    {
        $this->assertSame('04-03-2026 00:00:00', DateTimeField::convertToUserFormat('2026-03-04 00:00:00', self::user('', 'UTC')));
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function dbFormatProvider(): array
    {
        return [
            'dd.mm.yyyy' => ['04.03.2026', 'dd.mm.yyyy', '2026-03-04'],
            'dd/mm/yyyy' => ['04/03/2026', 'dd/mm/yyyy', '2026-03-04'],
            'dd-mm-yyyy' => ['04-03-2026', 'dd-mm-yyyy', '2026-03-04'],
            'mm-dd-yyyy' => ['03-04-2026', 'mm-dd-yyyy', '2026-03-04'],
            'yyyy-mm-dd' => ['2026-03-04', 'yyyy-mm-dd', '2026-03-04'],
            // 今の動作: 以下の書式はユーザーが選べる（__convertToUserFormat は対応している）のに
            // DB 形式への変換が対応しておらず、空文字を返す
            'mm/dd/yyyy は未対応' => ['03/04/2026', 'mm/dd/yyyy', ''],
            'yyyy/mm/dd は未対応' => ['2026/03/04', 'yyyy/mm/dd', ''],
            'mm.dd.yyyy は未対応' => ['03.04.2026', 'mm.dd.yyyy', ''],
            'yyyy.mm.dd は未対応' => ['2026.03.04', 'yyyy.mm.dd', ''],
            // 書式が空なら区切り文字から推測する（いずれも日が先とみなす）
            '空の書式・ハイフン' => ['04-03-2026', '', '2026-03-04'],
            '空の書式・ドット' => ['04.03.2026', '', '2026-03-04'],
            '空の書式・スラッシュ' => ['04/03/2026', '', '2026-03-04'],
        ];
    }

    #[DataProvider('dbFormatProvider')]
    public function test_ユーザー書式の日付をDB形式に戻す(string $date, string $format, string $expected): void
    {
        $this->assertSame($expected, DateTimeField::__convertToDBFormat($date, $format));
    }

    public function test_DB形式への変換は引数のユーザーではなく現在のユーザーの書式を使う(): void
    {
        // 今の動作（実バグの疑い）: convertToDBFormat() は $user を受け取るが、書式は
        // $current_user->date_format から取る。引数のユーザーの書式（dd-mm-yyyy）は無視される。
        $GLOBALS['current_user'] = self::user('yyyy-mm-dd', 'UTC');

        $this->assertSame('2026-03-04', DateTimeField::convertToDBFormat('2026-03-04', self::user('dd-mm-yyyy', 'UTC')));
    }

    public function test_DBのタイムゾーンからユーザーのタイムゾーンで表示する(): void
    {
        $field = new DateTimeField('2026-03-04 15:20:30');

        [$tokyo, $tokyoWarnings] = $this->captureWarnings(
            static fn (): string => $field->getDisplayDateTimeValue(self::user('yyyy-mm-dd', 'Asia/Tokyo'))
        );
        // 日付をまたぐ（UTC 15:20 → JST 翌日 00:20）
        $this->assertSame('2026-03-05 00:20:30', $tokyo);
        // 今の動作: getDisplayDate() が日付だけの文字列を convertToUserFormat() に渡すため警告が出る
        $this->assertSame(['Undefined array key 1'], $tokyoWarnings);

        $this->assertSame('00:20:30', $field->getDisplayTime(self::user('yyyy-mm-dd', 'Asia/Tokyo')));
        $this->assertSame('00:20', $field->getDisplayTimeWithoutSec(self::user('yyyy-mm-dd', 'Asia/Tokyo')));
        $this->assertSame('10:20:30', $field->getFullcalenderTime(self::user('yyyy-mm-dd', 'America/New_York')));
    }

    public function test_日付だけの値は時刻変換せずユーザー書式にする(): void
    {
        $field = new DateTimeField('2026-03-04');

        [$result, $warnings] = $this->captureWarnings(
            static fn (): string => $field->getDisplayDate(self::user('dd/mm/yyyy', 'Asia/Tokyo'))
        );

        $this->assertSame('04/03/2026', $result);
        // 今の動作: 時刻が無いと getDisplayDate() と convertToUserFormat() の両方で警告が出る
        $this->assertSame(['Undefined array key 1', 'Undefined array key 1'], $warnings);
    }

    public function test_ユーザーのタイムゾーンの日時をDBのタイムゾーンで保存用にする(): void
    {
        $user = self::user('yyyy-mm-dd', 'Asia/Tokyo');
        $GLOBALS['current_user'] = $user;
        $field = new DateTimeField('2026-03-05 01:20:30');

        [$result] = $this->captureWarnings(static fn (): string => $field->getDBInsertDateTimeValue($user));

        // JST 03/05 01:20 → UTC 03/04 16:20
        $this->assertSame('2026-03-04 16:20:30', $result);
        $this->assertSame('16:20:30', $field->getDBInsertTimeValue($user));
    }

    public function test_日_月_年の書式の日時をDBのタイムゾーンで保存用にする(): void
    {
        $user = self::user('dd-mm-yyyy', 'Asia/Tokyo');
        $GLOBALS['current_user'] = $user;
        $field = new DateTimeField('05-03-2026 01:20:30');

        [$result] = $this->captureWarnings(static fn (): string => $field->getDBInsertDateTimeValue($user));

        $this->assertSame('2026-03-04 16:20:30', $result);
    }

    public function test_月_日_年のスラッシュ書式は日と月を取り違える(): void
    {
        // 今の動作（実バグ）: sanitizeDate() の 'mm/dd/yyyy' が list($d, $m, $y) と日・月を逆に分解する。
        // 03/05/2026（3 月 5 日）が 2026-05-03（5 月 3 日）として扱われる。
        $user = self::user('mm/dd/yyyy', 'UTC');

        $this->assertSame('2026-05-03 01:20:30', DateTimeField::convertToDBTimeZone('03/05/2026 01:20:30', $user)->format('Y-m-d H:i:s'));
        // 比較: 'mm-dd-yyyy' は正しく 3 月 5 日になる
        $this->assertSame(
            '2026-03-05 01:20:30',
            DateTimeField::convertToDBTimeZone('03-05-2026 01:20:30', self::user('mm-dd-yyyy', 'UTC'))->format('Y-m-d H:i:s')
        );
    }

    public function test_タイムゾーン間で日時を変換する(): void
    {
        $this->assertSame(
            '2025-12-31T19:00:00-05:00',
            DateTimeField::convertTimeZone('2026-01-01 00:00:00', 'UTC', 'America/New_York')->format('c')
        );
        // '24:00' は '00:00' として扱う
        $this->assertSame('09:00', DateTimeField::convertTimeZone('24:00', 'UTC', 'Asia/Tokyo')->format('H:i'));
    }

    public function test_ユーザーのタイムゾーンが空なら既定のタイムゾーンを使う(): void
    {
        $saved = $GLOBALS['default_timezone'] ?? null;
        $GLOBALS['default_timezone'] = 'Asia/Tokyo';
        try {
            $converted = DateTimeField::convertToUserTimeZone('2026-03-04 00:00:00', self::user('yyyy-mm-dd', ''));
        } finally {
            $GLOBALS['default_timezone'] = $saved;
        }

        $this->assertSame('2026-03-04 09:00:00', $converted->format('Y-m-d H:i:s'));
    }

    public function test_PHPの日付書式に置き換える(): void
    {
        $this->assertSame('d-m-Y', DateTimeField::getPHPDateFormat(self::user('dd-mm-yyyy', 'UTC')));
        $this->assertSame('Y/m/d', DateTimeField::getPHPDateFormat(self::user('yyyy/mm/dd', 'UTC')));
    }

    public function test_日付を内部形式の配列に分ける(): void
    {
        $this->assertSame(['2026-03-04', '10:00:00'], DateTimeField::convertToInternalFormat('2026-03-04 10:00:00'));
        $this->assertSame([''], DateTimeField::convertToInternalFormat(null));
        $this->assertSame(['a', 'b'], DateTimeField::convertToInternalFormat(['a', 'b']));
    }
}
