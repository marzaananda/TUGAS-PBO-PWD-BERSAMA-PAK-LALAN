<?php
include "data.php";

function cekStatus($nilai) {
    if ($nilai < 50) {
        return "Tidak Lulus";
    } else {
        return "Lulus";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Nilai Mahasiswa</title>
</head>

<body>
    <ol>
        <?php
        for ($i = 1; $i < $buah; $i++) {
            if (($i % 3 == 0) && ($i % 5 == 0)) {
                echo "<li>" . $i . "</li>";
            }
        }
        ?>
    </ol>

    <br>
    <h3>Daftar Nilai Mahasiswa</h3>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>NO</th>
                <th>NPM</th>
                <th>NAMA MAHASISWA</th>
                <th>NILAI</th>
                <th>KETERANGAN</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($mahasiswa as $mhs) {
                $keterangan = cekStatus($mhs["nilai"]);
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($mhs["npm"]) . "</td>";
                echo "<td>" . htmlspecialchars($mhs["nama"]) . "</td>";
                echo "<td>" . htmlspecialchars($mhs["nilai"]) . "</td>";
                echo "<td>" . htmlspecialchars($keterangan) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>