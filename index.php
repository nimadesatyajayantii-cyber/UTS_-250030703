<?php
require_once 'mahasiswa.php';

$mhs = new mahasiswa();
$data = $mhs->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data mahasiswa</h2>
<a href="tambah.php" class="btn btn-tambah">+ Tambah mahasiswa</a>

<table>
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Gender</th>
        <th>Tempat, Tgl Lahir</th>
        <th>Email</th>
        <th>No HP</th>
        <th>Aksi</th>
    </tr>

    <?php foreach($data as $row){ ?>
    <tr>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['nama_jurusan'] ?? '-' ?></td>
        <td><?= $row['gender'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
        <td><?= $row['tempat'] . ', ' . $row['tanggal_lahir'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['no_hp'] ?></td>
        <td>
            <a href="edit.php?nim=<?= $row['nim'] ?>" class="btn btn-edit">Edit</a>
            <a href="hapus.php?nim=<?= $row['nim'] ?>" class="btn btn-hapus" onclick="return confirm('yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

