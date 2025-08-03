<?php 
// FILE: views/admin/dashboard.php (View - Update dengan Link Laporan)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Dashboard Panel Kontrol</h1>
    <a href="form_produk.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
</div>

<div class="row">
    <!-- Card Pesanan Baru -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card text-white bg-primary shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-uppercase">Pesanan Baru</div>
                        <div class="fs-1 fw-bold"><?= $stats['pesanan_baru'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-inbox-fill fs-1 opacity-50"></i>
                </div>
                <a href="kelola_pesanan.php" class="text-white stretched-link small">Lihat Detail</a>
            </div>
        </div>
    </div>
    
    <!-- Card Total Produk -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card text-white bg-success shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-uppercase">Total Produk</div>
                        <div class="fs-1 fw-bold"><?= $stats['total_produk'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-box-seam fs-1 opacity-50"></i>
                </div>
                 <a href="kelola_produk.php" class="text-white stretched-link small">Kelola Produk</a>
            </div>
        </div>
    </div>

    <!-- KARTU PENDAPATAN SEKARANG BISA DIKLIK -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card text-white bg-info shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-uppercase">Pendapatan</div>
                        <div class="fs-3 fw-bold">Rp <?= number_format($stats['total_pendapatan'] ?? 0) ?></div>
                    </div>
                    <i class="bi bi-graph-up-arrow fs-1 opacity-50"></i>
                </div>
                <!-- Link baru ditambahkan di sini -->
                <a href="laporan_pendapatan.php" class="text-white stretched-link small">Lihat Laporan Detail</a>
            </div>
        </div>
    </div>

    <!-- Card Total Pelanggan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card text-white bg-warning shadow h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="text-uppercase">Total Pelanggan</div>
                        <div class="fs-1 fw-bold"><?= $stats['total_pelanggan'] ?? 0 ?></div>
                    </div>
                    <i class="bi bi-people-fill fs-1 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
include __DIR__ . '/../templates/footer.php'; 
?>