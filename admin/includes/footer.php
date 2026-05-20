  </div> <!-- End of .admin-main-content -->

  <!-- Bootstrap 5 Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Sidebar Toggle Script for Mobile -->
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const toggleBtn = document.getElementById("sidebarToggle");
      const sidebar = document.getElementById("sidebarMenu");
      
      if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", function() {
          sidebar.classList.toggle("active");
        });
      }
    });
  </script>
</body>
</html>
