<?php
require_once __DIR__ .  '/Database.php';

class Mahasiswa {
    private $conn;

    
    public $nim;
    public $nama;
    public $kode_jurusan;
    public $gender;
    public $tempat;
    public $tanggal_lahir;
    public $alamat;
    public $email;
    public $no_hp;

    public function __construct(){
        $db = new Database();
        $this->conn = $db->conn;
    }

    public function getAll(){
        $sql = "SELECT m.*, j.nama_jurusan FROM mahasiswa m
                LEFT JOIN jurusan j ON m.kode_jurusan = j.kode_jurusan
                ORDER BY m.nim";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByNim($nim){
        $stmt = $this->conn->prepare("SELECT * FROM mahasiswa WHERE nim = :nim");
        $stmt->bindParam(':nim', $nim);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function simpan(){
        $sql = "INSERT INTO mahasiswa (nim, nama, kode_jurusan, gender, tempat, tanggal_lahir, alamat, email, no_hp)
                VALUES (:nim, :nama, :kode_jurusan, :gender, :tempat, :tanggal_lahir, :alamat, :email, :no_hp)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nim', $this->nim);
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':kode_jurusan', $this->kode_jurusan);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':tempat', $this->tempat);
        $stmt->bindParam(':tanggal_lahir', $this->tanggal_lahir);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':no_hp', $this->no_hp);
        return $stmt->execute();
    }

    public function update($nim){
        $sql = "UPDATE mahasiswa SET nama=:nama, kode_jurusan=:kode_jurusan, gender=:gender,
                tempat=:tempat, tanggal_lahir=:tanggal_lahir, alamat=:alamat, email=:email, no_hp=:no_hp
                WHERE nim=:nim";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nim', $nim);
        $stmt->bindParam(':nama', $this->nama);
        $stmt->bindParam(':kode_jurusan', $this->kode_jurusan);
        $stmt->bindParam(':gender', $this->gender);
        $stmt->bindParam(':tempat', $this->tempat);
        $stmt->bindParam(':tanggal_lahir', $this->tanggal_lahir);
        $stmt->bindParam(':alamat', $this->alamat);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':no_hp', $this->no_hp);
        return $stmt->execute();
    }

    public function hapus($nim){
        $stmt = $this->conn->prepare("DELETE FROM mahasiswa WHERE nim = :nim");
        $stmt->bindParam(':nim', $nim);
        return $stmt->execute();
    }
}
?>
