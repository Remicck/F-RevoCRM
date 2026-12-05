<?php

declare(strict_types=1);

namespace Tests\Unit\Utils;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Users;
use Vtiger_Functions;

/**
 * Vtiger_Functions（vtlib/Vtiger/Functions.php）のうち DB を使わない関数の特性テスト。
 * SQL の組み立て・ファイルサイズ・パスワード・暗号化・URL の取り出しなど。
 */
final class VtigerFunctionsTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function countQueryProvider(): array
    {
        return [
            // 改行・連続する空白は 1 個の空白にし、GROUP BY と ORDER BY 以降を落とす
            'GROUP BY と ORDER BY' => [
                "SELECT a,\n b FROM t WHERE x=1 GROUP BY a ORDER BY b",
                'SELECT count(*) AS count  FROM t WHERE x=1 ',
            ],
            '小文字' => ['select a from t order by a', 'SELECT count(*) AS count  from t '],
            // 今の動作（実バグ）: 最初の ' FROM ' から後ろを使うため、SELECT 句の副問い合わせの FROM で切れて
            // 壊れた SQL になる
            'SELECT 句に副問い合わせ' => [
                'SELECT a, (SELECT 1 FROM x) AS s FROM t',
                'SELECT count(*) AS count  FROM x) AS s FROM t',
            ],
            // 今の動作（実バグ）: 副問い合わせの中の ORDER BY で切れて括弧が閉じない
            '副問い合わせに ORDER BY' => [
                'SELECT a FROM t WHERE b IN (SELECT c FROM u ORDER BY c) ORDER BY a',
                'SELECT count(*) AS count  FROM t WHERE b IN (SELECT c FROM u ',
            ],
        ];
    }

    #[DataProvider('countQueryProvider')]
    public function test_件数を数えるSQLにする(string $query, string $expected): void
    {
        $this->assertSame($expected, Vtiger_Functions::mkCountQuery($query));
    }

    public function test_レコード名を読むSQLを組み立てる(): void
    {
        $this->assertSame(
            'SELECT `vtiger_account`.`accountname` AS `accountname`, `vtiger_account`.`accountid` AS `id`'
            . ' FROM `vtiger_account` WHERE `vtiger_account`.`accountid` IN (?,?,?)',
            Vtiger_Functions::buildEntityLabelQuery('vtiger_account', 'accountid', ['accountname'], ['accountname' => 'vtiger_account'], 3)
        );
        // 別テーブルの列は LEFT JOIN する。ID が 0 個でもプレースホルダは 1 個
        $this->assertSame(
            'SELECT `vtiger_contactdetails`.`lastname` AS `lastname`, `vtiger_contactsubdetails`.`nickname` AS `nickname`,'
            . ' `vtiger_contactdetails`.`contactid` AS `id`'
            . ' FROM `vtiger_contactdetails` LEFT JOIN `vtiger_contactsubdetails`'
            . ' ON `vtiger_contactsubdetails`.`contactid` = `vtiger_contactdetails`.`contactid`'
            . ' WHERE `vtiger_contactdetails`.`contactid` IN (?)',
            Vtiger_Functions::buildEntityLabelQuery(
                'vtiger_contactdetails',
                'contactid',
                ['lastname', 'nickname'],
                ['nickname' => 'vtiger_contactsubdetails'],
                0
            )
        );
    }

    public function test_レコード名を読むSQLに使えない名前は例外(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage("Unsafe SQL identifier: 'a b'");

        Vtiger_Functions::buildEntityLabelQuery('vtiger_account', 'accountid', ['a b'], [], 1);
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function fileSizeProvider(): array
    {
        return [
            '1KB 未満も KB' => [500, '0.49KB'],
            'ゼロ' => [0, '0KB'],
            '1KB' => [1024, '1KB'],
            '1.5KB' => [1536, '1.5KB'],
            // 今の動作: ちょうど 1MB は単位を繰り上げず 1024KB になる（比較が > のため）
            'ちょうど 1MB' => [1048576, '1024KB'],
            '1MB を超える' => [1048577, '1MB'],
            '5GB' => [5 * 1024 * 1024 * 1024, '5GB'],
        ];
    }

    #[DataProvider('fileSizeProvider')]
    public function test_ファイルサイズの表示(int $bytes, string $expected): void
    {
        $this->assertSame($expected, Vtiger_Functions::convertFileSizeToUserFormat($bytes));
    }

    public function test_パスワードの暗号化と照合(): void
    {
        $this->assertTrue(Vtiger_Functions::compareEncryptedPassword('pw', Vtiger_Functions::generateEncryptedPassword('pw', 'PHASH'), 'PHASH'));
        $this->assertTrue(Vtiger_Functions::compareEncryptedPassword('pw', Vtiger_Functions::generateEncryptedPassword('pw', 'CRYPT'), 'CRYPT'));
        $this->assertFalse(Vtiger_Functions::compareEncryptedPassword('px', Vtiger_Functions::generateEncryptedPassword('pw', 'CRYPT'), 'CRYPT'));
        $this->assertSame(md5('pw'), Vtiger_Functions::generateEncryptedPassword('pw', 'MD5'));
        $this->assertTrue(Vtiger_Functions::compareEncryptedPassword('pw', md5('pw'), 'MD5'));
        // 知らない方式での照合は平文の比較
        $this->assertTrue(Vtiger_Functions::compareEncryptedPassword('pw', 'pw', 'PLAIN'));
        // 方式を省くと password_hash()
        $this->assertTrue(password_verify('pw', Vtiger_Functions::generateEncryptedPassword('pw')));
    }

    public function test_知らない暗号化方式は例外(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid encryption mode: XX');

        Vtiger_Functions::generateEncryptedPassword('pw', 'XX');
    }

    public function test_値を隠して戻す(): void
    {
        $protected = Vtiger_Functions::toProtectedText('secret');

        $this->assertStringStartsWith('$ve$', $protected);
        $this->assertTrue(Vtiger_Functions::isProtectedText($protected));
        $this->assertSame('secret', Vtiger_Functions::fromProtectedText($protected));
        // 隠していない値はそのまま
        $this->assertSame('plain', Vtiger_Functions::fromProtectedText('plain'));
        $this->assertFalse(Vtiger_Functions::isProtectedText('plain'));
        $this->assertSame('', Vtiger_Functions::toProtectedText(''));
        $this->assertFalse(Vtiger_Functions::isProtectedText(''));
    }

    public function test_HTMLからリンクのURLを取り出す(): void
    {
        $html = '<p><a href="https://example.com">Ex</a><a href="mailto:a@example.com">m</a>'
            . '<a href="#top">t</a><a href="tel:1">t</a><a href="https://example.com">日本</a></p>';

        // mailto: / tel: / # で始まるものは除き、URL ごとにリンクの文字をまとめる
        $this->assertSame(['https://example.com' => ['Ex', '日本']], Vtiger_Functions::getUrlsFromHtml($html));
        $this->assertSame([], Vtiger_Functions::getUrlsFromHtml(''));
    }

    public function test_ファイルの公開URL(): void
    {
        $this->assertSame('public.php?fid=12&key=' . md5('a.png'), Vtiger_Functions::getFilePublicURL(12, 'a.png'));
        $this->assertSame('', Vtiger_Functions::getFilePublicURL(0, 'a.png'));
    }

    public function test_base64の埋め込み画像を外す(): void
    {
        $this->assertSame('<img src=>x', Vtiger_Functions::strip_base64_data('<img src="data:image/png;base64,AAAA">x'));

        // 印を付ける指定なら、外した値を印と対応づけて返す
        $markers = null;
        $this->assertSame(
            '<img src=__VTIGERB64STRIPMARK_0>',
            Vtiger_Functions::strip_base64_data('<img src="data:image/png;base64,AAAA">', true, $markers)
        );
        $this->assertSame(['__VTIGERB64STRIPMARK_0' => '"data:image/png;base64,AAAA"'], $markers);
    }

    public function test_JWTの本文を読む(): void
    {
        $payload = rtrim(strtr(base64_encode('{"sub":"1","name":"x"}'), '+/', '-_'), '=');

        // 署名は検証しない
        $this->assertSame(['sub' => '1', 'name' => 'x'], Vtiger_Functions::jwtDecode('h.' . $payload . '.s'));
    }

    public function test_特別な日付と時刻の条件(): void
    {
        $this->assertSame(
            [
                'lessthandaysago', 'morethandaysago', 'inlessthan', 'inmorethan', 'daysago', 'dayslater',
                'lessthanhoursbefore', 'lessthanhourslater', 'morethanhoursbefore', 'morethanhourslater',
            ],
            Vtiger_Functions::getSpecialDateTimeCondtions()
        );
    }

    public function test_管理者か(): void
    {
        $user = (new ReflectionClass(Users::class))->newInstanceWithoutConstructor();
        $user->is_admin = 'on';
        $this->assertTrue(Vtiger_Functions::userIsAdministrator($user));

        $user->is_admin = 'off';
        $this->assertFalse(Vtiger_Functions::userIsAdministrator($user));
    }
}
