<?php

namespace App\Services;

/**
 * Menghitung ongkos kirim dari berat barang dan zona jarak
 * antara kota/provinsi toko (asal) dan alamat pembeli (tujuan).
 *
 * ongkir = tarif dasar + (berat dibulatkan ke kg, minimal 1 kg x tarif per kg) + tarif zona
 *
 * Kelas ini tidak memakai database sehingga mudah diuji.
 */
class ShippingCalculator
{
    public const ZONE_SAME_CITY = 'same_city';
    public const ZONE_SAME_PROVINCE = 'same_province';
    public const ZONE_SAME_ISLAND = 'same_island';
    public const ZONE_INTER_ISLAND = 'inter_island';

    /**
     * @param array<string,mixed>|null $config
     * @param array<string,string>|null $provinces peta provinsi => pulau
     */
    public function __construct(
        private ?array $config = null,
        private ?array $provinces = null,
    ) {
        $this->config ??= (array) config('marketplace.shipping');
        $this->provinces ??= (array) config('provinces');
    }

    /** Berat dalam gram dibulatkan ke atas menjadi kg, minimal 1 kg. */
    public function billableKg(int $weightGram): int
    {
        return max(1, (int) ceil($weightGram / 1000));
    }

    /** Menentukan zona jarak asal -> tujuan. */
    public function zone(
        ?string $originProvince,
        ?string $originCity,
        ?string $destProvince,
        ?string $destCity,
    ): string {
        $originProvince = $this->normalizeProvince($originProvince);
        $destProvince = $this->normalizeProvince($destProvince);

        // Provinsi salah satu pihak tidak diketahui: pakai zona cadangan.
        if ($originProvince === null || $destProvince === null) {
            return (string) ($this->config['fallback_zone'] ?? self::ZONE_SAME_ISLAND);
        }

        if ($originProvince === $destProvince) {
            $o = $this->normalizeCity($originCity);
            $d = $this->normalizeCity($destCity);

            return ($o !== '' && $o === $d)
                ? self::ZONE_SAME_CITY
                : self::ZONE_SAME_PROVINCE;
        }

        $originIsland = $this->provinces[$originProvince] ?? null;
        $destIsland = $this->provinces[$destProvince] ?? null;

        return ($originIsland !== null && $originIsland === $destIsland)
            ? self::ZONE_SAME_ISLAND
            : self::ZONE_INTER_ISLAND;
    }

    /**
     * @return array{zone:string, weight_gram:int, billable_kg:int, base_fee:int, weight_fee:int, zone_fee:int, cost:int}
     */
    public function quote(
        int $weightGram,
        ?string $originProvince,
        ?string $originCity,
        ?string $destProvince,
        ?string $destCity,
    ): array {
        $zone = $this->zone($originProvince, $originCity, $destProvince, $destCity);
        $kg = $this->billableKg($weightGram);

        $base = (int) $this->config['base_fee'];
        $weightFee = $kg * (int) $this->config['per_kg'];
        $zoneFee = (int) ($this->config['zones'][$zone] ?? 0);

        return [
            'zone' => $zone,
            'weight_gram' => $weightGram,
            'billable_kg' => $kg,
            'base_fee' => $base,
            'weight_fee' => $weightFee,
            'zone_fee' => $zoneFee,
            'cost' => $base + $weightFee + $zoneFee,
        ];
    }

    /** Nama zona untuk ditampilkan ke pengguna. */
    public static function zoneLabel(string $zone): string
    {
        return match ($zone) {
            self::ZONE_SAME_CITY => 'Satu kota',
            self::ZONE_SAME_PROVINCE => 'Satu provinsi',
            self::ZONE_SAME_ISLAND => 'Satu pulau',
            self::ZONE_INTER_ISLAND => 'Antar pulau',
            default => $zone,
        };
    }

    /** Mencocokkan nama provinsi tanpa peduli huruf besar/kecil; null bila tidak dikenal. */
    private function normalizeProvince(?string $name): ?string
    {
        $name = trim((string) $name);

        if ($name === '') {
            return null;
        }

        foreach (array_keys($this->provinces) as $province) {
            if (mb_strtolower($province) === mb_strtolower($name)) {
                return $province;
            }
        }

        return null;
    }

    /** "Kota Medan", "Kab. Deli Serdang" -> "medan", "deli serdang". */
    private function normalizeCity(?string $name): string
    {
        $name = mb_strtolower(trim((string) $name));
        $name = preg_replace('/^(kota administrasi|kota adm\.?|kota|kabupaten|kab\.?)\s+/u', '', $name);

        return trim((string) preg_replace('/\s+/u', ' ', $name));
    }
}
