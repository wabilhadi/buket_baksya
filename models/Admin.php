<?php

require_once 'BaseModel.php';

class Admin extends BaseModel {

    public function __construct($db) {
        parent::__construct($db);
    }

    public function getDashboardStats() {
        $stats = [];
        $stats['total_produk'] = $this->conn->query("SELECT COUNT(*) as total FROM produk")->fetch_assoc()['total'];
        $stats['total_pelanggan'] = $this->conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'pelanggan'")->fetch_assoc()['total'];
        $stats['pesanan_baru'] = $this->conn->query("SELECT COUNT(*) as total FROM pesanan WHERE status IN ('menunggu_pembayaran', 'diproses')")->fetch_assoc()['total'];
        $result_pendapatan = $this->conn->query("SELECT SUM(total_harga) as total FROM pesanan WHERE status = 'selesai'")->fetch_assoc()['total'];
        $stats['total_pendapatan'] = $result_pendapatan ?? 0;
        return $stats;
    }

    public function getLaporanPenjualanDetail() {
        $query = "
            SELECT 
                p.nama as nama_produk,
                dp.jumlah,
                dp.harga_saat_pesan,
                ps.created_at as tanggal_pesan
            FROM 
                detail_pesanan dp
            JOIN 
                produk p ON dp.produk_id = p.id
            JOIN 
                pesanan ps ON dp.pesanan_id = ps.id
            WHERE 
                ps.status = 'selesai'
            ORDER BY 
                ps.created_at DESC
        ";
        
        return $this->conn->query($query);
    }
}