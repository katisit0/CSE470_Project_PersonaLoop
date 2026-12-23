<?php

namespace Tests\Unit;

use App\Services\BondService;
use PHPUnit\Framework\TestCase;

class BondServiceTest extends TestCase
{
    public function test_levels_follow_the_bond_point_thresholds(): void
    {
        foreach ([0 => 1, 9 => 1, 10 => 2, 49 => 2, 50 => 3, 399 => 9, 400 => 10, 5000 => 10] as $points => $level) {
            $this->assertSame($level, BondService::levelFor($points), "$points bond points");
        }
    }
}
