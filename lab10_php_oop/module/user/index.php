<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Daftar Pengguna</h2>
<p><a href="/lab10_php_oop/user/tambah">+ Tambah Pengguna</a></p>

<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($users)): ?>
            <tr><td colspan="4">Belum ada data pengguna.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($users as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                <td><?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?></td>
                <td>
                    <a href="/lab10_php_oop/user/ubah?id=<?= (int)$row["id"] ?>">Ubah</a> |
                    <a href="/lab10_php_oop/user/hapus?id=<?= (int)$row["id"] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>