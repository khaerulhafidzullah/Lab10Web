<?php
$pesan = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);
try {
    $db = new Database();
    $barang = $db->getAllBarang();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $barang = [];
    $pesan = "Data barang tidak dapat dimuat.";
}
?>
<?php if ($pesan !== ""): ?>
    <p class="<?= str_contains($pesan, "gagal") || str_contains($pesan, "tidak") ? "error" : "success"; ?>">
        <?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8"); ?>
    </p>
<?php endif; ?>
<p><a class="button" href="<?= BASE_URL ?>/barang/tambah">Tambah Barang</a></p>
<table class="crud-table" width="100%">
    <thead>
        <tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if ($barang): ?>
        <?php foreach ($barang as $i => $item): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= !empty($item["gambar"]) ? '<img src="' . BASE_URL . '/' . htmlspecialchars($item["gambar"]) . '" width="70" alt="Gambar">' : "-" ?></td>
                <td><?= htmlspecialchars($item["nama"]) ?></td>
                <td><?= htmlspecialchars($item["kategori"]) ?></td>
                <td>Rp <?= number_format((float) $item["harga_beli"], 0, ",", ".") ?></td>
                <td>Rp <?= number_format((float) $item["harga_jual"], 0, ",", ".") ?></td>
                <td><?= (int) $item["stok"] ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/barang/ubah?id=<?= (int) $item["id_barang"] ?>">Ubah</a>
                    <form action="<?= BASE_URL ?>/barang/hapus" method="POST" style="display:inline" onsubmit="return confirm('Yakin hapus barang ini?')">
                        <input type="hidden" name="id" value="<?= (int) $item["id_barang"] ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="8" align="center">Belum ada data barang.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
