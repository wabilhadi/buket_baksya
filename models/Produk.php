<?php

require_once 'BaseModel.php';

class Produk extends BaseModel {
  
    public $id;
    public $nama;
    public $deskripsi;
    public $kategori;
    public $harga;
    public $stok;
    public $gambar;
    public $status;
    public $created_at;

    public function __construct($db) {
        parent::__construct($db);
    }

    // Method "save()" yang cerdas (Polymorphism)
    public function save() {
        if (!empty($this->id)) {
            // Jika ID ada, lakukan UPDATE
            $query = "UPDATE produk SET nama=?, deskripsi=?, kategori=?, harga=?, stok=?, gambar=? WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sssiisi", $this->nama, $this->deskripsi, $this->kategori, $this->harga, $this->stok, $this->gambar, $this->id);
        } else {
            // Jika ID kosong, lakukan INSERT
            $query = "INSERT INTO produk (nama, deskripsi, kategori, harga, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("sssiis", $this->nama, $this->deskripsi, $this->kategori, $this->harga, $this->stok, $this->gambar);
        }
        return $stmt->execute();
    }

    // Method findById() sekarang mengisi properti object dan return true/false
    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result) {
            // Isi semua properti object ini dengan data dari database
            foreach ($result as $key => $value) {
                if (property_exists($this, $key)) {
                    $this->$key = $value;
                }
            }
            return true;
        }
        return false;
    }

    // Method findAll() sekarang non-static (biasa) agar konsisten
    public function findAll($params = []) {
        $query = "SELECT * FROM produk";
        $conditions = ["status = 'tersedia'"];
        $bind_types = '';
        $bind_values = [];
        if (!empty($params['keyword'])) {
            $keyword = '%' . $params['keyword'] . '%';
            $conditions[] = "(nama LIKE ? OR deskripsi LIKE ?)";
            $bind_types .= 'ss';
            array_push($bind_values, $keyword, $keyword);
        }
        if (!empty($params['kategori'])) {
            $conditions[] = "kategori = ?";
            $bind_types .= 's';
            array_push($bind_values, $params['kategori']);
        }
        $query .= " WHERE " . implode(" AND ", $conditions);

        $sort_option = $params['sort'] ?? 'terbaru';
        switch ($sort_option) {
            case 'harga_asc': $query .= " ORDER BY harga ASC"; break;
            case 'harga_desc': $query .= " ORDER BY harga DESC"; break;
            case 'nama_asc': $query .= " ORDER BY nama ASC"; break;
            default: $query .= " ORDER BY created_at DESC"; break;
        }
        $stmt = $this->conn->prepare($query);
        if (!empty($bind_values)) {
            $stmt->bind_param($bind_types, ...$bind_values);
        }
        $stmt->execute();
        return $stmt->get_result();
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE produk SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    public function findAllForAdmin() {
        return $this->conn->query("SELECT * FROM produk ORDER BY created_at DESC");
    }

    public function deletePermanen($id) {
        $check_stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM detail_pesanan WHERE produk_id = ?");
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $result = $check_stmt->get_result()->fetch_assoc();

        if ($result['total'] > 0) {
            return false; 
        }

        $stmt = $this->conn->prepare("DELETE FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
