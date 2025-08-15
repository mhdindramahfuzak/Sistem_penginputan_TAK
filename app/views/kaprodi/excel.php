<?php
header("Content-type:application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data-Prestasi-Teknik-Informatika.xls");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h3>Data Prestasi Prodi Teknik Informatika</h3>

    <table border="1">
        <thead>
            <tr align="center">
                <th>No</th>
                <th>Nim</th>
                <th>Nama</th>
                <th>Nama Prestasi</th>
                <th>Penyelenggara Perlombaan</th>
                <th>Tingkatan Perlombaan</th>
                <th>Pencapaian Perlombaan</th>
                <th>Kategori Prestasi</th>
                <th>Generasi Mahasiswa</th>
                <th>Program Studi</th>
                <th>Tanggal Perlombaan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($data["data"] as $pres) :
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $pres["nim"]; ?></td>
                    <td><?= $pres["nama_lengkap"]; ?></td>
                    <td><?= $pres["nama_prestasi"];?></td>
                    <td><?= $pres["penyelenggara"];?></td>
                    <td><?= $pres["tingkat"];?></td>
                    <td><?= $pres["juara"];?></td>
                    <td><?= $pres["kategori"] ?></td>
                    <td>Generasi <?= $pres["angkatan"];?></td>
                    <td><?= $pres["prodi"]; ?></td>
                    <td><?= $pres["tanggal"];?></td>
                </tr>
            <?php
            endforeach;
            ?>
        </tbody>
    </table>
</body>

</html>