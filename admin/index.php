<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
    <div class="admin-shell">
        <!-- Sidebar Start -->
        <?php include('components/sidebar.php') ?>
        <!-- Sidebar End -->

        <div class="admin-main">
            <!-- Header Start -->
            <?php include('components/header.php') ?>
            <!-- Header End -->

            <main class="dashboard-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
                // Fungsinya untuk mengubah halaman inti admin
                switch ($page) {
                    // Untuk menamai halaman yang mau diarahkan 
                    // dashboard 
                    case 'dashboard':
                        // Halaman yang dibuka
                        include 'pages/dashboard.php';
                        // Menahan unlimited looping
                        break;

                    // About page
                    case 'about':
                        include 'pages/about/about.php';
                        break;
                    case 'about-tambah':
                        include 'pages/about/tambah.php';
                        break;

                    // Hero Page
                    case 'hero':
                        include 'pages/hero/hero.php';
                        break;
                    case 'hero-tambah':
                        include 'pages/hero/tambah.php';
                        break;
                    case 'hero-update':
                        include 'pages/hero/update.php';
                        break;
                    case 'about-update':
                        include 'pages/about/update.php';
                        break;
                    case 'portfolio-update':
                        include 'pages/portfolio/update.php';
                        break;


                    // Portfolio
                    case 'portfolio':
                        include 'pages/portfolio/portfolio.php';
                        break;
                    case 'portfolio-tambah':
                        include 'pages/portfolio/tambah.php';
                        break;

                    // Contact
                    case 'contact':
                        include 'pages/contact/contact.php';
                        break;

                    // Pengaman jika halaman tidak terdaftar
                    default:
                        echo "<div class='alert alert-warning'>Halaman tidak ditemukan.</div>";
                        break;
                }
                ?>
            </main>

            <!-- Footer Start -->
            <?php include('components/footer.php') ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Start -->
    <?php include('partials/script.php') ?>
    <!-- Script End -->
</body>

</html>