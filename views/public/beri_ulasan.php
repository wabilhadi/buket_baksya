<?php 
// FILE: views/public/beri_ulasan.php (View - Update)
include __DIR__ . '/../templates/header.php'; 
?>

<h1 class="mb-4">Beri Ulasan untuk Pesanan #<?= htmlspecialchars($data['pesanan']['id']) ?></h1>

<?php if (isset($_SESSION['ulasan_message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['ulasan_message'] ?></div>
    <?php unset($_SESSION['ulasan_message']); ?>
<?php endif; ?>

<?php
$items_to_review = array_filter($data['items'], function($item) use ($reviewed_produk_ids) {
    return !in_array($item['produk_id'], $reviewed_produk_ids);
});
?>

<?php foreach ($data['items'] as $item): ?>
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($item['nama_produk']) ?></h5>
        
        <?php if (in_array($item['produk_id'], $reviewed_produk_ids)): ?>
            <div class="alert alert-light text-success">
                <i class="bi bi-check-circle-fill"></i> Anda sudah memberikan ulasan untuk produk ini. Terima kasih!
            </div>
        <?php else: ?>
            <form action="simpan_ulasan.php" method="post">
                <input type="hidden" name="pesanan_id" value="<?= $data['pesanan']['id'] ?>">
                <input type="hidden" name="produk_id" value="<?= $item['produk_id'] ?>">
                
                <div class="mb-3">
                    <label class="form-label">Rating Anda:</label>
                    <div class="d-flex flex-row-reverse justify-content-end">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="rating" id="rating-<?= $item['produk_id'] ?>-<?= $i ?>" value="<?= $i ?>" required>
                            <label class="form-check-label" for="rating-<?= $item['produk_id'] ?>-<?= $i ?>"><?= $i ?> <i class="bi bi-star-fill text-warning"></i></label>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="komentar-<?= $item['produk_id'] ?>" class="form-label">Komentar (Opsional)</label>
                    <textarea name="komentar" class="form-control" id="komentar-<?= $item['produk_id'] ?>" rows="3" placeholder="Tuliskan pengalaman Anda..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Ulasan</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php endforeach; ?>

<?php if (empty($items_to_review)): ?>
    <div class="alert alert-success text-center">
        <h4>Terima Kasih!</h4>
        <p>Anda sudah memberikan ulasan untuk semua produk pada pesanan ini.</p>
    </div>
<?php endif; ?>

<a href="user_dashboard.php" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left"></i> Kembali ke Dashboard</a>

<?php include __DIR__ . '/../templates/footer.php'; ?>