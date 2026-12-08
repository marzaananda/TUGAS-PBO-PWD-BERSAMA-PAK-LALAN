<?php

require_once "MenuMakanan.php";
require_once "Pesanan.php";
require_once "data_menu.php";

$pesanan = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pesanan = new Pesanan();

    if (!empty($_POST['menu_dipilih']) && is_array($_POST['menu_dipilih'])) {
        foreach ($_POST['menu_dipilih'] as $index) {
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