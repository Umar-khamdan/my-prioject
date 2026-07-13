<?php
session_start();
require '../config.php';

if (isset($_POST['simpan_artikel'])) {
    $id     = $_POST['id'] ?? '';
    $judul  = mysqli_real_escape_string($conn, trim($_POST['judul']));
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    if (empty($judul)) {
        $_SESSION['error_judul'] = "Judul artikel wajib diisi.";
        header("Location: artikel_form.php" . ($id ? "?id=$id" : ""));
        exit;
    }

    if ($id) {
        $id = (int)$id;
        $query = "UPDATE artikel SET judul='$judul', status='$status' WHERE id=$id";
        $msg = "Artikel berhasil diperbarui!";
    } else {
        $query = "INSERT INTO artikel (judul, status) VALUES ('$judul', '$status')";
        $msg = "Artikel baru berhasil ditambahkan!";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['flash'] = ['type' => 'success', 'title' => 'Berhasil', 'message' => $msg];
        header("Location: artikel_list.php");
    }
    exit;
}

if (isset($_GET['hapus_artikel'])) {
    $id = (int)$_GET['hapus_artikel']; 
    
    $query_hapus = "DELETE FROM artikel WHERE id = $id";
    
    if (mysqli_query($conn, $query_hapus)) {
        $_SESSION['flash'] = [
            'type' => 'success', 
            'title' => 'Terhapus', 
            'message' => 'Artikel berhasil dihapus!'
        ];
    }
    
    header("Location: artikel_list.php");
    exit;
}
?>
