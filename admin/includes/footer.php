            </div> <!-- End of container-fluid -->
        </div> <!-- End of content -->
    </div> <!-- End of wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- <script>
        // Sidebar toggle
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            document.getElementById('content').classList.toggle('active');
        });

        // Confirm before delete
        function confirmDelete() {
            return confirm("Are you sure you want to delete this item? This action cannot be undone.");
        }

    </script> -->
    <!-- <script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const overlay = document.querySelector('.sidebar-overlay');
    const isMobile = window.innerWidth <= 768;
    
    // Set initial state - closed on mobile, open on desktop
    if (isMobile) {
        sidebar.classList.remove('active');
        content.classList.remove('active');
        overlay.classList.remove('active');
    } else {
        // Check if we have a saved state in localStorage
        const sidebarState = localStorage.getItem('sidebarState');
        if (sidebarState === 'closed') {
            sidebar.classList.add('toggled');
            content.classList.add('toggled');
        }
    }
    
    // Toggle sidebar on button click
    sidebarCollapse.addEventListener('click', function() {
        const isMobileView = window.innerWidth <= 768;
        
        if (isMobileView) {
            // Mobile behavior - toggle with overlay
            sidebar.classList.toggle('active');
            content.classList.toggle('active');
            overlay.classList.toggle('active');
        } else {
            // Desktop behavior - simple toggle
            sidebar.classList.toggle('toggled');
            content.classList.toggle('toggled');
            
            // Save state to localStorage
            if (sidebar.classList.contains('toggled')) {
                localStorage.setItem('sidebarState', 'closed');
            } else {
                localStorage.setItem('sidebarState', 'open');
            }
        }
    });
    
    // Close sidebar when clicking on overlay (mobile only)
    overlay.addEventListener('click', function() {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('active');
            content.classList.remove('active');
            overlay.classList.remove('active');
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const isMobileNow = window.innerWidth <= 768;
        
        if (isMobileNow) {
            // Switched to mobile view - ensure sidebar is closed
            sidebar.classList.remove('active', 'toggled');
            content.classList.remove('active', 'toggled');
            overlay.classList.remove('active');
        } else {
            // Switched to desktop view - restore saved state
            const sidebarState = localStorage.getItem('sidebarState');
            sidebar.classList.remove('active');
            content.classList.remove('active');
            overlay.classList.remove('active');
            
            if (sidebarState === 'closed') {
                sidebar.classList.add('toggled');
                content.classList.add('toggled');
            } else {
                sidebar.classList.remove('toggled');
                content.classList.remove('toggled');
            }
        }
    });
});
</script> -->
<script src="<?php echo BASE_URL; ?>script/javascript.js?v=1.0"></script>
</body>
</html>