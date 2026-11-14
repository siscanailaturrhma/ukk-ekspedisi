<?php

use App\Services\TeleponService;

beforeEach(function () {
    $this->svc = new TeleponService();
});

it('menyeragamkan format +62, 62, dan 08', function () {
    expect($this->svc->normalisasi('+6281234567890'))->toBe('081234567890');
    expect($this->svc->normalisasi('6281234567890'))->toBe('081234567890');
    expect($this->svc->normalisasi('081234567890'))->toBe('081234567890');
});

it('membuang spasi dan tanda hubung', function () {
    expect($this->svc->normalisasi('0812-3456-7890'))->toBe('081234567890');
    expect($this->svc->normalisasi('+62 812 3456 7890'))->toBe('081234567890');
});

it('menambah 0 pada nomor yang nol depannya hilang', function () {
    expect($this->svc->normalisasi('81234567890'))->toBe('081234567890');
});

it('menolak nomor yang mengandung huruf', function () {
    expect(fn () => $this->svc->normalisasi('0812abc7890'))
        ->toThrow(InvalidArgumentException::class, 'huruf');
});

it('menolak nomor kurang dari 10 digit', function () {
    expect(fn () => $this->svc->normalisasi('08123456'))
        ->toThrow(InvalidArgumentException::class, 'minimal 10');
    expect(fn () => $this->svc->normalisasi('812345678'))
        ->toThrow(InvalidArgumentException::class, 'minimal 10');
});

it('menolak nomor kosong, terlalu panjang, atau awalan salah', function () {
    expect(fn () => $this->svc->normalisasi(''))->toThrow(InvalidArgumentException::class);
    expect(fn () => $this->svc->normalisasi('08123456789012345'))->toThrow(InvalidArgumentException::class, 'maksimal 13');
    expect(fn () => $this->svc->normalisasi('9123456789012'))->toThrow(InvalidArgumentException::class);
});

it('menerima telepon rumah berawalan 0', function () {
    expect($this->svc->normalisasi('021-5551234'))->toBe('0215551234');
});

it('valid() mengembalikan true atau false', function () {
    expect($this->svc->valid('081234567890'))->toBeTrue();
    expect($this->svc->valid('abc'))->toBeFalse();
});

it('menyamarkan nomor di server', function () {
    expect($this->svc->samarkan('081234567890'))->toBe('0812345*****');
});