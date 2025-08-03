<?php
require_once 'BaseModel.php';

class Pesanan extends BaseModel {

    public function __construct($db) {
        parent::__construct($db);
    }

    public function create($user_id, $data_pengiriman, $keranjang_detail, $total_harga) {
        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare("INSERT INTO pesanan (user_id, nama_penerima, alamat_pengiriman, telepon_penerima, total_harga, status) VALUES (?, ?, ?, ?, ?, 'menunggu_pembayaran')");
            $stmt->bind_param("isssi", $user_id, $data_pengiriman['nama'], $data_pengiriman['alamat'], $data_pengiriman['telepon'], $total_harga);
            $stmt->execute();
            $pesanan_id = $stmt->insert_id;

            $stmt_detail = $this->conn->prepare("INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga_saat_pesan) VALUES (?, ?, ?, ?)");
            foreach ($keranjang_detail as $item) {
                $stmt_detail->bind_param("iiii", $pesanan_id, $item['id'], $item['jumlah'], $item['harga']);
                $stmt_detail->execute();
                $this->conn->query("UPDATE produk SET stok = stok - {$item['jumlah']} WHERE id = {$item['id']}");
            }
            
            $this->conn->commit();
            return $pesanan_id;
        } catch (Exception $e) {
            $this->conn->rollback();
            error_log($e->getMessage());
            return false;
        }
    }

    public function findAll() {
        $query = "SELECT p.*, u.nama as nama_pelanggan FROM pesanan p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC";
        return $this->conn->query($query);
    }

    public function findByIdWithDetails($pesanan_id) {
        $data = [];
        $stmt_pesanan = $this->conn->prepare("SELECT p.*, u.nama as nama_pelanggan, u.email as email_pelanggan FROM pesanan p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
        $stmt_pesanan->bind_param("i", $pesanan_id);
        $stmt_pesanan->execute();
        $data['pesanan'] = $stmt_pesanan->get_result()->fetch_assoc();
        if (!$data['pesanan']) return null;
        $stmt_detail = $this->conn->prepare("SELECT d.*, pr.nama as nama_produk FROM detail_pesanan d JOIN produk pr ON d.produk_id = pr.id WHERE d.pesanan_id = ?");
        $stmt_detail->bind_param("i", $pesanan_id);
        $stmt_detail->execute();
        $data['items'] = $stmt_detail->get_result()->fetch_all(MYSQLI_ASSOC);
        return $data;
    }

    public function updateStatus($pesanan_id, $status) {
        $stmt = $this->conn->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $pesanan_id);
        return $stmt->execute();
    }
    
    public function findByUserId($user_id) {
        $query = "SELECT p.*, (SELECT pr.nama FROM detail_pesanan dp JOIN produk pr ON dp.produk_id = pr.id WHERE dp.pesanan_id = p.id ORDER BY dp.id ASC LIMIT 1) as nama_produk_pertama, (SELECT COUNT(*) FROM detail_pesanan dp WHERE dp.pesanan_id = p.id) as jumlah_item FROM pesanan p WHERE p.user_id = ? ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function konfirmasiPembayaran($pesanan_id, $bank, $nama, $bukti) {
        $stmt = $this->conn->prepare("UPDATE pesanan SET bank_tujuan=?, nama_pengirim=?, bukti_pembayaran=?, tgl_konfirmasi=NOW(), status='diproses' WHERE id = ?");
        $stmt->bind_param("sssi", $bank, $nama, $bukti, $pesanan_id);
        return $stmt->execute();
    }
    
    public function countByStatusForUser($user_id, $status) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM pesanan WHERE user_id = ? AND status = ?");
        $stmt->bind_param("is", $user_id, $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
