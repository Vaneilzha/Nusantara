<?php
// webreebok/model/Kategori.php

require_once __DIR__ . '/../config/Database.php';

class Kategori {
    private $db;

    public function __construct() {
        $this->db = (new Database())->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM tb_kategori ORDER BY kategori_id DESC";
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function store($nama, $deskripsi) {
        $query = "INSERT INTO tb_kategori (nama_kategori, deskripsi) VALUES (?, ?)";
        $stmt = $this->db->prepare($query);
    return $stmt->execute([$nama, $deskripsi]);
}



    public function delete($id) {
        $query = "DELETE FROM tb_kategori WHERE kategori_id = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>