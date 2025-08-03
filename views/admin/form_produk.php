<?php 
// FILE: views/admin/form_produk.php (Refactored)
include __DIR__ . '/../templates/header.php'; 
?>

<h1><?= $pageTitle ?></h1>

<?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <!-- Menggunakan properti object ->id, bukan array ['id'] -->
    <input type="hidden" name="id" value="<?= $produk->id ?? '' ?>">
    <input type="hidden" name="gambar_lama" value="<?= $produk->gambar ?? '' ?>">
    
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($produk->nama ?? '') ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($produk->deskripsi ?? '') ?></textarea>
    </div>

    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <select class="form-select" id="kategori" name="kategori" required>
            <option value="">- Pilih Kategori -</option>
            <?php 
            $kategori_options = ['bunga', 'snack', 'uang', 'wisuda', 'lainnya'];
            foreach ($kategori_options as $option): 
                $selected = (isset($produk->kategori) && $produk->kategori == $option) ? 'selected' : '';
            ?>
                <option value="<?= $option ?>" <?= $selected ?>><?= ucfirst($option) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" value="<?= $produk->harga ?? '' ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" value="<?= $produk->stok ?? '' ?>" required>
        </div>
    </div>
    
    <div class="mb-3">
        <label class="form-label">Gambar Produk</label>
        <input type="file" name="gambar" class="form-control">
        <?php if (!empty($produk->gambar)): ?>
            <small class="form-text text-muted">Gambar saat ini: <?= htmlspecialchars($produk->gambar) ?>. Kosongkan jika tidak ingin mengganti.</small>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn btn-success">Simpan Produk</button>
    <a href="kelola_produk.php" class="btn btn-secondary">Batal</a>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>