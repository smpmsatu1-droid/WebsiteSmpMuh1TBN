<?php
/**
 * File: includes/footer.php
 * Footer profesional untuk seluruh halaman publik + tombol back-to-top & WhatsApp float.
 */
$profil = $profil ?? [];
$wa = preg_replace('/[^0-9]/', '', $profil['whatsapp'] ?? '6281234567890');
?>
<footer class="footer-sekolah">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="Logo" onerror="this.style.display='none'">
                    <div>
                        <h5 class="mb-0"><?= clean($profil['nama_sekolah'] ?? 'SMP Muhammadiyah 1 Tuban') ?></h5>
                        <small class="text-emas"><?= clean($profil['motto'] ?? '') ?></small>
                    </div>
                </div>
                <p><?= clean(excerpt($profil['sejarah'] ?? 'Sekolah menengah pertama berbasis Islam yang unggul dalam prestasi dan berakhlak mulia.', 160)) ?></p>
                <div class="social-icons mt-3">
                    <a href="<?= clean($profil['facebook'] ?? '#') ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="<?= clean($profil['instagram'] ?? '#') ?>" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="<?= clean($profil['youtube'] ?? '#') ?>" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                    <a href="<?= clean($profil['tiktok'] ?? '#') ?>" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Menu Cepat</h5>
                <ul>
                    <li><a href="<?= BASE_URL ?>/pages/profil.php">Profil Sekolah</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/berita.php">Berita</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/galeri.php">Galeri</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/ppdb.php">PPDB Online</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/download.php">Download</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Akademik</h5>
                <ul>
                    <li><a href="<?= BASE_URL ?>/pages/guru.php">Data Guru</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/ekstrakurikuler.php">Ekstrakurikuler</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/prestasi.php">Prestasi</a></li>
                    <li><a href="<?= BASE_URL ?>/pages/agenda.php">Agenda Sekolah</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Kontak Kami</h5>
                <ul>
                    <li><i class="fa-solid fa-location-dot"></i><?= clean($profil['alamat'] ?? '-') ?></li>
                    <li><i class="fa-solid fa-phone"></i><?= clean($profil['telepon'] ?? '-') ?></li>
                    <li><i class="fa-brands fa-whatsapp"></i><?= clean($profil['whatsapp'] ?? '-') ?></li>
                    <li><i class="fa-solid fa-envelope"></i><?= clean($profil['email'] ?? '-') ?></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> <?= clean($profil['nama_sekolah'] ?? 'SMP Muhammadiyah 1 Tuban') ?>. Seluruh Hak Cipta Dilindungi. |
            Dikembangkan dengan <i class="fa-solid fa-heart text-emas"></i> untuk pendidikan Indonesia.
        </div>
    </div>
</footer>

<!-- Back to top -->
<button id="backToTop" title="Kembali ke atas"><i class="fa-solid fa-arrow-up"></i></button>
<!-- WhatsApp Float -->
<a id="waFloat" href="https://wa.me/<?= clean($wa) ?>" target="_blank" title="Chat WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>

<!-- ===== JS LIBRARIES ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
