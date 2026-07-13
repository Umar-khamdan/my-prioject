    </main>
</div> 
</div> 

<!-- Bootstrap JS -->
<script src="https://cloudflare.com"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function toggleSidebar() {
        if (sidebarMenu && sidebarOverlay) {
            sidebarMenu.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        }
    }

    if (sidebarToggle) { sidebarToggle.addEventListener('click', toggleSidebar); }
    if (sidebarOverlay) { sidebarOverlay.addEventListener('click', toggleSidebar); }
});

function konfirmasiHapus(url) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Data ini akan dihapus secara permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) { 
            window.location.href = url; 
        }
    });
}
</script>

<?php if (isset($_SESSION['flash'])): ?>
<script>
    Swal.fire({
        icon: '<?= $_SESSION['flash']['type']; ?>',
        title: '<?= $_SESSION['flash']['title']; ?>',
        text: '<?= $_SESSION['flash']['message']; ?>',
        timer: 2000,
        showConfirmButton: false
    });
</script>
<?php unset($_SESSION['flash']); endif; ?>

</body>
</html>
