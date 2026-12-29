<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="section-title reveal"><span class="gradient-text">Gallery</span></h1>
            <p class="section-subtitle reveal">
                Dokumentasi Mobile Legends, bukti hasil pengerjaan joki, dan dokumentasi layanan kami.
                Klik gambar untuk melihat lebih besar.
            </p>
        </div>

        <!-- ============ FILTER KATEGORI ============ -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 reveal">
            <a href="<?= site_url('gallery') ?>"
               class="btn btn-sm <?= $filterCat === '' ? 'btn-neon' : 'btn-outline-neon' ?>">Semua</a>
            <?php foreach ($categories as $key => $label): ?>
                <a href="<?= site_url('gallery?category=' . $key) ?>"
                   class="btn btn-sm <?= $filterCat === $key ? 'btn-neon' : 'btn-outline-neon' ?>">
                    <?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($items)): ?>
            <div class="glass-card text-center text-muted-light reveal">
                Belum ada gambar di kategori ini.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($items as $item):
                    $categoryLabel = $categories[$item['category']] ?? '';
                ?>
                    <div class="col-sm-6 col-lg-4 reveal">
                        <?php if ($item['url'] !== null): ?>
                            <button type="button" class="gallery-card w-100"
                                    data-bs-toggle="modal" data-bs-target="#galleryModal"
                                    data-src="<?= esc($item['url']) ?>"
                                    data-title="<?= esc($item['title']) ?>"
                                    data-desc="<?= esc((string) $item['description']) ?>"
                                    data-category="<?= esc($categoryLabel) ?>"
                                    aria-label="Lihat gambar <?= esc($item['title']) ?>">
                                <img src="<?= esc($item['url']) ?>" alt="<?= esc($item['title']) ?>" loading="lazy">
                                <span class="gallery-caption">
                                    <span class="badge-neon small mb-2 d-inline-block"><?= esc($categoryLabel) ?></span>
                                    <span class="d-block text-white fw-semibold"><?= esc($item['title']) ?></span>
                                </span>
                            </button>
                        <?php else: ?>
                            <div class="gallery-card gallery-card-static">
                                <div class="gallery-placeholder"><i class="bi bi-image"></i></div>
                                <span class="gallery-caption">
                                    <span class="badge-neon small mb-2 d-inline-block"><?= esc($categoryLabel) ?></span>
                                    <span class="d-block text-white fw-semibold"><?= esc($item['title']) ?></span>
                                </span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ LIGHTBOX (Bootstrap Modal) ============ -->
<div class="modal fade gallery-modal" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalTitle">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span id="galleryModalCategory" class="badge-neon small"></span>
                    <h2 class="h5 text-white mt-2 mb-0" id="galleryModalTitle"></h2>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="galleryModalImg" src="" alt="" class="gallery-modal-img">
                <p id="galleryModalDesc" class="text-muted-light small mt-3 mb-0"></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/gallery.js') ?>"></script>
<?= $this->endSection() ?>
