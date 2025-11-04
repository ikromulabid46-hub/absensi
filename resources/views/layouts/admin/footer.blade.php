<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
    // Pastikan DOM sudah dimuat sepenuhnya
    document.addEventListener('DOMContentLoaded', function() {
        // Sidebar Toggle Functionality
        const sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                const sidebar = document.querySelector('.sidebar');
                const mainContent = document.querySelector('.main-content');
                
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                
                // Tutup semua dropdown saat sidebar collapsed
                if (sidebar.classList.contains('collapsed')) {
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.classList.remove('open');
                    });
                    document.querySelectorAll('.dropdown-arrow').forEach(arrow => {
                        arrow.classList.remove('rotate-90');
                    });
                }
            });
        }

        // Mobile Sidebar Toggle
        if (window.innerWidth < 768) {
            const sidebar = document.querySelector('.sidebar');
            const mainContent = document.querySelector('.main-content');
            if (sidebar && mainContent) {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('expanded');
            }
        }

        // Dropdown functionality
        document.querySelectorAll('.dropdown-toggle').forEach(item => {
            item.addEventListener('click', function(event) {
                // Jika sidebar collapsed, jangan buka dropdown
                if (document.querySelector('.sidebar').classList.contains('collapsed')) {
                    return;
                }
                
                event.preventDefault();
                const dropdown = this.nextElementSibling;
                const icon = this.querySelector('.dropdown-arrow');
                
                // Tutup dropdown lainnya
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    if (menu !== dropdown) {
                        menu.classList.remove('open');
                    }
                });
                document.querySelectorAll('.dropdown-arrow').forEach(arrow => {
                    if (arrow !== icon) {
                        arrow.classList.remove('rotate-90');
                    }
                });
                
                // Toggle dropdown yang diklik
                if (dropdown) {
                    dropdown.classList.toggle('open');
                }
                if (icon) {
                    icon.classList.toggle('rotate-90');
                }
            });
        });

        // Fungsi untuk menandai menu aktif
        function setActiveMenu(menuElement) {
            // Hapus kelas aktif dari semua menu
            document.querySelectorAll('.sidebar-tooltip').forEach(menu => {
                menu.classList.remove('menu-active');
            });
            document.querySelectorAll('.dropdown-item').forEach(item => {
                item.classList.remove('submenu-active');
            });
            
            // Tambahkan kelas aktif ke menu yang diklik
            menuElement.classList.add('menu-active');
        }

        // Event listener untuk menu dan submenu
        document.querySelectorAll('.sidebar-tooltip, .dropdown-item').forEach(item => {
            item.addEventListener('click', function() {
                setActiveMenu(this);
            });
        });

        
    });
</script>
</body>
</html>