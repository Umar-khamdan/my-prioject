<?php
session_start();
require '../config.php';

$res_artikel  = query("SELECT COUNT(*) as total FROM artikel");
$res_feedback = query("SELECT COUNT(*) as total FROM feedback");

$total_artikel  = !empty($res_artikel) ? $res_artikel[0]['total'] : 0;
$total_feedback = !empty($res_feedback) ? $res_feedback[0]['total'] : 0;

include '../partials/head.php';
include '../partials/side_nav.php';
?>

<h1 class="page-title">Dashboard Overview</h1>

<div class="dashboard-grid">
    <div class="card-custom card-blue">
        <div class="card-info">
            <h3>Total Artikel</h3>
            <h2><?= $total_artikel; ?></h2>
        </div>
    </div>
    
    <div class="card-custom card-green">
        <div class="card-info">
            <h3>Feedback Masuk</h3>
            <h2><?= $total_feedback; ?></h2>
        </div>
    </div>
</div>

<script>
    document.getElementById('nav-dashboard').classList.add('active');
</script>

<?php include '../partials/footer.php'; ?>
