<?php 
// FILE: views/public/detail_produk.php (Versi Refactored)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="card shadow-lg">
    <div class="row g-0">
        <div class="col-md-5">
            <!-- PERBAIKAN: Menggunakan $produk->gambar, bukan $produk['gambar'] -->
            <img src="uploads/<?= htmlspecialchars($produk->gambar) ?>" class="img-fluid rounded-start w-100" style="object-fit: cover; height: 500px;" alt="<?= htmlspecialchars($produk->nama) ?>">
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <h1 class="card-title"><?= htmlspecialchars($produk->nama) ?></h1>
                <hr>
                <p class="card-text fs-5"><?= nl2br(htmlspecialchars($produk->deskripsi)) ?></p>
                <p class="card-text"><small class="text-muted">Stok tersedia: <?= $produk->stok ?></small></p>
                <p class="display-6 fw-bold text-danger my-4">Rp <?= number_format($produk->harga) ?></p>

                <?php if (User::isLoggedIn()): ?>
                    <form id="formTambahKeranjang" class="d-inline">
                        <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
                        <div class="input-group mb-3" style="max-width: 150px; display: inline-flex; width: auto;">
                            <label class="input-group-text">Jumlah</label>
                            <input type="number" name="jumlah" class="form-control" value="1" min="1" max="<?= $produk->stok ?>">
                        </div>
                        <button type="submit" class="btn btn-outline-success btn-lg ms-2">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </form>
                    <form action="pesan_langsung.php" method="POST" class="d-inline">
                        <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
                        <input type="hidden" name="jumlah" value="1" id="jumlah-pesan-langsung">
                        <button type="submit" class="btn btn-success btn-lg">Pesan Langsung</button>
                    </form>
                    <div id="pesan-sukses" class="alert alert-success mt-3" style="display: none;"></div>
                <?php else: ?>
                    <div class="alert alert-info mt-3">
                        <p class="mb-2">Anda harus login terlebih dahulu untuk memesan.</p>
                        <a href="login.php?redirect=<?= urlencode('detail_produk.php?id=' . $produk->id) ?>" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right"></i> Login untuk Memesan
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="index.php" class="btn btn-outline-secondary">&laquo; Kembali ke Katalog</a>
</div>

<!-- Bagian Ulasan Pelanggan -->
<hr class="my-5">
<div class="row">
    <div class="col-md-8">
        <h3>Ulasan Pelanggan (<?= $ulasan_list->num_rows ?>)</h3>
        <?php if ($ulasan_list->num_rows > 0): ?>
            <?php while($ulasan = $ulasan_list->fetch_assoc()): ?>
            <div class="card mb-3 bg-light border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong><i class="bi bi-person-circle"></i> <?= htmlspecialchars($ulasan['nama_user']) ?></strong>
                        <span class="text-muted"><?= date('d M Y', strtotime($ulasan['created_at'])) ?></span>
                    </div>
                    <p class="card-text my-1">
                        <?php for($i=0; $i<$ulasan['rating']; $i++): ?><i class="bi bi-star-fill text-warning"></i><?php endfor; ?>
                    </p>
                    <p class="card-text fst-italic">"<?= nl2br(htmlspecialchars($ulasan['komentar'])) ?>"</p>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">Jadilah yang pertama memberikan ulasan untuk produk ini.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../templates/footer.php'; ?>

<?php if (User::isLoggedIn()): ?>
<script>
    const inputJumlah = document.querySelector('input[name="jumlah"]');
    const inputJumlahLangsung = document.getElementById('jumlah-pesan-langsung');
    if(inputJumlah) {
        inputJumlah.addEventListener('change', function() {
            if(inputJumlahLangsung) {
                inputJumlahLangsung.value = this.value;
            }
        });
    }

    const formTambahKeranjang = document.getElementById('formTambahKeranjang');
    if(formTambahKeranjang) {
        formTambahKeranjang.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.set('jumlah', document.querySelector('input[name="jumlah"]').value);
            fetch('api_keranjang.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const pesanSuksesDiv = document.getElementById('pesan-sukses');
                    pesanSuksesDiv.textContent = data.message;
                    pesanSuksesDiv.style.display = 'block';
                    setTimeout(() => { pesanSuksesDiv.style.display = 'none'; }, 3000);
                    const cartCountElement = document.getElementById('cart-item-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cartItemCount;
                    }
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    }
</script>
<?php endif; ?>