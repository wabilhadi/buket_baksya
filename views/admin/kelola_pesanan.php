<?php include __DIR__ . '/../templates/header.php'; ?>

<h1>Kelola Pesanan</h1>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($pesanan = $pesanan_list->fetch_assoc()): ?>
            <tr>
                <td>#<?= $pesanan['id'] ?></td>
                <td><?= htmlspecialchars($pesanan['nama_pelanggan']) ?></td>
                <td><?= date('d M Y', strtotime($pesanan['created_at'])) ?></td>
                <td>Rp <?= number_format($pesanan['total_harga']) ?></td>
                <td><span class="badge bg-info"><?= ucwords(str_replace('_', ' ', $pesanan['status'])) ?></span></td>
                <td>
                    <a href="detail_pesanan.php?id=<?= $pesanan['id'] ?>" class="btn btn-sm btn-secondary"><i class="bi bi-eye"></i> Detail</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>