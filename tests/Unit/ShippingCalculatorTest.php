<?php

namespace Tests\Unit;

use App\Services\ShippingCalculator;
use PHPUnit\Framework\TestCase;

class ShippingCalculatorTest extends TestCase
{
    private function calculator(): ShippingCalculator
    {
        return new ShippingCalculator(
            [
                'base_fee' => 5000,
                'per_kg' => 3000,
                'zones' => [
                    'same_city' => 0,
                    'same_province' => 5000,
                    'same_island' => 12000,
                    'inter_island' => 25000,
                ],
                'fallback_zone' => 'same_island',
            ],
            [
                'Sumatera Utara' => 'Sumatera',
                'Aceh' => 'Sumatera',
                'DKI Jakarta' => 'Jawa',
            ],
        );
    }

    public function test_weight_is_rounded_up_to_kg_with_minimum_one_kg(): void
    {
        $c = $this->calculator();

        $this->assertSame(1, $c->billableKg(1));
        $this->assertSame(1, $c->billableKg(1000));
        $this->assertSame(2, $c->billableKg(1001));
        $this->assertSame(3, $c->billableKg(2500));
    }

    public function test_zone_detection(): void
    {
        $c = $this->calculator();

        $this->assertSame('same_city', $c->zone('Sumatera Utara', 'Medan', 'sumatera utara', 'Kota Medan'));
        $this->assertSame('same_province', $c->zone('Sumatera Utara', 'Medan', 'Sumatera Utara', 'Binjai'));
        $this->assertSame('same_island', $c->zone('Sumatera Utara', 'Medan', 'Aceh', 'Banda Aceh'));
        $this->assertSame('inter_island', $c->zone('Sumatera Utara', 'Medan', 'DKI Jakarta', 'Jakarta Selatan'));
    }

    public function test_unknown_province_uses_fallback_zone(): void
    {
        $c = $this->calculator();

        $this->assertSame('same_island', $c->zone(null, 'Medan', 'Aceh', 'Banda Aceh'));
        $this->assertSame('same_island', $c->zone('Negeri Antah Berantah', 'X', 'Aceh', 'Y'));
    }

    public function test_cost_is_base_plus_weight_plus_zone(): void
    {
        $c = $this->calculator();

        // 1.500 g -> 2 kg: 5.000 + 2 x 3.000 + 25.000 (antar pulau) = 36.000
        $q = $c->quote(1500, 'Sumatera Utara', 'Medan', 'DKI Jakarta', 'Jakarta');

        $this->assertSame(36000, $q['cost']);
        $this->assertSame('inter_island', $q['zone']);
        $this->assertSame(2, $q['billable_kg']);

        // satu kota, 500 g -> 1 kg: 5.000 + 3.000 + 0 = 8.000
        $this->assertSame(8000, $c->quote(500, 'Aceh', 'Banda Aceh', 'Aceh', 'Kota Banda Aceh')['cost']);
    }
}
