@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center">
                    <a href="{{ route('departemen.index') }}"
                        class="flex items-center text-gray-600 hover:text-primary transition-colors duration-200 mr-4">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali
                    </a>
                    <h1 class="text-xl font-semibold text-gray-800">Edit Data Departemen</h1>
                </div>

                <div class="flex items-center space-x-4">
                    <button class="p-2 text-gray-500 hover:text-primary relative transition-colors duration-300">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="notification-dot"></span>
                    </button>

                    <div class="relative">
                        <button class="flex items-center space-x-2 group">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80"
                                alt="Admin"
                                class="w-8 h-8 rounded-full border-2 border-white shadow-lg group-hover:border-primary transition-all duration-300">
                            <span
                                class="text-gray-700 font-medium group-hover:text-primary transition-colors duration-300">{{ Auth::guard('user')->user()->name }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6">
            <!-- Page Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Edit Data Departemen</h1>
                            <p class="text-blue-100">Perbarui data departemen yang sudah ada di sistem</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-building text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                @php
                    $jumlahKaryawan = DB::table('karyawan')
                        ->where('kode_dept', $departemen->kode_dept)
                        ->count();
                    
                    $totalKaryawan = DB::table('karyawan')->count();
                    $persentase = $totalKaryawan > 0 ? round(($jumlahKaryawan / $totalKaryawan) * 100, 1) : 0;
                @endphp

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-primary hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Kode Departemen</p>
                            <p class="text-2xl font-bold text-gray-800 font-mono">{{ $departemen->kode_dept }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-code text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-blue-600 text-sm">
                        <i class="fas fa-info-circle mr-1"></i>
                        <span>Kode unik departemen</span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Jumlah Karyawan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $jumlahKaryawan }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-green-600 text-sm">
                        <i class="fas fa-user-check mr-1 text-xs"></i>
                        <span>{{ $persentase }}% dari total karyawan</span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Status</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $jumlahKaryawan > 0 ? 'Aktif' : 'Non-Aktif' }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-chart-bar text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-purple-600 text-sm">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        <span>{{ $jumlahKaryawan > 0 ? 'Memiliki karyawan' : 'Tidak ada karyawan' }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <form id="editDepartemenForm" action="{{ route('departemen.update', $departemen->kode_dept) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Kolom 1: Informasi Departemen -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                                    <i class="fas fa-info-circle mr-2 text-primary"></i>Informasi Departemen
                                </h3>

                                <!-- Kode Departemen -->
                                <div>
                                    <label for="kode_dept" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-code mr-2 text-primary"></i>Kode Departemen
                                    </label>
                                    <input type="text" id="kode_dept" name="kode_dept"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 bg-gray-100 font-mono"
                                        placeholder="Masukkan kode departemen" maxlength="10"
                                        value="{{ old('kode_dept', $departemen->kode_dept) }}" readonly>
                                    <div class="text-xs text-gray-500 mt-1">Kode departemen tidak dapat diubah</div>
                                    <div id="kode_dept_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>

                                <!-- Nama Departemen -->
                                <div>
                                    <label for="nama_dept" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-building mr-2 text-primary"></i>Nama Departemen
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <input type="text" id="nama_dept" name="nama_dept"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                        placeholder="Masukkan nama departemen" maxlength="50"
                                        value="{{ old('nama_dept', $departemen->nama_dept) }}">
                                    <div class="text-xs text-gray-500 mt-1">Maksimal 50 karakter, hanya huruf dan spasi</div>
                                    <div id="nama_dept_error" class="error-message hidden text-red-600 text-sm mt-1"></div>
                                </div>
                            </div>

                            <!-- Kolom 2: Informasi Tambahan -->
                            <div class="space-y-6">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                                    <i class="fas fa-chart-bar mr-2 text-primary"></i>Statistik & Informasi
                                </h3>

                                <!-- Info Box: Jumlah Karyawan -->
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="bg-blue-100 p-3 rounded-lg mr-4">
                                            <i class="fas fa-users text-blue-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-blue-800">Jumlah Karyawan</h4>
                                            <p class="text-2xl font-bold text-blue-900">{{ $jumlahKaryawan }}</p>
                                            <p class="text-sm text-blue-600 mt-1">karyawan terdaftar</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Info Box: Persentase -->
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="bg-green-100 p-3 rounded-lg mr-4">
                                            <i class="fas fa-chart-pie text-green-600 text-xl"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-green-800">Persentase dari Total</h4>
                                            <p class="text-2xl font-bold text-green-900">{{ $persentase }}%</p>
                                            <p class="text-sm text-green-600 mt-1">dari seluruh karyawan</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Warning jika ada karyawan -->
                                @if($jumlahKaryawan > 0)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-start">
                                        <div class="bg-yellow-100 p-2 rounded-lg mr-3 mt-1">
                                            <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-yellow-800">Perhatian</h4>
                                            <p class="text-sm text-yellow-700 mt-1">
                                                Perubahan nama departemen akan mempengaruhi {{ $jumlahKaryawan }} karyawan yang terdaftar di departemen ini.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Required Fields Note -->
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <p class="text-sm text-blue-700 flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Field dengan tanda <span class="text-red-500 ml-1">*</span> wajib diisi
                            </p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-between items-center mt-8 pt-6 border-t border-gray-200">
                            <div class="flex space-x-3">
                                <a href="{{ route('departemen.index') }}"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    Kembali ke Daftar
                                </a>
                                <button type="button" onclick="showDetailModal()"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center">
                                    <i class="fas fa-eye mr-2"></i>
                                    Lihat Detail Lengkap
                                </button>
                            </div>
                            <div class="flex space-x-3">
                                <button type="button" onclick="resetForm()"
                                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-redo mr-2"></i>Reset
                                </button>
                                <button type="submit"
                                    class="px-8 py-3 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center shadow-lg shadow-blue-200">
                                    <i class="fas fa-save mr-2"></i>
                                    <span>Update Data Departemen</span>
                                    <div id="loadingSpinner" class="ml-2 hidden">
                                        <i class="fas fa-spinner fa-spin"></i>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Success Modal -->
            @if (session('success'))
                <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-2xl p-6 max-w-md mx-4 text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-check text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Sukses!</h3>
                        <p class="text-gray-600 mb-6">{{ session('success') }}</p>
                        <div class="flex space-x-3">
                            <a href="{{ route('departemen.edit', $departemen->kode_dept) }}"
                                class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                Edit Lagi
                            </a>
                            <a href="{{ route('departemen.index') }}"
                                class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Lihat Daftar
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Detail Departemen Modal -->
            <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0">
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-2xl font-bold">Detail Departemen - {{ $departemen->nama_dept }}</h2>
                                <p class="text-blue-100 mt-1">Informasi lengkap data departemen</p>
                            </div>
                            <button onclick="closeDetailModal()" class="text-white hover:text-blue-200 transition-colors duration-200 p-2 rounded-full hover:bg-white/10">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-6 overflow-y-auto max-h-[calc(90vh-200px)]">
                        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                            <!-- Stats Overview -->
                            <div class="lg:col-span-1 space-y-4">
                                <!-- Departemen Info Card -->
                                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-blue-500 p-3 rounded-lg">
                                            <i class="fas fa-sitemap text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Departemen</h3>
                                            <p class="text-2xl font-bold text-gray-900">{{ $departemen->nama_dept }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Employee Count Card -->
                                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-green-500 p-3 rounded-lg">
                                            <i class="fas fa-users text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Total Karyawan</h3>
                                            <p class="text-2xl font-bold text-gray-900">{{ $jumlahKaryawan }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Percentage Card -->
                                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-purple-500 p-3 rounded-lg">
                                            <i class="fas fa-chart-pie text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Persentase</h3>
                                            <p class="text-2xl font-bold text-gray-900">{{ $persentase }}%</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Card -->
                                <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="bg-orange-500 p-3 rounded-lg">
                                            <i class="fas fa-chart-bar text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-800">Status</h3>
                                            <p class="text-lg font-bold {{ $jumlahKaryawan > 0 ? 'text-green-600' : 'text-gray-600' }}">
                                                {{ $jumlahKaryawan > 0 ? 'Aktif' : 'Tidak Ada Karyawan' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Employee List -->
                            <div class="lg:col-span-3">
                                <div class="bg-white rounded-lg border border-gray-200">
                                    <!-- Table Header -->
                                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                                        <div class="flex justify-between items-center">
                                            <div>
                                                <h3 class="text-lg font-semibold text-gray-800">Daftar Karyawan</h3>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    {{ $jumlahKaryawan }} karyawan terdaftar di departemen ini
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Table Container -->
                                    <div class="p-4">
                                        @php
                                            $karyawanList = DB::table('karyawan')
                                                ->where('kode_dept', $departemen->kode_dept)
                                                ->select('nik', 'nama_lengkap', 'jabatan')
                                                ->get();
                                        @endphp

                                        @if($karyawanList->count() > 0)
                                            <div class="overflow-x-auto max-h-80">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gray-50 sticky top-0">
                                                        <tr>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
                                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach($karyawanList as $karyawan)
                                                            <tr class="hover:bg-gray-50 transition-colors duration-150 {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                                                                <td class="px-4 py-3 whitespace-nowrap text-sm font-mono text-gray-900">{{ $karyawan->nik }}</td>
                                                                <td class="px-4 py-3 whitespace-nowrap">
                                                                    <div class="text-sm font-medium text-gray-900">{{ $karyawan->nama_lengkap }}</div>
                                                                </td>
                                                                <td class="px-4 py-3 whitespace-nowrap">
                                                                    <div class="text-sm text-gray-900">{{ $karyawan->jabatan }}</div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            
                                            <!-- Summary -->
                                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                                <div class="flex items-center justify-between text-sm">
                                                    <span class="text-blue-700 font-medium">
                                                        <i class="fas fa-info-circle mr-2"></i>
                                                        Total {{ $jumlahKaryawan }} karyawan
                                                    </span>
                                                    <span class="text-blue-600">
                                                        @if($jumlahKaryawan > 10)
                                                            Gunakan scroll untuk melihat semua data
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="text-center p-8 text-gray-500">
                                                <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                                                <p class="text-lg font-medium">Tidak ada karyawan</p>
                                                <p class="text-sm mt-1">Belum ada karyawan yang terdaftar di departemen ini</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="border-t bg-gray-50 px-6 py-4">
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                <i class="fas fa-database mr-1"></i>
                                Data diperbarui: {{ now()->format('d F Y H:i') }}
                            </div>
                            <div class="flex space-x-3">
                                <button onclick="closeDetailModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                                    <i class="fas fa-times"></i>
                                    <span>Tutup</span>
                                </button>
                                <a href="{{ route('karyawan', ['department' => $departemen->nama_dept]) }}" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
                                    <i class="fas fa-users"></i>
                                    <span>Lihat Karyawan</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div class="bg-white rounded-2xl p-6 max-w-md mx-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">Hapus Departemen?</h3>
                    <p class="text-gray-600 mb-6 text-center">
                        Apakah Anda yakin ingin menghapus departemen <strong>{{ $departemen->nama_dept }}</strong>?
                        <br><br>
                        @if($jumlahKaryawan > 0)
                            <span class="text-red-600 font-medium">
                                Tidak dapat menghapus karena masih ada {{ $jumlahKaryawan }} karyawan di departemen ini!
                            </span>
                        @else
                            <span class="text-red-600 font-medium">Tindakan ini tidak dapat dibatalkan!</span>
                        @endif
                    </p>
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeDeleteModal()"
                            class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            Batal
                        </button>
                        @if($jumlahKaryawan == 0)
                        <form action="{{ route('departemen.destroy', $departemen->kode_dept) }}" method="POST" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                Ya, Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .required::after {
            content: " *";
            color: #ef4444;
        }

        input:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Style untuk error */
        .border-red-500 {
            border-color: #ef4444 !important;
        }

        .error-message {
            display: block;
        }

        /* Animasi untuk modal */
        #detailModal {
            transition: all 0.3s ease;
        }

        #detailModal .bg-white {
            transition: all 0.3s ease;
        }

        /* Custom scrollbar untuk tabel */
        #detailModal .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        #detailModal .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #detailModal .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        #detailModal .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tampilkan error dari server jika ada
            displayServerErrors();

            // Validasi real-time untuk Nama Departemen (hanya huruf dan spasi)
            const namaDeptInput = document.getElementById('nama_dept');
            if (namaDeptInput) {
                namaDeptInput.addEventListener('input', function(e) {
                    // Hanya huruf dan spasi
                    this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
                    if (this.value.length > 50) {
                        this.value = this.value.substring(0, 50);
                    }
                    validateField('nama_dept');
                });

                namaDeptInput.addEventListener('blur', function() {
                    validateField('nama_dept');
                });
            }

            // Form submission dengan validasi custom
            const form = document.getElementById('editDepartemenForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault(); // Selalu prevent default dulu

                    // Validasi semua field sebelum submit
                    const isValid = validateAllFields();
                    
                    if (isValid) {
                        const submitButton = this.querySelector('button[type="submit"]');
                        const loadingSpinner = document.getElementById('loadingSpinner');

                        submitButton.disabled = true;
                        loadingSpinner.classList.remove('hidden');

                        // Submit form secara manual
                        this.submit();
                    }
                });
            }

            // Auto-close success modal
            const successModal = document.getElementById('successModal');
            if (successModal) {
                setTimeout(() => {
                    successModal.remove();
                }, 5000);
            }
        });

        function validateAllFields() {
            let isValid = true;

            // Validasi Nama Departemen
            if (!validateField('nama_dept')) {
                isValid = false;
            }

            return isValid;
        }

        function validateField(field) {
            const input = document.getElementById(field);
            let value = input.value.trim();
            let isValid = true;
            let message = '';

            switch (field) {
                case 'nama_dept':
                    if (value === '') {
                        message = 'Nama departemen wajib diisi';
                        isValid = false;
                    } else if (value.length > 50) {
                        message = 'Nama departemen maksimal 50 karakter';
                        isValid = false;
                    } else if (!/^[a-zA-Z\s]+$/.test(value)) {
                        message = 'Nama departemen hanya boleh berisi huruf dan spasi';
                        isValid = false;
                    }
                    break;
            }

            if (!isValid) {
                showError(field, message);
            } else {
                clearError(field);
            }

            return isValid;
        }

        function displayServerErrors() {
            // Dapatkan semua error dari Laravel
            const errors = @json($errors->getMessages());

            // Tampilkan error untuk setiap field
            for (const [field, messages] of Object.entries(errors)) {
                if (messages.length > 0) {
                    showError(field, messages[0]);
                }
            }
        }

        function showError(field, message) {
            // Tambahkan border merah ke input
            const input = document.getElementById(field);
            if (input) {
                input.classList.add('border-red-500');
                input.classList.remove('border-gray-300');
            }

            // Tampilkan pesan error
            const errorElement = document.getElementById(field + '_error');
            if (errorElement) {
                errorElement.textContent = message;
                errorElement.classList.remove('hidden');
            }
        }

        function clearError(field) {
            // Hapus border merah dari input
            const input = document.getElementById(field);
            if (input) {
                input.classList.remove('border-red-500');
                input.classList.add('border-gray-300');
            }

            // Sembunyikan pesan error
            const errorElement = document.getElementById(field + '_error');
            if (errorElement) {
                errorElement.textContent = '';
                errorElement.classList.add('hidden');
            }
        }

        function resetForm() {
            // Reset form ke nilai semula (data dari database)
            document.getElementById('nama_dept').value = '{{ $departemen->nama_dept }}';

            // Clear semua error
            const fields = ['nama_dept'];
            fields.forEach(field => clearError(field));
        }

        function showDetailModal() {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 50);
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');

            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        function confirmDelete() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
        }

        // Close modal ketika klik di luar konten
        document.addEventListener('click', function(e) {
            const detailModal = document.getElementById('detailModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (e.target === detailModal) {
                closeDetailModal();
            }
            if (e.target === deleteModal) {
                closeDeleteModal();
            }
        });

        // Close modal dengan ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDetailModal();
                closeDeleteModal();
            }
        });
    </script>
@endsection