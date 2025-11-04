@extends('layouts.admin.master')

@section('content')
        <!-- Main Content -->
        <div class="main-content flex-1">
            <!-- Header -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center">
                        <input type="text" placeholder="Cari..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="p-2 text-gray-500 hover:text-dark relative">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="notification-dot"></span>
                            </button>
                        </div>
                        
                        <div class="relative">
                            <button class="flex items-center space-x-2">
                                <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80" 
                                     alt="Admin" class="w-8 h-8 rounded-full">
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="p-6">
                <!-- Page Title Section -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-dark">Data Kehadiran Hari Ini</h1>
                    <p class="text-gray-600 mt-2">Overview data kehadiran karyawan per tanggal 27 Juni 2023</p>
                </div>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Karyawan Hadir -->
                    <div class="dashboard-card bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-green-100 text-success">
                                <i class="fas fa-fingerprint text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm text-gray-500">Karyawan Hadir</h3>
                                <p class="text-2xl font-bold text-dark">{{ $rekappresensi->jumlahhadir != null ? $rekappresensi->jumlahhadir : 0 }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-success flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i> 
                                <span>82% dari total karyawan</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Karyawan Izin -->
                    <div class="dashboard-card bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-blue-100 text-primary">
                                <i class="fas fa-file-alt text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm text-gray-500">Karyawan Izin</h3>
                                <p class="text-2xl font-bold text-dark">{{ $rekapizin->jumlahizin != null ? $rekapizin->jumlahizin : 0 }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-gray-600 flex items-center">
                                <i class="fas fa-minus mr-1"></i> 
                                <span>8% dari total karyawan</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Karyawan Sakit -->
                    <div class="dashboard-card bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-orange-100 text-warning">
                                <i class="fas fa-stethoscope text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm text-gray-500">Karyawan Sakit</h3>
                                <p class="text-2xl font-bold text-dark">{{ $rekapizin->jumlahsakit != null ? $rekapizin->jumlahsakit : 0 }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-warning flex items-center">
                                <i class="fas fa-arrow-up mr-1"></i> 
                                <span>5.3% dari total karyawan</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Karyawan Terlambat -->
                    <div class="dashboard-card bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-lg bg-red-100 text-danger">
                                <i class="fas fa-clock text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm text-gray-500">Karyawan Terlambat</h3>
                                <p class="text-2xl font-bold text-dark">{{ $rekappresensi->jumlahtelat != null ? $rekappresensi->jumlahtelat : 0 }}</p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-xs text-danger flex items-center">
                                <i class="fas fa-arrow-down mr-1"></i> 
                                <span>4% dari total karyawan</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Info Section -->
                <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h2 class="text-lg font-semibold text-dark mb-4">Ringkasan Kehadiran</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="bg-green-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-users text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Total Karyawan</p>
                                    <p class="font-bold text-lg">150</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Persentase Kehadiran</p>
                                    <p class="font-bold text-lg">82.7%</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <div class="bg-red-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-user-times text-red-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Tidak Hadir</p>
                                    <p class="font-bold text-lg">20</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
@endsection

<script>
    // Tampilkan alert jika ada session success
    Swal.fire({
            icon: 'success',
            title: 'Selamat Datang',
            text: 'Anda berhasil login ke Dashboard Admin',
            timer: 3000,
            showConfirmButton: false
        });
</script>