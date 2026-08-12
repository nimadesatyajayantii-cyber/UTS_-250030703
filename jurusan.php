<?php
require_once __DIR__ . '/../config/Database.php';

class Jurusan {
    private $conn;

    public function __construct(){
        $db = new Database();
        $this->conn = $db->conn;
    }

    // ambil semua data jurusan, dipake buat isi dropdown di form mahasiswa
    public function getAll(){
        $stmt = $this->conn->query("SELECT * FROM jurusan ORDER BY kode_jurusan");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByKode($kode){
        $stmt = $this->conn->prepare("SELECT * FROM jurusan WHERE kode_jurusan = :kode");
        $stmt->bindParam(':kode', $kode);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tambah($kode, $nama){
        $stmt = $this->conn->prepare("INSERT INTO jurusan (kode_jurusan, nama_jurusan) VALUES (:kode, :nama)");
        $stmt->bindParam(':kode', $kode);
        $stmt->bindParam(':nama', $nama);
        return $stmt->execute();
    }
}
?>
