<?php
require_once 'classes/Mahasiswa.php';
require_once 'classes/Jurusan.php';

$jur = new Jurusan();
$list_jurusan = $jur->getAll();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $mhs = new Mahasiswa();
    $mhs->nim = $_POST['nim'];
    $mhs->nama = $_POST['nama'];
    $mhs->kode_jurusan = $_POST['kode_jurusan'];
    $mhs->gender = $_POST['gender'];
    $mhs->tempat = $_POST['tempat'];
    $mhs->tanggal_lahir = $_POST['tanggal_lahir'];
    $mhs->alamat = $_POST['alamat'];
    $mhs->email = $_POST['email'];
    $mhs->no_hp = $_POST['no_hp'];

    if($mhs->simpan()){
        header("Location: index.php");
        exit;
    }else{
        $pesan = "gagal simpan, nim mungkin udah dipake";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<?php if(isset($pesan)) echo "<p style='color:red'>$pesan</p>"; ?>

<form method="POST">
    <label>NIM</label>
    <input type="text" name="nim" required>

    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>Jurusan</label>
    <select name="kode_jurusan" required>
        <option value="">-- pilih jurusan --</option>
        <?php foreach($list_jurusan as $j){ ?>
            <option value="<?= $j['kode_jurusan'] ?>"><?= $j['nama_jurusan'] ?></option>
        <?php } ?>
    </select>

    <label>Gender</label>
    <select name="gender">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>

    <label>Tempat Lahir</label>
    <input type="text" name="tempat">

    <label>Tanggal Lahir</label>
    <input type="date" name="tanggal_lahir">

    <label>Alamat</label>
    <textarea name="alamat"></textarea>

    <label>Email</label>
    <input type="email" name="email">

    <label>No HP</label>
    <input type="text" name="no_hp">

    <button type="submit">Simpan</button>
</form>

<br>
<a href="index.php">&laquo; kembali</a>

</body>
</html>
