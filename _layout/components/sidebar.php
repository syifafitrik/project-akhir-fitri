<?php
if (isset($current_page)) {
    $current_page = $current_page;
} else {
    $current_page = '';
}
?>
<div class="sb-sidenav-menu scrollbar-dark mb-3">
    <div class="nav pt-3">
        <a class="nav-link <?= $current_page == 'dashboard' || $current_page == '' ? 'active' : '' ?>" href="<?= $site_address ?>/" type="button">
            <div class="sb-nav-link-icon">
                <i class="fa-solid fa-home"></i>
            </div>
            Dashboard
        </a>
        <a class="nav-link <?= $current_page == 'order' ? 'active' : '' ?>" href="<?= $site_address ?>/page/transaksi/penjualan" type="button">
            <div class="sb-nav-link-icon">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            Order
        </a>
        <div class="sb-sidenav-menu-heading">
            History
        </div>
        <a class="nav-link <?= $current_page == 'penjualan' ? 'active' : '' ?>" href="<?= $site_address ?>/page/rekap/penjualan" type="button">
            <div class="sb-nav-link-icon">
                <i class="fa-solid fa-book"></i>
            </div>
            Penjualan
        </a>
        <?php if (strtolower($_SESSION['user']['role']) == 'admin')
        echo "
            <div class='sb-sidenav-menu-heading'>
                Master
            </div>
            <a class='nav-link " . ($current_page == 'produk' ? 'active' : '') . "' href='$site_address/page/master/produk' type='button'>
                <div class='sb-nav-link-icon'>
                    <i class='fa-solid fa-boxes-stacked'></i>
                </div>
                Produk
            </a>
            <a class='nav-link ". ($current_page == 'customer' ? 'active' : '') . "' href='$site_address/page/master/customer' type='button'>
                <div class='sb-nav-link-icon'>
                    <i class='fa-solid fa-users'></i>
                </div>
                Customer
            </a>
            <div class='sb-sidenav-menu-heading'>
                Setting
            </div>
            <a class='nav-link ". ($current_page == 'admin' ? 'active' : '') . "' href='$site_address/page/setting/admin' type='button'>
                <div class='sb-nav-link-icon'>
                    <i class='fa-solid fa-user'></i>
                </div>
                Admin
            </a>
        ";
        ?>
        <div class="sb-sidenav-menu-heading">
            Lain-Lain
        </div>
        <a class="nav-link" href="<?= $site_address ?>/logout.php" type="button">
            <div class="sb-nav-link-icon">
                <i class="fa-solid fa-right-to-bracket"></i>
            </div>
            Logout
        </a>
    </div>
</div>