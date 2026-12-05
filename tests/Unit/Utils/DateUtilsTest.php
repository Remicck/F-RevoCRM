<?php

declare(strict_types=1);

namespace Tests\Unit\Utils;

use DateTimeField;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionProperty;
use Tests\Support\CapturesPhpWarnings;
use Users;

/**
 * include/utils/utils.php の日付まわりの共通関数（保存用の日付・日時への変換、日時の差）の特性テスト。
 * DB のタイムゾーンはテストの間だけ UTC に固定する。
 */
final class DateUtilsTest extends TestCase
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
    }

    protected function tearDown(): void
    {
        (new ReflectionProperty(DateTimeField::class, 'databaseTimeZone'))->setValue(null, $this->savedDbTimeZone);
        $GLOBALS['current_user'] = $this->savedCurrentUser;
    }

    private static function useUser(string $dateFormat, string $timeZone): void
    {
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $user->{'date_format'} = $dateFormat;
        $user->time_zone = $timeZone;
        $GLOBALS['current_user'] = $user;
    }

    public function test_日_月_年の書式の日付を保存用にする(): void
    {
        self::useUser('dd-mm-yyyy', 'UTC');

        $this->assertSame('2026-03-04', getValidDBInsertDateValue('04-03-2026'));
        // 年が先ならユーザーの書式によらず年-月-日として読む
        $this->assertSame('2026-03-04', getValidDBInsertDateValue('2026-03-04'));
        // スラッシュ・ドットはハイフンに置き換え、1 桁は 0 で埋める
        $this->assertSame('2026-03-04', getValidDBInsertDateValue('4/3/2026'));
        $this->assertSame('2026-03-04', getValidDBInsertDateValue('2026-3-4'));
    }

    public function test_月_日_年の書式の日付を保存用にする(): void
    {
        self::useUser('mm-dd-yyyy', 'UTC');

        $this->assertSame('2026-03-04', getValidDBInsertDateValue('03-04-2026'));
        $this->assertSame('2026-03-04', getValidDBInsertDateValue('3/4/2026'));
        $this->assertSame('2026-03-04', getValidDBInsertDateValue('2026-03-04'));
    }

    public function test_日付として読めない値は空文字(): void
    {
        self::useUser('dd-mm-yyyy', 'UTC');

        // 今の動作: 区切りが無いと分解で警告が出る
        [$empty, $emptyWarnings] = $this->captureWarnings(static fn (): string => getValidDBInsertDateValue(''));
        $this->assertSame('', $empty);
        $this->assertSame(['Undefined array key 1', 'Undefined array key 2'], $emptyWarnings);

        [$text] = $this->captureWarnings(static fn (): string => getValidDBInsertDateValue('abc'));
        $this->assertSame('', $text);
    }

    public function test_ユーザーの日時を保存用の日時にする(): void
    {
        self::useUser('dd-mm-yyyy', 'Asia/Tokyo');

        [$result] = $this->captureWarnings(static fn (): ?string => getValidDBInsertDateTimeValue('04-03-2026 10:20:30'));
        // JST 10:20:30 → UTC 01:20:30
        $this->assertSame('2026-03-04 01:20:30', $result);

        // 秒・分を省くと 00 で補う
        [$withoutMinutes] = $this->captureWarnings(static fn (): ?string => getValidDBInsertDateTimeValue('04-03-2026 10'));
        $this->assertSame('2026-03-04 01:00:00', $withoutMinutes);

        // 日付だけなら日付の変換だけ
        $this->assertSame('2026-03-04', getValidDBInsertDateTimeValue('04-03-2026'));
        // 空白で 4 つ以上に分かれる値は null
        $this->assertNull(getValidDBInsertDateTimeValue('a b c d'));
    }

    public function test_12時間表記の午後を無視する(): void
    {
        // 今の動作（実バグ）: 3 つに分かれる値（12 時間表記）を受け付けるが、AM/PM の部分を捨てる。
        // 午後 10:20（JST 22:20 = UTC 13:20）が午前 10:20 として保存される。
        self::useUser('dd-mm-yyyy', 'Asia/Tokyo');

        [$result] = $this->captureWarnings(static fn (): ?string => getValidDBInsertDateTimeValue('04-03-2026 10:20 PM'));

        $this->assertSame('2026-03-04 01:20:00', $result);
    }

    public function test_日時の差(): void
    {
        $this->assertSame(
            [
                'years' => 1,
                'months_total' => 13,
                'months' => 1,
                'days_total' => 398.0,
                'days' => 2,
                'hours_total' => 9556.0,
                // 今の動作: hours だけ date('G') の文字列のまま
                'hours' => '4',
                'minutes_total' => 573365.0,
                'minutes' => 5,
                'seconds_total' => 34401906,
                'seconds' => 6,
            ],
            dateDiff('2026-01-01 00:00:00', '2027-02-03 04:05:06')
        );
        // 順番を入れ替えても絶対値で同じ
        $this->assertSame(dateDiff('2026-03-01', '2026-03-04'), dateDiff('2026-03-04', '2026-03-01'));
        $this->assertSame(3.0, dateDiff('2026-03-01', '2026-03-04')['days_total']);
    }
}
