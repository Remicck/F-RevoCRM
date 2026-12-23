<?php

declare(strict_types=1);

namespace Tests\Unit\Emails;

use PHPMailer\PHPMailer\PHPMailer;
use PHPUnit\Framework\TestCase;
use Vtiger_Mailer;

require_once dirname(__DIR__, 3) . '/vtlib/Vtiger/Mailer.php';

/**
 * Composer 管理の phpmailer/phpmailer へ移行した Vtiger_Mailer および PHPMailer の互換性を検証する。
 */
final class PHPMailerMigrationTest extends TestCase
{
    public function testVtigerMailerExtendsComposerPhpMailerAndBuildsUtf8MimeMessage(): void
    {
        $GLOBALS['default_charset'] = 'UTF-8';

        // DB 接続なしで initialize() をスキップできるサブクラスで検証する
        $mailer = new class () extends Vtiger_Mailer {
            public function initialize(): void
            {
                $this->Timeout = 30;
                $this->isSMTP();
            }
        };

        $this->assertInstanceOf(PHPMailer::class, $mailer);
        $this->assertSame('UTF-8', $mailer->CharSet);

        $mailer->ConfigSenderInfo('sender@example.com', '送信者テスト', 'reply@example.com');
        $mailer->AddAddress('recipient@example.com', '受信者テスト');
        $mailer->Subject = '件名テスト';
        $mailer->Body = '<p>本文テスト</p>';
        $mailer->IsHTML(true);

        $this->assertTrue($mailer->preSend());
        $raw = (string) $mailer->getMailString();

        $this->assertStringContainsString('charset=UTF-8', $raw);
        $this->assertStringContainsString('sender@example.com', $raw);
        $this->assertStringContainsString('recipient@example.com', $raw);
        $this->assertStringContainsString('reply@example.com', $raw);
        $this->assertArrayHasKey('connect_host', $mailer->getTranslations());
    }
}
