<?php 
// FILE: views/user/detail_pesanan.php (View - Baru)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Detail Pesanan #<?= htmlspecialchars($data['pesanan']['id']) ?></h1>
    <a href="user_dashboard.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4>Item yang Dipesan</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($data['items'] as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="my-0"><?= htmlspecialchars($item['nama_produk']) ?></h6>
                            <small class="text-muted"><?= $item['jumlah'] ?> x Rp <?= number_format($item['harga_saat_pesan']) ?></small>
                        </div>
                        <span class="text-muted">Rp <?= number_format($item['jumlah'] * $item['harga_saat_pesan']) ?></span>
                    </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <span class="fw-bold">Total</span>
                        <strong>Rp <?= number_format($data['pesanan']['total_harga']) ?></strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4>Info Pengiriman & Status</h4>
            </div>
            <div class="card-body">
                <strong>Status Pesanan:</strong>
                <p><span class="badge bg-primary fs-6"><?= ucwords(str_replace('_', ' ', $data['pesanan']['status'])) ?></span></p>
                <hr>
                <strong>Dikirim kepada:</strong>
                <p>
                    <?= htmlspecialchars($data['pesanan']['nama_penerima']) ?><br>
                    <?= nl2br(htmlspecialchars($data['pesanan']['alamat_pengiriman'])) ?><br>
                    Telp: <?= htmlspecialchars($data['pesanan']['telepon_penerima']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>