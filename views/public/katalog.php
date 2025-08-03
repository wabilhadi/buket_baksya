<?php 
// FILE: views/public/katalog.php (Versi Final dengan Filter Terintegrasi)
include __DIR__ . '/../templates/header.php'; 
?>

<!-- Jumbotron/Hero Section -->
<div class="p-5 mb-4 bg-body-tertiary rounded-3 shadow-sm">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Temukan Buket Sempurna</h1>
        <p class="col-md-8 fs-4">Jelajahi koleksi kami berdasarkan kategori, cari nama buket, atau urutkan sesuai keinginan Anda.</p>
    </div>
</div>

<!-- Panel Kontrol: Kategori, Pencarian, dan Filter -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <!-- Form untuk SEMUA filter: Kategori, Pencarian, dan Urutan -->
        <form action="index.php" method="GET" id="filter-form">
            <div class="mb-3">
                <strong>Kategori:</strong>
                <!-- Tombol kategori sekarang adalah radio button yang auto-submit -->
                <div class="btn-group" role="group" aria-label="Kategori Produk">
                    <input type="radio" class="btn-check" name="kategori" id="kategori-semua" value="" autocomplete="off" <?= empty($kategori) ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="btn btn-outline-dark" for="kategori-semua">Semua</label>

                    <input type="radio" class="btn-check" name="kategori" id="kategori-bunga" value="bunga" autocomplete="off" <?= ($kategori ?? '') == 'bunga' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="btn btn-outline-dark" for="kategori-bunga">Bunga</label>

                    <input type="radio" class="btn-check" name="kategori" id="kategori-snack" value="snack" autocomplete="off" <?= ($kategori ?? '') == 'snack' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="btn btn-outline-dark" for="kategori-snack">Snack</label>

                    <input type="radio" class="btn-check" name="kategori" id="kategori-uang" value="uang" autocomplete="off" <?= ($kategori ?? '') == 'uang' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="btn btn-outline-dark" for="kategori-uang">Uang</label>

                    <input type="radio" class="btn-check" name="kategori" id="kategori-wisuda" value="wisuda" autocomplete="off" <?= ($kategori ?? '') == 'wisuda' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <label class="btn btn-outline-dark" for="kategori-wisuda">Wisuda</label>
                </div>
            </div>
            
            <div class="row g-3 align-items-center">
                <div class="col-md-7">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari nama buket..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="terbaru" <?= ($sort ?? '') == 'terbaru' ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                        <option value="harga_asc" <?= ($sort ?? '') == 'harga_asc' ? 'selected' : '' ?>>Harga: Termurah</option>
                        <option value="harga_desc" <?= ($sort ?? '') == 'harga_desc' ? 'selected' : '' ?>>Harga: Termahal</option>
                        <option value="nama_asc" <?= ($sort ?? '') == 'nama_asc' ? 'selected' : '' ?>>Nama: A-Z</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Terapkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<h3 class="mb-4">Menampilkan Hasil</h3>
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php if ($produk_list->num_rows > 0): ?>
        <?php while ($produk = $produk_list->fetch_assoc()): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <a href="detail_produk.php?id=<?= $produk['id'] ?>">
                    <img src="uploads/<?= htmlspecialchars($produk['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($produk['nama']) ?>" style="height: 300px; object-fit: cover;">
                </a>
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($produk['nama']) ?></h5>
                    <p class="card-text fs-4 fw-bold text-danger">Rp <?= number_format($produk['harga']) ?></p>
                </div>
                <div class="card-footer bg-transparent border-top-0 pb-3">
                    <a href="detail_produk.php?id=<?= $produk['id'] ?>" class="btn btn-outline-dark w-100">Lihat Detail</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-warning text-center">
                <h4 class="alert-heading">Oops!</h4>
                <p>Produk yang Anda cari tidak ditemukan. Coba gunakan kata kunci atau filter lain.</p>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>
