<?php
include 'visitor/function/PortFolioFunction.php';
?>
<section id="portfolio" class="portfolio section">
    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p>
            Necessitatibus eius consequatur ex aliquid fuga eum quidem sint
            consectetur velit
        </p>
    </div>
    <!-- End Section Title -->

    <div class="container">
        <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order">
            <ul
                class="portfolio-filters isotope-filters"
                data-aos="fade-up"
                data-aos-delay="100">
                <li data-filter="*" class="filter-active">All</li>
                <li data-filter=".filter-app">Kegiatan Sekolah</li>
                <li data-filter=".filter-product">Ekstrakulikuler</li>
                <li data-filter=".filter-branding">Kunjungan</li>
            </ul>
            <!-- End Portfolio Filters -->

            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="200">

                <!-- MULAI PERULANGAN WHILE UNTUK MENAMPILKAN SEMUA DATA -->
                <?php while ($row = mysqli_fetch_assoc($portfolio)) : ?>
                    <div
                        class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                        <div class="portfolio-content h-100">
                            <img
                                src="admin/asset/img/<?= $row['gambar']; ?>"
                                class="img-fluid"
                                alt=""
                                data-aos="fade-in" />
                            <div class="portfolio-info">
                                <h4><?= $row['judul']; ?></h4>
                                <p><?= $row['deskripsi']; ?></p>
                                <a
                                    href="admin/asset/img/<?= $row['gambar']; ?>"
                                    title="<?= $row['judul']; ?>"
                                    data-gallery="portfolio-gallery-product"
                                    class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                <a
                                    href="portfolio-details.html"
                                    title="More Details"
                                    class="details-link"><i class="bi bi-link-45deg"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                <!-- END PERULANGAN -->

            </div>
            <!-- End Portfolio Container -->
        </div>
    </div>
</section>