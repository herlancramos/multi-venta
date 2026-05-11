<?php
// views/partials/footer_admin.php
?>
    </div><!-- /.admin-content -->
</div><!-- /.admin-main -->
</div><!-- /.admin-wrapper -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle
(function(){
    var toggleBtn = document.getElementById('sidebarToggle');
    var sidebar = document.getElementById('mainSidebar');
    var adminMain = document.querySelector('.admin-main');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            if (sidebar) sidebar.classList.toggle('collapsed');
            if (adminMain) adminMain.classList.toggle('collapsed');
        });
    }
})();
</script>
</body>
</html>