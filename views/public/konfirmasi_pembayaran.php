<?php 
// FILE: views/public/konfirmasi_pembayaran.php (View - Baru)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4><i class="bi bi-file-earmark-check-fill"></i> Konfirmasi Pembayaran</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                    <a href="user_dashboard.php" class="btn btn-primary">Lihat Riwayat Pesanan</a>
                <?php else: ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="pesanan_id" class="form-label">Nomor Pesanan</label>
                            <input type="text" class="form-control" id="pesanan_id" name="pesanan_id" value="<?= htmlspecialchars($order_id) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="bank_tujuan" class="form-label">Transfer ke Bank</label>
                            <select class="form-select" name="bank_tujuan" id="bank_tujuan" required>
                                <option value="">- Pilih Bank -</option>
                                <option value="BCA">BCA</option>
                                <option value="Mandiri">Mandiri</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nama_pengirim" class="form-label">Nama Pemilik Rekening Pengirim</label>
                            <input type="text" class="form-control" id="nama_pengirim" name="nama_pengirim" required>
                        </div>
                        <div class="mb-3">
                            <label for="bukti_pembayaran" class="form-label">Upload Bukti Pembayaran</label>
                            <input class="form-control" type="file" id="bukti_pembayaran" name="bukti_pembayaran" required>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary">Kirim Konfirmasi</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>