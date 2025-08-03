<?php 
// FILE: views/public/pesanan_sukses.php (View - Update)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="py-5 text-center">
    <i class="bi bi-patch-check-fill text-success" style="font-size: 5rem;"></i>
    <h1 class="display-5 mt-3">Pesanan Anda Diterima!</h1>
    <p class="lead">Segera selesaikan pembayaran agar pesanan Anda dapat kami proses.</p>
    <hr>
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="alert alert-info" role="alert">
                <h4 class="alert-heading">Instruksi Pembayaran</h4>
                <p>Nomor Pesanan Anda: <strong class="fs-4">#<?= htmlspecialchars($pesanan['id']) ?></strong></p>
                <p>Total yang harus dibayar:</p>
                <h3 class="fw-bold">Rp <?= number_format($pesanan['total_harga']) ?></h3>
                <hr>
                <p>Silakan transfer ke salah satu rekening berikut:</p>
                <ul class="list-unstyled">
                    <li><strong>BCA:</strong> 123-456-7890 a/n Buket Baksya</li>
                    <li><strong>Mandiri:</strong> 098-765-4321 a/n Buket Baksya</li>
                </ul>
                <hr>
                <p class="mb-0">Setelah melakukan pembayaran, mohon segera lakukan konfirmasi dengan menekan tombol di bawah ini.</p>
            </div>
            <div class="d-grid gap-2 mt-4">
                <a href="konfirmasi_pembayaran.php?order_id=<?= $pesanan['id'] ?>" class="btn btn-primary btn-lg">Konfirmasi Pembayaran Sekarang</a>
                <a href="index.php" class="btn btn-outline-secondary">Kembali ke Home</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>