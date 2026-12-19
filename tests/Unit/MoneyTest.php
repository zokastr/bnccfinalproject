<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_rupiah_is_prefixed_and_uses_dot_separator()
    {
        $this->assertSame('Rp. 15.000', Money::rupiah(15000));
        $this->assertSame('Rp. 1.234.567', Money::rupiah(1234567));
        $this->assertSame('Rp. 0', Money::rupiah(0));
    }
}
