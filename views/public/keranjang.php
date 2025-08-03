<?php include __DIR__ . '/../templates/header.php'; ?>

<h1 class="mb-4">Keranjang Belanja Anda</h1>

<?php if (empty($keranjang_detail)): ?>
    <div class="alert alert-info text-center">
        <i class="bi bi-cart-x fs-1"></i>
        <h4 class="alert-heading mt-2">Keranjang Anda Kosong!</h4>
        <p>Silakan jelajahi katalog kami untuk menemukan buket yang Anda sukai.</p>
        <a href="index.php" class="btn btn-primary">Mulai Belanja</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th scope="col" colspan="2">Produk</th>
                    <th scope="col" class="text-center">Harga</th>
                    <th scope="col" class="text-center">Jumlah</th>
                    <th scope="col" class="text-end">Subtotal</th>
                    <th scope="col" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($keranjang_detail as $item): ?>
                <tr>
                    <td style="width: 100px;">
                        <img src="uploads/<?= htmlspecialchars($item['gambar']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($item['nama']) ?>">
                    </td>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td class="text-center">Rp <?= number_format($item['harga']) ?></td>
                    <td style="width: 150px;">
                        <form action="keranjang.php" method="post" class="d-flex justify-content-center">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="produk_id" value="<?= $item['id'] ?>">
                            <input type="number" name="jumlah" class="form-control form-control-sm text-center" value="<?= $item['jumlah'] ?>" min="1">
                            <button type="submit" class="btn btn-sm btn-outline-secondary ms-2"><i class="bi bi-arrow-repeat"></i></button>
                        </form>
                    </td>
                    <td class="text-end fw-bold">Rp <?= number_format($item['subtotal']) ?></td>
                    <td class="text-center">
                        <a href="keranjang.php?action=hapus&id=<?= $item['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus item ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="row mt-4 justify-content-end">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Belanja</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total
                            <span class="fw-bold fs-4">Rp <?= number_format($total_harga_keranjang) ?></span>
                        </li>
                    </ul>
                    
                    <div class="d-grid gap-2 mt-3">
                        <a href="checkout.php" class="btn btn-success btn-lg">Lanjutkan ke Checkout</a>
                        <a href="keranjang.php?action=kosongkan" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin mengosongkan keranjang?')">Kosongkan Keranjang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>