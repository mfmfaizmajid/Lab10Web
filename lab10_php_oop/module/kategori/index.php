<?php
$db = new Database();
$kategoriList = $db->getAllKategori();
?>
<h2>Daftar Kategori</h2>
<a href="/lab10_php_oop/kategori/tambah" class="btn btn-primary">+ Tambah Kategori</a>

<table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($kategoriList)): ?>
            <tr><td colspan="3" style="text-align:center;">Belum ada kategori.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($kategoriList as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-warning">Ubah</a>
                        <a href="/lab10_php_oop/kategori/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus kategori ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
