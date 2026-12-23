<?php

declare(strict_types=1);

namespace Tests\Unit\Emails\Models;

use Emails_Mailer_Model;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 4) . '/modules/Emails/models/Mailer.php';

/**
 * libraries/ToAscii から voku/portable-ascii へ移行した Emails_Mailer_Model::convertToAscii() を検証する。
 */
final class MailerConvertToAsciiTest extends TestCase
{
    public function testPreservesNewlinesAndTransliteratesAccentedAndFullwidthCharacters(): void
    {
        $this->assertSame("Hello World\nLine 2", Emails_Mailer_Model::convertToAscii("Hello World\nLine 2"));
        $this->assertSame('cafe naive resume', Emails_Mailer_Model::convertToAscii('café naïve résumé'));
        $this->assertSame(' Hello 123', Emails_Mailer_Model::convertToAscii('日本語テスト Hello １２３', ''));
        $this->assertSame('?????? Hello 123', Emails_Mailer_Model::convertToAscii('日本語テスト Hello １２３', '?'));
    }
}
