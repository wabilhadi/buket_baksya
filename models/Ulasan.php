<?php

require_once 'BaseModel.php';

class Ulasan extends BaseModel {

    public function __construct($db) {
        parent::__construct($db);
    }

    public function create($pesanan_id, $produk_id, $user_id, $rating, $komentar) {
        $stmt_check = $this->conn->prepare("SELECT id FROM ulasan WHERE user_id = ? AND produk_id = ? AND pesanan_id = ?");
        $stmt_check->bind_param("iii", $user_id, $produk_id, $pesanan_id);
        $stmt_check->execute();
        $stmt_check->store_result();
        
        if ($stmt_check->num_rows > 0) {
            $stmt = $this->conn->prepare("UPDATE ulasan SET rating = ?, komentar = ? WHERE user_id = ? AND produk_id = ? AND pesanan_id = ?");
            $stmt->bind_param("isiii", $rating, $komentar, $user_id, $produk_id, $pesanan_id);
        } else {
            $stmt = $this->conn->prepare("INSERT INTO ulasan (pesanan_id, produk_id, user_id, rating, komentar) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iiiis", $pesanan_id, $produk_id, $user_id, $rating, $komentar);
        }
        return $stmt->execute();
    }

    public function findByProdukId($produk_id) {
        $query = "SELECT u.*, us.nama as nama_user FROM ulasan u JOIN users us ON u.user_id = us.id WHERE u.produk_id = ? ORDER BY u.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $produk_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getReviewedProdukIds($pesanan_id, $user_id) {
        $ids = [];
        $stmt = $this->conn->prepare("SELECT produk_id FROM ulasan WHERE pesanan_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $pesanan_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $ids[] = $row['produk_id'];
        }
        return $ids;
    }
}
