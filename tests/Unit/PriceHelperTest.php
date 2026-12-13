<?php

namespace Tests\Unit;

use App\Support\Persian;

class PriceHelperTest extends \Tests\TestCase
{
    public function test_final_price_calculates_discount(): void
    {
        $this->assertSame(750000, Persian::finalPrice(1000000, 25));
        $this->assertSame(0, Persian::finalPrice(50000, 100));
        $this->assertSame(990000, Persian::finalPrice(990000, 0));
        $this->assertSame(100000, Persian::finalPrice(100000, -5));
        $this->assertSame(0, Persian::finalPrice(0, 50));
        $this->assertSame(500, Persian::finalPrice(1000, 50));
    }

    public function test_money_formats_free(): void
    {
        $this->assertSame('رایگان', Persian::money(0));
        $this->assertSame('رایگان', Persian::money(-5));
    }
}
