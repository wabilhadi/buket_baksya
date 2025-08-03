</main> <!-- Penutup dari <main> di header.php -->

    <!-- FOOTER BARU YANG LEBIH LENGKAP -->
    <footer class="mt-auto py-5 bg-dark text-white" id="kontak">
        <div class="container">
            <div class="row">
                <!-- Kolom 1: Tentang Toko -->
                <div class="col-md-4 mb-4">
                    <h5><i class="bi bi-flower1"></i> Tentang Buket Baksya</h5>
                    <p class="text-white-50">Kami menyediakan rangkaian buket bunga, snack, dan uang terbaik untuk setiap momen spesial Anda. Dibuat dengan penuh cinta dan dikirim dengan hati-hati.</p>
                </div>

                <!-- Kolom 2: Kontak & Sosial Media -->
                <div class="col-md-4 mb-4">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li>
                            <a href="https://wa.me/6281993294170?text=Halo%20Buket%20Baksya,%20saya%20ingin%20bertanya..." target="_blank" class="text-white text-decoration-none">
                                <i class="bi bi-whatsapp"></i> 0819-9329-4170
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/buket.baksya?igsh=MWY4cTE4MnRzMmZzNA==" target="_blank" class="text-white text-decoration-none">
                                <i class="bi bi-instagram"></i> @buket.baksya
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Lokasi Peta -->
                <div class="col-md-4 mb-4">
                    <h5>Lokasi Kami</h5>
                    <!-- PERUBAHAN: Menggunakan link ke Google Maps, bukan embed -->
                    <a href="https://maps.app.goo.gl/K6cMa3pH4Xn2pBWUA" target="_blank" class="d-block position-relative">
                        <img src="https://placehold.co/600x400/e9ecef/495057?text=Klik+untuk+Lihat+Peta" class="img-fluid rounded" alt="Peta Lokasi Buket Baksya">
                        <div class="position-absolute top-50 start-50 translate-middle text-center">
                           <i class="bi bi-geo-alt-fill fs-1 text-danger"></i>
                        </div>
                    </a>
                </div>
            </div>
            <div class="text-center text-white-50 border-top border-secondary pt-3 mt-3">
                <p class="mb-0">&copy; <?= date('Y') ?> Buket Baksya. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>