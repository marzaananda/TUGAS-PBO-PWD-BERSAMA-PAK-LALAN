<?php

class MenuMakanan {
    public string $nama;
    public string $kategori;
    public int $harga;

    public function __construct(string $nama, string $kategori, int $harga) {
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->harga = $harga;
    }

    public function getInfo(): string {
        $hargaFormat = number_format($this->harga, 0, ',', '.');
        return "{$this->nama} ({$this->kategori}) - Rp {$hargaFormat}";
    }
}