<?php

declare(strict_types=1);

namespace Tests\Unit\Include\Events;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use VTEventCondition;

require_once dirname(__DIR__, 4) . '/include/events/VTEventCondition.php';

/**
 * ANTLR 3.1 からネイティブパーサへ移行した VTEventCondition を検証する。
 */
final class VTEventConditionTest extends TestCase
{
    public function testEmptyConditionAlwaysMatches(): void
    {
        $cond = new VTEventCondition('');
        $this->assertTrue($cond->test(['moduleName' => 'Accounts']));
    }

    public function testEqualityConditionWithArrayAndObject(): void
    {
        $cond = new VTEventCondition("moduleName == 'HelpDesk'");

        $this->assertTrue($cond->test(['moduleName' => 'HelpDesk']));
        $this->assertFalse($cond->test(['moduleName' => 'Accounts']));

        $entity = new class () {
            public function getModuleName(): string
            {
                return 'HelpDesk';
            }
        };
        $this->assertTrue($cond->test($entity));
    }

    public function testInClauseConditionWithMultipleAndEscapedValues(): void
    {
        $cond = new VTEventCondition("moduleName in ['Contacts', 'Leads', 'Invoice\\'s']");

        $this->assertTrue($cond->test(['moduleName' => 'Contacts']));
        $this->assertTrue($cond->test(['moduleName' => 'Leads']));
        $this->assertTrue($cond->test(['moduleName' => "Invoice's"]));
        $this->assertFalse($cond->test(['moduleName' => 'Accounts']));
    }

    public function testInvalidSyntaxThrowsInvalidArgumentException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new VTEventCondition('moduleName != 123');
    }
}
