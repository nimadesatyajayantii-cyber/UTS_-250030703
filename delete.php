<?php
require_once 'classes/Mahasiswa.php';

$mhs = new Mahasiswa();

if(isset($_GET['nim'])){
    $mhs->hapus($_GET['nim']);
}

header("Location: index.php");
exit;
?>
