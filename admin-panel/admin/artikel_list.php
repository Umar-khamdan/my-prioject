<?php
session_start();
require '../config.php';

$artikel = query("SELECT * FROM artikel ORDER BY id DESC");

include '../partials/head.php';
include '../partials/side_nav.php';
?>

<div class="page-header">
    <h1 class="page-title">Kelola Artikel</h1>
    <a href="artikel_form.php" class="btn btn-primary">Tambah Artikel</a>
</div>

<div class="card-table-wrap">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Judul Artikel</th>
                    <th style="width: 150px;">Status</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($artikel)): ?>
                    <tr><td colspan="4" style="text-align: center; color: #94a3b8;">Belum ada data artikel tersedia.</td></tr>
                <?php else: $no = 1; foreach ($artikel as $row): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td style="font-weight: 600; color: #1e293b;"><?= htmlspecialchars($row['judul']); ?></td>
                        <td>
                            <?php if ($row['status'] == 'publish'): ?>
                                <span class="badge badge-success">Publish</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="artikel_form.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            <button onclick="konfirmasiHapus('proses.php?hapus_artikel=<?= $row['id']; ?>')" class="btn btn-sm btn-danger">Hapus</button>

                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('nav-artikel').classList.add('active');
</script>

<?php include '../partials/footer.php'; ?>
