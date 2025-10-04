<?php
// Check login / belum login
include_once('./_helper/config.php');
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: $site_address/login.php");
}

// Init page
include_once('./_layout/components/head.php');
?>

<body class="sb-nav-fixed">
    <?php include_once('./_layout/components/sidebar_fix.php'); ?>
    <?php include_once('./_layout/components/navbar.php'); ?>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark show" id="sidenavAccordion">
                <div class="px-3 bg-success">
                    <?php include_once('./_layout/components/user_menu.php'); ?>
                </div>
                <?php include_once('./_layout/components/sidebar.php'); ?>
            </nav>
        </div>
        <div class="offcanvas-backdrop sidebar-backdrop fade" id="sidebarBackdrop"></div>
        <div id="layoutSidenav_content" class="justify-content-start">
            <!-- Isi di sini -->

            <!-- Footer di sini -->
        </div>
    </div>

    <!-- Scroll to top & modal di sini -->
    <?php include_once('./_layout/components/script.php'); ?>
    <!-- Script di sini -->
</body>

</html>