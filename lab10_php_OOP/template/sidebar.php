<nav class="navbar" aria-label="Navigasi utama">
    <a class="nav-link <?= str_starts_with($routeKey, 'barang/') ? 'active' : ''; ?>" href="<?= BASE_URL ?>/barang/index">Data Barang</a>
    <a class="nav-add" href="<?= BASE_URL ?>/barang/tambah">Tambah Barang</a>

    <details class="nav-group" <?= str_starts_with($routeKey, 'latihan/') ? 'open' : ''; ?>>
        <summary class="<?= str_starts_with($routeKey, 'latihan/') ? 'active' : ''; ?>">Latihan Praktikum</summary>
        <div class="nav-dropdown">
            <a class="<?= $routeKey === 'latihan/mobil' ? 'active' : ''; ?>" href="<?= BASE_URL ?>/latihan/mobil">Class Mobil</a>
            <a class="<?= $routeKey === 'latihan/mahasiswa' ? 'active' : ''; ?>" href="<?= BASE_URL ?>/latihan/mahasiswa">Class Mahasiswa</a>
            <a class="<?= $routeKey === 'latihan/produk' ? 'active' : ''; ?>" href="<?= BASE_URL ?>/latihan/produk">Class Produk</a>
            <a class="<?= $routeKey === 'latihan/form' ? 'active' : ''; ?>" href="<?= BASE_URL ?>/latihan/form">Form Dinamis</a>
        </div>
    </details>
</nav>
