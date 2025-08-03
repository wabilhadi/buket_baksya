<?php include __DIR__ . '/../templates/header.php'; ?>

<h1 class="mb-4">Checkout</h1>
<div class="row g-5">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4><i class="bi bi-geo-alt-fill"></i> Alamat Pengiriman</h4>
            </div>
            <div class="card-body">
                <form action="checkout.php" method="post">
                    <div class="mb-3">
                        <label for="nama_penerima" class="form-label">Nama Penerima</label>
                        <input type="text" class="form-control" id="nama_penerima" name="nama_penerima" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamat_pengiriman" class="form-label">Alamat Lengkap</label>
                        <textarea class="form-control" id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="telepon_penerima" class="form-label">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="telepon_penerima" name="telepon_penerima" required>
                    </div>
                    <hr class="my-4">
                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg" type="submit">Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">
                <h4><i class="bi bi-cart-check-fill"></i> Ringkasan Pesanan</h4>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php foreach ($keranjang_detail as $item): ?>
                        <li class="list-group-item d-flex justify-content-between lh-sm">
                            <div>
                                <h6 class="my-0"><?= htmlspecialchars($item['nama']) ?></h6>
                                <small class="text-muted">Jumlah: <?= $item['jumlah'] ?></small>
                            </div>
                            <span class="text-muted">Rp <?= number_format($item['harga'] * $item['jumlah']) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <span class="fw-bold">Total (IDR)</span>
                        <strong class="fs-5">Rp <?= number_format($total_harga_keranjang) ?></strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>