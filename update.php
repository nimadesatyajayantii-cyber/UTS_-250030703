<?php
require_once 'classes/Mahasiswa.php';
require_once 'classes/Jurusan.php';

$mhs = new Mahasiswa();
$jur = new Jurusan();

$nim = $_GET['nim'];
$data = $mhs->getByNim($nim);

if(!$data){
    die("data ga ketemu");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $mhs->nama = $_POST['nama'];
    $mhs->kode_jurusan = $_POST['kode_jurusan'];
    $mhs->gender = $_POST['gender'];
    $mhs->tempat = $_POST['tempat'];
    $mhs->tanggal_lahir = $_POST['tanggal_lahir'];
    $mhs->alamat = $_POST['alamat'];
    $mhs->email = $_POST['email'];
    $mhs->no_hp = $_POST['no_hp'];

    $mhs->update($nim);
    header("Location: index.php");
    exit;
}

$list_jurusan = $jur->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST">
    <label>NIM</label>
    <input type="text" value="<?= $data['nim'] ?>" disabled>

    <label>Nama</label>
    <input type="text" name="nama" value="<?= $data['nama'] ?>" required>

    <label>Jurusan</label>
    <select name="kode_jurusan">
        <?php foreach($list_jurusan as $j){ ?>
            <option value="<?= $j['kode_jurusan'] ?>" <?= $j['kode_jurusan']==$data['kode_jurusan'] ? 'selected' : '' ?>>
                <?= $j['nama_jurusan'] ?>
            </option>
        <?php } ?>
    </select>

    <label>Gender</label>
    <select name="gender">
        <option value="L" <?= $data['gender']=='L' ? 'selected' : '' ?>>Laki-laki</option>
        <option value="P" <?= $data['gender']=='P' ? 'selected' : '' ?>>Perempuan</option>
    </select>

    <label>Tempat Lahir</label>
    <input type="text" name="tempat" value="<?= $data['tempat'] ?>">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir'] ?>">

    <label>Alamat</label>
    <textarea name="alamat"><?= $data['alamat'] ?></textarea>

    <label>Email</label>
    <input type="email" name="email" value="<?= $data['email'] ?>">

    <label>No HP</label>
    <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>">

    <button type="submit">Update</button>
</form>

<br>
<a href="index.php">&laquo; kembali</a>

</body>
</html>
