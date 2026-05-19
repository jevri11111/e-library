</div> <!-- Akhir dari main-wrapper -->

<!-- Load FontAwesome untuk Ikon -->
<script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>

<!-- Script Dasar untuk Sidebar Toggle (Jika diperlukan) -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebarToggle = document.querySelector("#sidebar-toggle");
        if (sidebarToggle) {
            sidebarToggle.addEventListener("click", function() {
                document.querySelector("#sidebar").classList.toggle("collapsed");
            });
        }
    });
</script>

<style>
    /* Footer Credit Styling */
    .footer-credit {
        padding: 20px;
        text-align: center;
        color: #94a3b8;
        font-size: 0.85rem;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        margin-top: auto;
    }
</style>

<footer class="footer-credit">
    &copy; <?= date('Y'); ?> <strong>Perpustakaan Digital</strong>. All rights reserved.
</footer>

</body>
</html>