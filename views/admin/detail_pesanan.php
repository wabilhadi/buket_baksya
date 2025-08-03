<?php 
// FILE: views/admin/detail_pesanan.php (Versi Final yang Disempurnakan)
include __DIR__ . '/../templates/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Detail Pesanan #<?= $data['pesanan']['id'] ?></h1>
    <a href="kelola_pesanan.php" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pesanan
    </a>
</div>


<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header"><h4><i class="bi bi-list-ul"></i> Item Pesanan</h4></div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <?php foreach ($data['items'] as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['nama_produk']) ?></td>
                            <td><?= $item['jumlah'] ?> x Rp <?= number_format($item['harga_saat_pesan']) ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($item['jumlah'] * $item['harga_saat_pesan']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <th colspan="2" class="text-end">Total</th>
                            <th class="text-end fs-5">Rp <?= number_format($data['pesanan']['total_harga']) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><h4><i class="bi bi-person-bounding-box"></i> Detail Pelanggan & Pengiriman</h4></div>
            <div class="card-body">
                <strong><?= htmlspecialchars($data['pesanan']['nama_pelanggan']) ?></strong><br>
                <small class="text-muted"><?= htmlspecialchars($data['pesanan']['email_pelanggan']) ?></small><br><br>
                <strong>Penerima:</strong><br>
                <p class="ms-2">
                    <?= htmlspecialchars($data['pesanan']['nama_penerima']) ?><br>
                    <?= nl2br(htmlspecialchars($data['pesanan']['alamat_pengiriman'])) ?><br>
                    Telp: <?= htmlspecialchars($data['pesanan']['telepon_penerima']) ?>
                </p>
            </div>
        </div>

        <?php if (!empty($data['pesanan']['bukti_pembayaran'])): ?>
        <div class="card mb-3">
            <div class="card-header"><h4><i class="bi bi-receipt"></i> Bukti Pembayaran</h4></div>
            <div class="card-body">
                <p>
                    <strong>Bank Tujuan:</strong> <?= htmlspecialchars($data['pesanan']['bank_tujuan']) ?><br>
                    <strong>Pengirim:</strong> <?= htmlspecialchars($data['pesanan']['nama_pengirim']) ?><br>
                    <strong>Tgl Konfirmasi:</strong> <?= date('d M Y H:i', strtotime($data['pesanan']['tgl_konfirmasi'])) ?>
                </p>
                <a href="#" data-bs-toggle="modal" data-bs-target="#modalBukti">
                    <img src="/buket_baksya/uploads/bukti/<?= htmlspecialchars($data['pesanan']['bukti_pembayaran']) ?>" class="img-fluid rounded" style="cursor: pointer;">
                </a>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header"><h4><i class="bi bi-check2-circle"></i> Status Pesanan</h4></div>
            <div class="card-body">
                <form method="post">
                    <select name="status" class="form-select mb-2">
                        <option value="menunggu_pembayaran" <?= $data['pesanan']['status'] == 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                        <option value="diproses" <?= $data['pesanan']['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="dikirim" <?= $data['pesanan']['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                        <option value="selesai" <?= $data['pesanan']['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="dibatalkan" <?= $data['pesanan']['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalBukti" tabindex="-1" aria-labelledby="modalBuktiLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalBuktiLabel">Bukti Pembayaran Pesanan #<?= $data['pesanan']['id'] ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="/buket_baksya/uploads/bukti/<?= htmlspecialchars($data['pesanan']['bukti_pembayaran']) ?>" class="img-fluid">
      </div>
    </div>
  </div>
</div>


<?php include __DIR__ . '/../templates/footer.php'; ?>