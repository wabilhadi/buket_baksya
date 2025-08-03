<?php 
// FILE: views/admin/laporan_pendapatan.php (View - Rombak Total)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Laporan Pendapatan Rinci</h1>
    <a href="admin_dashboard.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <p class="mb-0">Berikut detail setiap item yang terjual dari pesanan yang telah selesai.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Hari</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Nama Produk</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total_pendapatan = 0;
                    if ($laporan_list->num_rows > 0):
                        while ($item = $laporan_list->fetch_assoc()): 
                        $subtotal = $item['jumlah'] * $item['harga_saat_pesan'];
                        $grand_total_pendapatan += $subtotal;
                        $timestamp = strtotime($item['tanggal_pesan']);
                    ?>
                    <tr>
                        <td><?= $nama_hari[date('l', $timestamp)] ?></td>
                        <td><?= date('d M Y', $timestamp) ?></td>
                        <td><?= date('H:i', $timestamp) ?> WIB</td>
                        <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                        <td class="text-center"><?= $item['jumlah'] ?></td>
                        <td class="text-end">Rp <?= number_format($item['harga_saat_pesan']) ?></td>
                        <td class="text-end fw-bold">Rp <?= number_format($subtotal) ?></td>
                    </tr>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada pendapatan dari pesanan yang selesai.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="6" class="text-end">Grand Total Pendapatan</th>
                        <th class="text-end fs-5">Rp <?= number_format($grand_total_pendapatan) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php 
include __DIR__ . '/../templates/footer.php'; 
?>
