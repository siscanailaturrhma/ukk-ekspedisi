<?php

use App\Services\OngkirService;

beforeEach(function () {
    $this->svc = new OngkirService();
});

it('membulatkan berat ke atas per kg', function () {
    expect($this->svc->hitung(1.2, 12000, 'REGULER')['berat_ditagih'])->toBe(2);
    expect($this->svc->hitung(2.01, 8000, 'REGULER')['berat_ditagih'])->toBe(3);
    expect($this->svc->hitung(2.0, 8000, 'REGULER')['berat_ditagih'])->toBe(2);
});

it('memakai minimum 1 kg', function () {
    expect($this->svc->hitung(0.3, 8000, 'REGULER')['ongkir'])->toBe(8000);
    expect($this->svc->hitung(null, 8000, 'REGULER')['berat_ditagih'])->toBe(1);
});

it('menghitung ongkir reguler dari zona dan berat', function () {
    expect($this->svc->hitung(1.2, 12000, 'REGULER')['ongkir'])->toBe(24000); // Zona 2, 2 kg
    expect($this->svc->hitung(3, 20000, 'REGULER')['ongkir'])->toBe(60000);   // Zona 3, 3 kg
});

it('menambah 50 persen untuk Express', function () {
    expect($this->svc->hitung(1.2, 12000, 'EXPRESS')['ongkir'])->toBe(36000);
    expect($this->svc->hitung(2, 20000, 'EXPRESS')['ongkir'])->toBe(60000);
});

it('menyimpan tarif per kg sebagai snapshot', function () {
    expect($this->svc->hitung(1, 8000, 'REGULER')['tarif_per_kg_snapshot'])->toBe(8000);
});

it('menolak berat nol atau layanan tidak dikenal', function () {
    expect(fn () => $this->svc->hitung(0, 8000, 'REGULER'))->toThrow(InvalidArgumentException::class);
    expect(fn () => $this->svc->hitung(1, 8000, 'KILAT'))->toThrow(InvalidArgumentException::class);
});

it('menghitung biaya COD 2 persen dengan minimum Rp2.000', function () {
    expect($this->svc->biayaCod(50000))->toBe(2000);   // 2% = 1.000 -> minimum 2.000
    expect($this->svc->biayaCod(200000))->toBe(4000);  // 2% = 4.000
    expect($this->svc->biayaCod(0))->toBe(0);
});
