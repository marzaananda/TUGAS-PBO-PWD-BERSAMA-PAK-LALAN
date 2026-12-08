<?php
// 1. Class MenuMakanan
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

// 2. Class Pesanan
class Pesanan {
    /** @var MenuMakanan[] */
    private array $daftarMakanan = [];

    public function tambahMakanan(MenuMakanan $makanan): void {
        $this->daftarMakanan[] = $makanan;
    }

    public function hitungTotal(): int {
        $total = 0;
        foreach ($this->daftarMakanan as $makanan) {
            $total += $makanan->harga;
        }
        return $total;
    }

    public function tampilkanPesanan(): void {
        if (empty($this->daftarMakanan)) {
            echo "<p style='color: red;'>Belum ada makanan yang dipilih.</p>";
            return;
        }

        echo "<h3>Ringkasan Pesanan Anda:</h3>";
        echo "<ul>";
        foreach ($this->daftarMakanan as $makanan) {
            echo "<li>" . htmlspecialchars($makanan->getInfo()) . "</li>";
        }
        echo "</ul>";

        $totalFormat = number_format($this->hitungTotal(), 0, ',', '.');
        echo "<p><strong>Total Harga: Rp {$totalFormat}</strong></p>";
    }
}

// Daftar menu makanan yang tersedia (Array objek MenuMakanan)
$daftarMenu = [
    new MenuMakanan("Nasi Goreng Spesial", "Makanan Berat", 15000),
    new MenuMakanan("Mie Ayam Bakso", "Makanan Berat", 12000),
    new MenuMakanan("Soto Ayam", "Makanan Berat", 13000),
    new MenuMakanan("Es Teh Manis", "Minuman", 4000),
    new MenuMakanan("Jus Alpukat", "Minuman", 10000),
    new MenuMakanan("Gorengan (3 pcs)", "Camilan", 5000)
];

// Proses saat form disubmit
$pesanan = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pesanan = new Pesanan();

    if (!empty($_POST['menu_dipilih']) && is_array($_POST['menu_dipilih'])) {
        foreach ($_POST['menu_dipilih'] as $index) {
            // Pastikan index valid di dalam array $daftarMenu
            if (isset($daftarMenu[$index])) {
                $pesanan->tambahMakanan($daftarMenu[$index]);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Makanan Kantin</title>
</head>
<body>

    <h2>Form Pemesanan Kantin</h2>

    <form method="POST" action="">
        <p><strong>Pilih Menu Makanan:</strong></p>

        <?php foreach ($daftarMenu as $index => $menu): ?>
            <div class="menu-item">
                <label>
                    <input type="checkbox" name="menu_dipilih[]" value="<?= $index ?>">
                    <?= htmlspecialchars($menu->getInfo()) ?>
                </label>
            </div>
        <?php endforeach; ?>

        <button type="submit">Pesan Sekarang</button>
    </form>

    <?php if ($pesanan !== null): ?>
        <div class="hasil">
            <?php $pesanan->tampilkanPesanan(); ?>
        </div>
    <?php endif; ?>

</body>
</html>