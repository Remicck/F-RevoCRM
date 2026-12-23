<?php

declare(strict_types=1);

namespace Tests\Unit\Emails\Models;

use Emails_Mailer_Model;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/modules/Emails/models/Mailer.php';

/**
 * libraries/InStyle から tijsverkoyen/css-to-inline-styles へ移行した convertCssToInline() を検証する。
 */
final class MailerCssToInlineTest extends TestCase
{
    public function testInlinesStylesForHtmlFragmentWithoutAddingHtmlWrapper(): void
    {
        $html = '<style>p.note { color: red; }</style><p class="note">日本語テスト</p>';
        $result = Emails_Mailer_Model::convertCssToInline($html);

        $this->assertStringContainsString('color: red;', $result);
        $this->assertStringContainsString('日本語テスト', $result);
        $this->assertStringNotContainsString('<html', $result);
        $this->assertStringNotContainsString('<style', $result);
    }

    public function testInlinesStylesForFullHtmlDocument(): void
    {
        $html = '<html><head><style>.title { font-weight: bold; }</style></head><body><h1 class="title">見出し</h1></body></html>';
        $result = Emails_Mailer_Model::convertCssToInline($html);

        $this->assertStringContainsString('font-weight: bold;', $result);
        $this->assertStringContainsString('見出し', $result);
    }

    public function testReturnsInputUnchangedWhenNoStyleTagExists(): void
    {
        $html = '<p>スタイルなし</p>';
        $this->assertSame($html, Emails_Mailer_Model::convertCssToInline($html));
    }
}
