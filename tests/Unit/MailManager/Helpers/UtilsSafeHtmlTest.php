<?php

declare(strict_types=1);

namespace Tests\Unit\MailManager\Helpers;

use MailManager_Utils_Helper;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/modules/MailManager/helpers/Utils.php';

/**
 * HTML_Safe から ezyang/htmlpurifier へ移行した MailManager_Utils_Helper::safe_html_string() を検証する。
 */
final class UtilsSafeHtmlTest extends TestCase
{
    public function testRemovesDangerousScriptsAndEventHandlers(): void
    {
        $html = '<p onclick="alert(1)">Hello</p><script>alert("xss")</script><a href="javascript:alert(2)">link</a>';
        $result = MailManager_Utils_Helper::safe_html_string($html);

        $this->assertStringContainsString('<p>Hello</p>', $result);
        $this->assertStringNotContainsString('<script', $result);
        $this->assertStringNotContainsString('onclick', $result);
        $this->assertStringNotContainsString('javascript:', $result);
    }

    public function testPreservesInlineCidImages(): void
    {
        $html = '<p>本文</p><img src="cid:image001.png@01D8ABCD.12345678" alt="inline" />';
        $result = MailManager_Utils_Helper::safe_html_string($html);

        $this->assertStringContainsString('src="cid:image001.png@01D8ABCD.12345678"', $result);
        $this->assertStringContainsString('本文', $result);
    }

    public function testPreservesBodyWhenUnclosedXmlDeclarationExists(): void
    {
        $html = '<?xml encoding="utf-8"><p>HipChat メッセージ本文</p>';
        $result = MailManager_Utils_Helper::safe_html_string($html);

        $this->assertStringContainsString('<p>HipChat メッセージ本文</p>', $result);
        $this->assertStringNotContainsString('<?xml', $result);
    }
}
