<?php 
// FILE: views/admin/kelola_produk.php (View dengan Tombol Hapus Permanen)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Kelola Produk</h1>
    <a href="form_produk.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Tambah Produk Baru</a>
</div>

<!-- Menampilkan pesan sukses atau error dari session -->
<?php if (isset($_SESSION['pesan_sukses'])): ?>
    <div class="alert alert-success"><?= $_SESSION['pesan_sukses'] ?></div>
    <?php unset($_SESSION['pesan_sukses']); ?>
<?php endif; ?>
<?php if (isset($_SESSION['pesan_error'])): ?>
    <div class="alert alert-danger"><?= $_SESSION['pesan_error'] ?></div>
    <?php unset($_SESSION['pesan_error']); ?>
<?php endif; ?>


<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Status</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($produk = $produk_list->fetch_assoc()): ?>
            <tr>
                <td><?= $produk['id'] ?></td>
                <td><img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" width="60"></td>
                <td><?= htmlspecialchars($produk['nama']) ?></td>
                <td>
                    <?php if ($produk['status'] == 'tersedia'): ?>
                        <span class="badge bg-success">Tersedia</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Diarsipkan</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <a href="form_produk.php?id=<?= $produk['id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                    
                    <?php if ($produk['status'] == 'tersedia'): ?>
                        <a href="update_status_produk.php?id=<?= $produk['id'] ?>&status=diarsipkan" class="btn btn-sm btn-secondary" onclick="return confirm('Anda yakin ingin mengarsipkan produk ini?')"><i class="bi bi-archive-fill"></i> Arsipkan</a>
                    <?php else: ?>
                        <a href="update_status_produk.php?id=<?= $produk['id'] ?>&status=tersedia" class="btn btn-sm btn-info" onclick="return confirm('Anda yakin ingin menampilkan kembali produk ini?')"><i class="bi bi-arrow-counterclockwise"></i> Pulihkan</a>
                    <?php endif; ?>
                    
                    <!-- TOMBOL HAPUS PERMANEN BARU -->
                    <a href="hapus_produk.php?id=<?= $produk['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('PERINGATAN! Anda akan MENGHAPUS produk ini secara permanen. Tindakan ini tidak bisa dibatalkan. Lanjutkan?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>