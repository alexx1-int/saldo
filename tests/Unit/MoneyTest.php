<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_minor_units_and_display(): void
    {
        $this->assertSame(1, Money::minor('0,01'));
        $this->assertSame(120050, Money::minor('1200.5'));
        $this->assertSame(100, Money::minor('1'));
        $this->assertSame('−1 200,50', Money::format(-120050));
    }
}
