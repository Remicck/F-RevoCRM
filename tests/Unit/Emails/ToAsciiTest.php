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

namespace Tests\Unit\Emails;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ToAscii;

/**
 * メールのテキスト版本文（AltBody）で使う ASCII 変換（libraries/ToAscii）の今の結果を固定する。
 *
 * Emails_Mailer_Model::convertToAscii() の中身。send_mail()（modules/Emails/mail.php）、
 * ワークフローのメール送信（VTEmailTask）、定期レポートのメール（Reports_ScheduleReports_Model）が
 * テキスト版本文をこれで作る。置換文字は '' で呼ばれる。
 *
 * 今の動作として固定しておくもの（直すかどうかは仕様の判断が要るため、ここでは変えない）:
 *   - 日本語・半角カナは消える（置換文字 ''）
 *   - 非 ASCII を含む文字列では改行が消える（1 文字ずつ /./u で取り出すため、改行が一致しない）
 *   - translit_extra.ser は読めていない（読み込みパスの誤り。常に iconv と NFD だけで変換する）
 *
 * iconv の実装で結果が変わるため、glibc の iconv でだけ実行する（コンテナ・CI は glibc）。
 *
 * glibc の版でも iconv の //TRANSLIT の変換表が違う。絵文字は glibc 2.36（開発用コンテナ）では
 * 変換できず消えるが、glibc 2.39（CI の ubuntu-24.04）では '😀' が ':-D' になる。そのため絵文字は
 * 決まった結果を固定する表（conversionProvider）から外し、「ASCII だけになり前後の文字は残る」
 * ことだけを testEmojiBecomesAsciiOrDisappears で確かめる。
 * 表に残したほかのケースは、glibc 2.36・2.39 と、ロケール C・C.UTF-8・en_US.UTF-8 で同じ結果に
 * なることを確かめてある。
 */
final class ToAsciiTest extends TestCase
{
    protected function setUp(): void
    {
        if (ICONV_IMPL !== 'glibc') {
            self::markTestSkipped('glibc の iconv でない環境では結果が変わるため実行しない: ' . ICONV_IMPL);
        }
        require_once dirname(__DIR__, 3) . '/libraries/ToAscii/ToAscii.php';
    }

    /**
     * @return array<string, array{string, string, string}> [入力, 置換文字 '' の結果, 置換文字 '?' の結果]
     */
    public static function conversionProvider(): array
    {
        return [
            'ASCII だけならそのまま' => ['Hello, World! 123', 'Hello, World! 123', 'Hello, World! 123'],
            '日本語は消える' => ['こんにちは 世界', ' ', '????? ??'],
            'ラテン文字は近い ASCII に' => ['Café naïve Ærøskøbing Straße', 'Cafe naive AEroskobing Strasse', 'Cafe naive AEroskobing Strasse'],
            '全角英数は半角に' => ['ＡＢＣ１２３', 'ABC123', 'ABC123'],
            '丸数字は数字に' => ['①②③', '123', '123'],
            '半角カナは消える' => ['ｱｲｳ', '', '???'],
            '引用符とダッシュ' => ['“q” ‘s’ — –', '"q" \'s\' -- -', '"q" \'s\' -- -'],
            '記号' => ['© ® ™ € £ ¥ °', '(C) (R) TM EUR GBP JPY ', '(C) (R) TM EUR GBP JPY ?'],
            '混在' => ['こんにちは Café ①ｱ ß “q”', ' Cafe 1 ss "q"', '????? Cafe 1? ss "q"'],
            '非 ASCII を含むと改行が消える' => ["a\né\tb", "ae\tb", "ae\tb"],
            'ASCII だけなら改行は残る' => ["a\nb", "a\nb", "a\nb"],
            'ノーブレークスペースは空白に' => ["A\u{00A0}B", 'A B', 'A B'],
        ];
    }

    #[DataProvider('conversionProvider')]
    public function testConvertsToAscii(string $input, string $withEmpty, string $withQuestion): void
    {
        self::assertSame($withEmpty, ToAscii::convertToAscii($input, ''));
        self::assertSame($withQuestion, ToAscii::convertToAscii($input));
    }

    /**
     * 絵文字の変換先は glibc の版で違う（2.36 では変換できず置換文字、2.39 では ':-D'）。
     * どちらでも ASCII だけになり、前後の文字が残ることを確かめる。
     */
    public function testEmojiBecomesAsciiOrDisappears(): void
    {
        foreach (['' => ['OK  done', 'OK :-D done'], '?' => ['OK ? done', 'OK :-D done']] as $subst => $accepted) {
            $result = ToAscii::convertToAscii('OK 😀 done', (string) $subst);
            self::assertContains($result, $accepted, '置換文字 ' . var_export((string) $subst, true));
        }
    }
}
