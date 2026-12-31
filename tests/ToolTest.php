<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use XoopsModules\Toolshed\LoanRefused;
use XoopsModules\Toolshed\Tool;
use XoopsModules\Toolshed\ToolBorrowed;

final class ToolTest extends TestCase
{
    private const int LAURA  = 2;
    private const int TOMASZ = 3;
    private const int ANA    = 4;

    public function testAMemberKeepsAToolForTwoWeeks(): void
    {
        $tool = new Tool('Hedge trimmer', self::LAURA);
        $tool->lendTo(self::TOMASZ, strtotime('2027-05-01'));

        self::assertFalse($tool->isFree());
        self::assertSame('2027-05-15', date('Y-m-d', $tool->dueAt));
        self::assertInstanceOf(ToolBorrowed::class, $tool->releaseEvents()[0]);
    }

    public function testALentToolIsNotLentAgain(): void
    {
        $tool = new Tool('Hedge trimmer', self::LAURA);
        $tool->lendTo(self::TOMASZ, time());

        $this->expectException(LoanRefused::class);
        $tool->lendTo(self::ANA, time());
    }

    public function testANameThatDoesNotFitIsRefused(): void
    {
        $this->expectException(LoanRefused::class);
        new Tool(str_repeat('x', 101), self::LAURA);
    }

    public function testOnlyTheBorrowerGivesAToolBack(): void
    {
        $tool = new Tool('Hedge trimmer', self::LAURA);
        $tool->lendTo(self::TOMASZ, time());

        $this->expectException(LoanRefused::class);
        $tool->giveBack(self::ANA);
    }
}
