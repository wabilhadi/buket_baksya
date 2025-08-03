<?php 
// FILE: views/user/dashboard.php (Refactored)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h1>Dashboard Anda</h1>
        <!-- PERBAIKAN: Gunakan $user_model->nama -->
        <p class="lead text-muted">Selamat datang kembali, <?= htmlspecialchars($user_model->nama) ?>!</p>
    </div>
    <a href="index.php" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Pesan Lagi</a>
</div>
<hr>

<?php if ($pesanan_menunggu_pembayaran > 0): ?>
<div class="alert alert-warning d-flex align-items-center" role="alert">
  <i class="bi bi-exclamation-triangle-fill me-2"></i>
  <div>
    Anda memiliki <strong><?= $pesanan_menunggu_pembayaran ?> pesanan</strong> yang menunggu pembayaran. Segera lakukan konfirmasi agar dapat diproses.
  </div>
</div>
<?php endif; ?>

<h4>Riwayat Pesanan Anda</h4>
<?php if ($pesanan_list->num_rows > 0): ?>
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID Pesanan</th>
                <th>Detail Pesanan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($pesanan = $pesanan_list->fetch_assoc()): ?>
            <tr>
                <td class="fw-bold">
                    <a href="detail_pesanan_user.php?id=<?= $pesanan['id'] ?>">#<?= $pesanan['id'] ?></a>
                </td>
                <td>
                    <?= htmlspecialchars($pesanan['nama_produk_pertama']) ?>
                    <?php if ($pesanan['jumlah_item'] > 1): ?>
                        <small class="text-muted">(+<?= $pesanan['jumlah_item'] - 1 ?> item lainnya)</small>
                    <?php endif; ?>
                </td>
                <td><?= date('d M Y', strtotime($pesanan['created_at'])) ?></td>
                <td>Rp <?= number_format($pesanan['total_harga']) ?></td>
                <td>
                    <?php 
                    $status = $pesanan['status'];
                    $badge_class = 'bg-secondary';
                    if ($status == 'selesai') $badge_class = 'bg-success';
                    if ($status == 'diproses') $badge_class = 'bg-info text-dark';
                    if ($status == 'dikirim') $badge_class = 'bg-primary';
                    if ($status == 'menunggu_pembayaran') $badge_class = 'bg-warning text-dark';
                    if ($status == 'dibatalkan') $badge_class = 'bg-danger';
                    ?>
                    <span class="badge <?= $badge_class ?>"><?= ucwords(str_replace('_', ' ', $status)) ?></span>
                </td>
                <td class="text-center">
                    <?php if ($pesanan['status'] == 'menunggu_pembayaran'): ?>
                        <a href="konfirmasi_pembayaran.php?order_id=<?= $pesanan['id'] ?>" class="btn btn-sm btn-success">Konfirmasi</a>
                    <?php elseif ($pesanan['status'] == 'dikirim'): ?>
                        <a href="terima_pesanan.php?id=<?= $pesanan['id'] ?>" class="btn btn-sm btn-primary" onclick="return confirm('Apakah Anda yakin sudah menerima pesanan ini?')">Pesanan Diterima</a>
                    <?php elseif ($pesanan['status'] == 'selesai'): ?>
                         <a href="beri_ulasan.php?pesanan_id=<?= $pesanan['id'] ?>" class="btn btn-sm btn-outline-warning">Beri Ulasan</a>
                    <?php else: ?>
                        <a href="detail_pesanan_user.php?id=<?= $pesanan['id'] ?>" class="btn btn-sm btn-outline-secondary">Lihat Detail</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
    <p class="text-muted">Anda belum memiliki riwayat pesanan.</p>
<?php endif; ?>

<?php include __DIR__ . '/../templates/footer.php'; ?>