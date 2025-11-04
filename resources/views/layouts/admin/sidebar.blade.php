<!-- Sidebar -->
<div class="sidebar fixed h-screen bg-white shadow-lg z-10">
    <div class="p-4 flex items-center justify-between border-b top-section">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-lg bg-primary flex items-center justify-center text-white font-bold logo-icon">
                <i class="fas fa-building"></i>
            </div>
            <span class="ml-3 font-semibold text-xl text-dark menu-text">HR Dashboard</span>
        </div>
        <button id="sidebarToggle" class="text-gray-500 hover:text-dark toggle-button">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <div class="p-4 border-b profile-section">
        <div class="flex items-center">
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80" 
                     alt="Admin" class="w-12 h-12 rounded-full border-2 border-white shadow profile-image">
                <span class="absolute bottom-0 right-0 w-3 h-3 bg-success rounded-full border-2 border-white"></span>
            </div>
            <div class="ml-3 menu-text profile-info">
                <h3 class="font-semibold text-dark">{{ Auth::guard('user')->user()->name }}</h3>
                <p class="text-xs text-gray-500">HR Manager</p>
            </div>
        </div>
    </div>
    
    <nav class="mt-6">
        <div class="px-4 mb-4 menu-text menu-title">
            <p class="text-xs uppercase text-gray-500 font-semibold tracking-wider">Menu Utama</p>
        </div>
        
        <a href="{{ route('dashboardadmin') }}" class="sidebar-tooltip flex items-center px-4 py-3 text-primary bg-blue-50 border-r-4 border-primary menu-active">
            <i class="fas fa-home w-5"></i>
            <span class="ml-3 menu-text">Dashboard</span>
            <span class="tooltip-text">Dashboard</span>
        </a>
        
        <!-- Menu Data Karyawan dengan Dropdown -->
        <div class="dropdown-container">
            <div class="sidebar-tooltip flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50 cursor-pointer dropdown-toggle">
                <i class="fas fa-users w-5"></i>
                <span class="ml-3 menu-text">Karyawan</span>
                <span class="tooltip-text">Karyawan</span>
                <i class="fas fa-chevron-down ml-auto text-xs transition-transform dropdown-arrow"></i>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('karyawan') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-list w-5"></i>
                    <span class="ml-3 menu-text">Data Karyawan</span>
                </a>
                <a href="{{ route('departemen.index') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-user-plus w-5"></i>
                    <span class="ml-3 menu-text">Departemen</span>
                </a>
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-file-import w-5"></i>
                    <span class="ml-3 menu-text">Import Data</span>
                </a>
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span class="ml-3 menu-text">Laporan</span>
                </a>
            </div>
        </div>

        <div class="dropdown-container">
            <div class="sidebar-tooltip flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50 cursor-pointer dropdown-toggle">
                <i class="fas fa-cog w-5"></i>
                <span class="ml-3 menu-text">Monitoring</span>
                <i class="fas fa-chevron-down ml-auto text-xs transition-transform dropdown-arrow"></i>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('monitoring') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-clock w-5"></i>
                    <span class="ml-3 menu-text">Monitoring Presensi</span>
                </a>
                 <a href="{{ route('izinsakit') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-clock w-5"></i>
                    <span class="ml-3 menu-text">Data Izin / Sakit</span>
                </a>
            </div>
        </div>

        <!-- Menu Absensi dengan Dropdown -->
        <div class="dropdown-container">
            <div class="sidebar-tooltip flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50 cursor-pointer dropdown-toggle">
                <i class="fas fa-calendar-alt w-5"></i>
                <span class="ml-3 menu-text">Laporan</span>
                <i class="fas fa-chevron-down ml-auto text-xs transition-transform dropdown-arrow"></i>
            </div>
            <div class="dropdown-menu">
                <a href="{{ route('laporanpresensi') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-clock w-5"></i>
                    <span class="ml-3 menu-text">Presensi</span>
                </a>
                <a href="{{ route('rekap') }}" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-calendar-check w-5"></i>
                    <span class="ml-3 menu-text">Rekap Presensi</span>
                </a>
            </div>
        </div>
        
        <!-- Menu Pengaturan dengan Dropdown -->
        <div class="dropdown-container">
            <div class="sidebar-tooltip flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50 cursor-pointer dropdown-toggle">
                <i class="fas fa-cog w-5"></i>
                <span class="ml-3 menu-text">Pengaturan</span>
                <span class="tooltip-text">Pengaturan</span>
                <i class="fas fa-chevron-down ml-auto text-xs transition-transform dropdown-arrow"></i>
            </div>
            <div class="dropdown-menu">
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-user-cog w-5"></i>
                    <span class="ml-3 menu-text">Profil Perusahaan</span>
                </a>
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-shield-alt w-5"></i>
                    <span class="ml-3 menu-text">Hak Akses</span>
                </a>
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-bell w-5"></i>
                    <span class="ml-3 menu-text">Notifikasi</span>
                </a>
                <a href="#" class="dropdown-item flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
                    <i class="fas fa-database w-5"></i>
                    <span class="ml-3 menu-text">Backup Data</span>
                </a>
            </div>
        </div>
        
        <a href="#" class="sidebar-tooltip flex items-center px-4 py-3 text-gray-600 hover:text-primary hover:bg-blue-50">
            <i class="fas fa-sign-out-alt w-5"></i>
            <span class="ml-3 menu-text">Keluar</span>
            <span class="tooltip-text">Keluar</span>
        </a>
    </nav>
</div>