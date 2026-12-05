<?php

declare(strict_types=1);

namespace Tests\Unit\Includes\Runtime;

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Tests\Support\LanguageConverterRules;
use Vtiger_Language_Handler;

/**
 * 本物の Vtiger_Language_Handler（includes/runtime/LanguageHandler.php）の、言語ファイルの読み込みと
 * 文言変換ルール（Settings_LanguageConverter）のあて方を固定する。
 *
 * Unit のほかのテストは同名のスタブ（tests/Support/LanguageHandlerStubs.php）を使うため、
 * 本物を読むこのテストはプロセスを分けて動かす。変換ルールは DB を使わないスタブ
 * （tests/Support/LanguageConverterStub.php）を通して
 * Tests\Support\LanguageConverterRules で与える。言語ファイルは本物の languages/ja_jp を読む。
 */
#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class LanguageHandlerTest extends TestCase
{
    protected function setUp(): void
    {
        require_once TEST_ROOT . '/Support/LanguageConverterStub.php';
        require_once dirname(TEST_ROOT) . '/includes/runtime/LanguageHandler.php';
        LanguageConverterRules::reset();
    }

    public function test_言語ファイルを読むときにそのモジュールと言語の変換ルールをあてる(): void
    {
        LanguageConverterRules::$rules = [
            ['module' => 'Accounts', 'language' => 'ja_jp', 'before' => '顧客企業', 'after' => '取引先'],
            // 別の言語・別のモジュールのルールはあてない
            ['module' => 'Accounts', 'language' => 'en_us', 'before' => '取引先', 'after' => 'x'],
            ['module' => 'Contacts', 'language' => 'ja_jp', 'before' => '取引先', 'after' => 'y'],
        ];

        $strings = Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp', 'Accounts');

        // 直す前は打ち間違い（$moudle）でモジュール名が渡らず、モジュール固有のルールがあたらなかった
        $this->assertSame('取引先', $strings['languageStrings']['SINGLE_Accounts']);
        $this->assertSame('取引先の追加', $strings['languageStrings']['LBL_ADD_RECORD']);
        // JS 向けの文字列にも同じルールをあてる
        $this->assertSame(
            'この取引先を削除すると、関連する案件と見積りも削除されます。 この取引先を削除しますか？',
            $strings['jsLanguageStrings']['LBL_DELETE_CONFIRMATION']
        );
        $first = LanguageConverterRules::$calls[0];
        $this->assertSame('Accounts', $first['module']);
        $this->assertSame('ja_jp', $first['language']);
    }

    public function test_読み込んだ言語ファイルは言語とモジュールごとに使い回す(): void
    {
        Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp', 'Accounts');
        $count = count(LanguageConverterRules::$calls);
        $this->assertGreaterThan(0, $count);

        // 2 回目はファイルを読まず、変換もしない
        Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp', 'Accounts');
        $this->assertCount($count, LanguageConverterRules::$calls);
    }

    public function test_コロン区切りのモジュール名はドット区切りとして読む(): void
    {
        $strings = Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp', 'Settings:LanguageConverter');

        $this->assertSame('文言変更', $strings['languageStrings']['LanguageConverter']);
        $this->assertSame('Settings.LanguageConverter', LanguageConverterRules::$calls[0]['module']);
    }

    public function test_言語ファイルが無いモジュールは空の配列を返し警告を出さない(): void
    {
        // 直す前は、まだ調べていないファイルの存在を未定義のキーで読んで警告が出ていた
        $this->assertSame([], Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp', 'NoSuchModuleForTest'));
        $this->assertSame([], Vtiger_Language_Handler::getModuleStringsFromFile('xx_xx', 'Accounts'));
    }

    public function test_モジュールの文字列にはモジュール名で変換ルールをあてる(): void
    {
        $this->assertSame('顧客企業', Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'SINGLE_Accounts', 'Accounts'));

        // 言語を限らない（all）ルールは、読み込み時と取り出し時の両方であたる
        LanguageConverterRules::$rules = [
            ['module' => 'Contacts', 'language' => 'all', 'before' => '顧客担当者', 'after' => '担当者'],
        ];
        $this->assertSame('担当者', Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'SINGLE_Contacts', 'Contacts'));
        // 取り出し時の呼び出し: 直す前は $$module（モジュール名を変数名とする変数）で、モジュール名が渡らなかった
        $calls = LanguageConverterRules::$calls;
        $last = end($calls);
        $this->assertNotFalse($last);
        $this->assertSame('Contacts', $last['module']);
        $this->assertSame('all', $last['language']);
    }

    public function test_サブモジュールに無いキーは親モジュールから引く(): void
    {
        // Settings のサブモジュールは Settings.Vtiger を親として引く
        $this->assertSame(
            '少なくとも1人のメンバーをグループに選択してください',
            Vtiger_Language_Handler::getJSTranslatedString('ja_jp', 'JS_PLEASE_SELECT_ATLEAST_ONE_MEMBER_FOR_A_GROUP', 'Settings:LanguageConverter')
        );
        $this->assertSame('全モジュール共通', Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'common', 'Settings:LanguageConverter'));
    }

    public function test_共通の文字列には呼び出し元のモジュールの変換ルールをあてる(): void
    {
        LanguageConverterRules::$rules = [
            ['module' => 'Accounts', 'language' => 'all', 'before' => '保存', 'after' => '登録'],
        ];

        // LBL_SAVE は Accounts には無く、共通（Vtiger）にある
        $this->assertSame('登録', Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'LBL_SAVE', 'Accounts'));
        // 直す前は変換した値を捨てて、変換前の共通の文字列を返していた
        $this->assertSame('保存', Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'LBL_SAVE', 'Contacts'));
    }

    public function test_どこにも無いキーはnullを返す(): void
    {
        $this->assertNull(Vtiger_Language_Handler::getLanguageTranslatedString('ja_jp', 'NO_SUCH_KEY_FOR_TEST', 'Accounts'));
        $this->assertSame('NO_SUCH_KEY_FOR_TEST', Vtiger_Language_Handler::getJSTranslatedString('ja_jp', 'NO_SUCH_KEY_FOR_TEST', 'Accounts'));
    }

    public function test_JS向けの文字列を書き出すとサブモジュールに親モジュールと共通の文字列を足す(): void
    {
        $GLOBALS['default_language'] = 'ja_jp';
        $reflection = new \ReflectionProperty(Vtiger_Language_Handler::class, 'userLanguage');
        $reflection->setValue(null, 'ja_jp');

        $exported = Vtiger_Language_Handler::export('Settings.LanguageConverter', 'jsLanguageStrings');

        // 直す前は、まだ作っていない $commonStrings を足そうとして TypeError で落ちていた
        $this->assertSame(
            '少なくとも1人のメンバーをグループに選択してください',
            $exported['JS_PLEASE_SELECT_ATLEAST_ONE_MEMBER_FOR_A_GROUP']
        );
        $common = Vtiger_Language_Handler::getModuleStringsFromFile('ja_jp');
        $this->assertNotEmpty($common['jsLanguageStrings']);
        foreach (array_keys($common['jsLanguageStrings']) as $key) {
            $this->assertArrayHasKey($key, $exported);
        }
    }

    public function test_今の動作_コロン区切りのサブモジュールは書き出しで親モジュールを足さない(): void
    {
        $GLOBALS['default_language'] = 'ja_jp';
        $reflection = new \ReflectionProperty(Vtiger_Language_Handler::class, 'userLanguage');
        $reflection->setValue(null, 'ja_jp');

        // 今の動作: export() は親モジュールを探すときにモジュール名の ':' を '.' に直さないため、
        // 画面から渡る 'Settings:X'（includes/runtime/Controller.php の getJSLanguageStrings）では
        // 親（Settings.Vtiger）の文字列を足さない。モジュール自身と共通の文字列は足す
        $exported = Vtiger_Language_Handler::export('Settings:LanguageConverter', 'jsLanguageStrings');
        $this->assertArrayNotHasKey('JS_PLEASE_SELECT_ATLEAST_ONE_MEMBER_FOR_A_GROUP', $exported);
        $this->assertNotSame([], $exported);
    }
}
