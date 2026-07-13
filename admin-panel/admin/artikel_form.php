<?php
session_start();
require '../config.php';

$id = $_GET['id'] ?? '';
$data = ['judul' => '', 'status' => 'draft'];

if ($id) {
    $id = (int)$id;
    $res = query("SELECT * FROM artikel WHERE id = $id");
    if (!empty($res)) {
        $data = $res[0];
    }
}

include '../partials/head.php';
include '../partials/side_nav.php';
?>

<div class="page-header">
    <h1 class="page-title"><?= $id ? 'Edit' : 'Tambah Baru'; ?> Artikel</h1>
</div>

<div class="card-panel" style="max-width: 700px;">
    <form action="proses.php" method="POST">
        <input type="hidden" name="id" value="<?= $id; ?>">
        
        <div class="form-group">
            <label class="form-label">Judul Artikel</label>
            <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']); ?>" placeholder="Masukkan judul artikel..." class="form-control <?= isset($_SESSION['error_judul']) ? 'is-invalid' : ''; ?>">
            <?php if (isset($_SESSION['error_judul'])): ?>
                <div class="error-text"><?= $_SESSION['error_judul']; unset($_SESSION['error_judul']); ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label class="form-label">Status Penerbitan</label>
            <select name="status" class="form-control" style="background-color: white;">
                <option value="draft" <?= $data['status'] == 'draft' ? 'selected' : ''; ?>>Draft (Simpan Internal)</option>
                <option value="publish" <?= $data['status'] == 'publish' ? 'selected' : ''; ?>>Publish (Terbitkan Umum)</option>
            </select>
        </div>

        <div style="display: flex; gap: 12px;">
            <button type="submit" name="simpan_artikel" class="btn btn-primary">Simpan Data</button>
            <a href="artikel_list.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('nav-artikel').classList.add('active');
</script>

<?php include '../partials/footer.php'; ?>
