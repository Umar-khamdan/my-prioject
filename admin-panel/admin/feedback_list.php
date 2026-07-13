<?php
session_start();
require '../config.php';

$err_nama = $err_email = $err_pesan = "";
if (isset($_POST['kirim_feedback'])) {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $pesan = trim($_POST['pesan']);
    $valid = true;

    if (empty($nama)) { $err_nama = "Nama wajib diisi."; $valid = false; }
    if (empty($email)) { $err_email = "Email wajib diisi."; $valid = false; } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $err_email = "Format alamat email keliru."; $valid = false; }
    if (empty($pesan)) { $err_pesan = "Isi pesan tidak boleh kosong."; $valid = false; }

    if ($valid) {
        $nama_db  = mysqli_real_escape_string($conn, $nama);
        $email_db = mysqli_real_escape_string($conn, $email);
        $pesan_db = mysqli_real_escape_string($conn, $pesan);
        
        if (mysqli_query($conn, "INSERT INTO feedback (nama, email, pesan) VALUES ('$nama_db', '$email_db', '$pesan_db')")) {
            $_SESSION['flash'] = ['type' => 'success', 'title' => 'Terkirim', 'message' => 'Feedback berhasil disimpan!'];
            header("Location: feedback_list.php");
            exit;
        }
    }
}

$feedback = query("SELECT * FROM feedback ORDER BY id DESC");
include '../partials/head.php';
include '../partials/side_nav.php';
?>

<div class="feedback-layout">
    <div style="flex: 1; min-width: 320px;">
        <div class="page-header">
            <h1 class="page-title">Feedback Pengguna</h1>
        </div>
        <div class="card-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 240px;">Pengirim</th>
                        <th>Isi Pesan/Kritik</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($feedback)): ?>
                        <tr><td colspan="2" style="text-align: center; color: #94a3b8;">Belum ada feedback masuk.</td></tr>
                    <?php else: foreach ($feedback as $row): ?>
                        <tr style="vertical-align: top;">
                            <td>
                                <div style="font-weight: 600; color: #1e293b;"><?= htmlspecialchars($row['nama']); ?></div>
                                <div style="color: #64748b; font-size: 12px; margin-top: 4px;"><?= htmlspecialchars($row['email']); ?></div>
                            </td>
                            <td style="color: #475569; line-height: 1.5;"><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="width: 360px; min-width: 300px;">
        <div class="page-header">
            <h1 class="page-title">Simulasi</h1>
        </div>
        <div class="card-panel" style="padding: 24px;">
            <h3 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 20px;">Kirim Test Feedback</h3>
            <form action="" method="POST">
                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label" style="font-size: 13px;">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control <?= $err_nama ? 'is-invalid':'' ?>">
                    <div class="error-text" style="font-size: 12px;"><?= $err_nama ?></div>
                </div>
                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label" style="font-size: 13px;">Alamat Email</label>
                    <input type="text" name="email" class="form-control <?= $err_email ? 'is-invalid':'' ?>">
                    <div class="error-text" style="font-size: 12px;"><?= $err_email ?></div>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="font-size: 13px;">Pesan</label>
                    <textarea name="pesan" rows="4" class="form-control <?= $err_pesan ? 'is-invalid':'' ?>" style="resize: vertical;"></textarea>
                    <div class="error-text" style="font-size: 12px;"><?= $err_pesan ?></div>
                </div>
                <button type="submit" name="kirim_feedback" class="btn btn-success" style="font-size: 13px;">Submit Feedback</button>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('nav-feedback').classList.add('active');
</script>

<?php include '../partials/footer.php'; ?>
