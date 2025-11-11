<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $base_url ?>">
        <div class="sidebar-brand-text mx-3">31 Barbershop</div>
    </a>
    <?php if ($account['role'] == 'Admin') : ?>
        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span></a>
        </li>

        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/produk">
                <i class='fas fa-box' style='font-size:18px'></i>
                <span>Produk</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/capster">
                <i class='fas fa-fw fa-cut' style='font-size:18px'></i>
                <span>Data Capster</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/pelanggan">
                <i class='fas fa-fw fa-address-book' style='font-size:18px'></i>
                <span>Data Pelanggan</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/transaksi">
                <i class='fas fa-fw fa-money-bill-wave' style='font-size:18px'></i>
                <span>Transaksi</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/laporan-keuangan">
                <i class='fas fa-fw fa-file-invoice-dollar' style='font-size:18px'></i>
                <span>Laporan Keuangan</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>admin/potongan">
                <i class='fas fa-percent' style='font-size:18px'></i>
                <span>Potongan</span></a>
        </li>
    <?php elseif ($account['role'] == 'Capster') : ?>
        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>capster/produk">
                <i class='fas fa-box' style='font-size:18px'></i>
                <span>Produk</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>capster/pelanggan">
                <i class='fas fa-fw fa-address-book' style='font-size:18px'></i>
                <span>Pelanggan</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>capster/transaksi">
                <i class='fas fa-fw fa-money-bill-wave' style='font-size:18px'></i>
                <span>Transaksi</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url ?>capster/potongan">
                <i class='fas fa-percent' style='font-size:18px'></i>
                <span>Potongan</span></a>
        </li>
    <?php else : ?>

    <?php endif; ?>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>