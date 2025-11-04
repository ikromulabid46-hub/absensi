@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center">
                    <!-- Search bisa ditambahkan nanti -->
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Notifikasi dan profil user -->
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
                                class="text-gray-700 font-medium group-hover:text-primary transition-colors duration-300">
                                {{ Auth::guard('user')->user()->name ?? 'Admin' }}
                            </span>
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
                            <h1 class="text-3xl font-bold mb-2">Monitoring Presensi</h1>
                            <p class="text-blue-100">Pantau data presensi karyawan dengan mudah</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-calendar-check text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8" id="statsContainer">
                <!-- Stats akan diisi oleh JavaScript -->
                <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-primary">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Data</p>
                            <p class="text-2xl font-bold text-gray-800" id="totalData">0</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-database text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-4">
                            <label for="tanggal" class="text-sm font-medium text-gray-700">Tanggal:</label>
                            <div class="relative">
                                <input type="date" id="tanggal" name="tanggal" value="{{ date('Y-m-d') }}"
                                    class="py-2 px-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-4">
                            <label for="perPage" class="text-sm font-medium text-gray-700">Data per Halaman:</label>
                            <div class="relative">
                                <select id="perPage" name="perPage"
                                    class="py-2 px-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="5">5</option>
                                    <option value="10" selected>10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Data Presensi</h3>
                            <p class="text-sm text-gray-600" id="tanggalInfo">Tanggal: {{ date('d F Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Table Wrapper untuk Scroll Horizontal -->
                <div class="table-container">
                    <div class="min-w-full inline-block align-middle">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="col-no px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        No</th>
                                    <th
                                        class="col-nik px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        NIK</th>
                                    <th
                                        class="col-nama px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama Karyawan</th>
                                    <th
                                        class="col-dept px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Departemen</th>
                                    <th
                                        class="col-jam px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jam Masuk</th>
                                    <th
                                        class="col-foto px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Foto Masuk</th>
                                    <th
                                        class="col-jam px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jam Pulang</th>
                                    <th
                                        class="col-foto px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Foto Pulang</th>
                                    <th
                                        class="col-keterangan px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Keterangan</th>
                                    <th
                                        class="col-aksi px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tabelBody" class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td colspan="10" class="px-6 py-8 text-center text-sm text-gray-500">
                                        <i class="fas fa-calendar-day text-3xl text-gray-300 mb-2"></i>
                                        <p>Pilih tanggal untuk melihat data presensi</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <!-- Pagination akan dimuat di sini -->
                </div>
            </div>

            <!-- Quick Stats Footer -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-xl p-6 border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Status Presensi</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2" id="statusPresensi">-</p>
                            <p class="text-sm text-gray-600" id="statusDetail">Memuat data...</p>
                        </div>
                        <div class="bg-blue-500 p-3 rounded-lg">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-xl p-6 border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Rata-rata Kehadiran</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2" id="avgAttendance">0%</p>
                            <p class="text-sm text-gray-600">per hari</p>
                        </div>
                        <div class="bg-green-500 p-3 rounded-lg">
                            <i class="fas fa-chart-pie text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-violet-100 rounded-xl p-6 border border-purple-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Data Diperbarui</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ now()->format('d M Y') }}</p>
                            <p class="text-sm text-gray-600">Terakhir update</p>
                        </div>
                        <div class="bg-purple-500 p-3 rounded-lg">
                            <i class="fas fa-calendar-alt text-white text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner"
        class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
            <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-blue-500 mx-auto"></div>
            <p class="text-center text-white mt-4">Memuat data presensi...</p>
        </div>
    </div>

    <style>
        /* Hilangkan scroll horizontal pada halaman */
        html, body {
            overflow-x: hidden;
        }

        .main-content {
            overflow-x: hidden;
        }

        /* Pastikan main content memiliki margin yang cukup */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            transition: all 0.3s ease;
        }

        /* Jika sidebar collapsed */
        .sidebar-collapsed .main-content {
            margin-left: 70px;
            width: calc(100% - 70px);
        }

        /* Container table yang responsive */
        .table-container {
            width: 100%;
            overflow-x: auto;
            position: relative;
        }

        /* Pastikan tabel memiliki lebar yang cukup */
        table {
            min-width: 1200px;
            width: 100%;
            table-layout: auto;
        }

        /* Header tabel yang sticky */
        th {
            position: sticky;
            top: 0;
            background: linear-gradient(to bottom, #f9fafb, #f3f4f6);
            z-index: 20;
        }

        /* Kolom dengan lebar spesifik */
        .col-no { width: 60px; min-width: 60px; }
        .col-nik { width: 100px; min-width: 100px; }
        .col-nama { width: 200px; min-width: 200px; }
        .col-dept { width: 180px; min-width: 180px; }
        .col-jam { width: 100px; min-width: 100px; }
        .col-foto { width: 120px; min-width: 120px; }
        .col-keterangan { width: 130px; min-width: 130px; }
        .col-aksi { width: 120px; min-width: 120px; }

        /* Responsive design */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar-mobile-open .sidebar {
                transform: translateX(0);
            }
            
            table {
                min-width: 100%;
            }
        }

        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background-color: #EF4444;
            border-radius: 50%;
        }

        .foto-presensi {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .foto-presensi:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Pagination Styles */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pagination-info {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            color: #374151;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
            min-width: 40px;
            text-align: center;
        }

        .page-link:hover:not(.disabled):not(.active) {
            background-color: #f3f4f6;
            border-color: #9ca3af;
        }

        .page-link.active {
            background-color: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }

        .page-link.disabled {
            color: #9ca3af;
            cursor: not-allowed;
            background-color: #f9fafb;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM Content Loaded - Monitoring Presensi');
            
            const tanggalInput = document.getElementById('tanggal');
            const perPageSelect = document.getElementById('perPage');
            const tabelBody = document.getElementById('tabelBody');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const tanggalInfo = document.getElementById('tanggalInfo');
            const paginationContainer = document.getElementById('paginationContainer');
            const totalDataElement = document.getElementById('totalData');
            const statusPresensi = document.getElementById('statusPresensi');
            const statusDetail = document.getElementById('statusDetail');
            const avgAttendance = document.getElementById('avgAttendance');

            let currentPage = 1;
            let currentTanggal = tanggalInput.value;
            let currentPerPage = perPageSelect.value;
            let totalRecords = 0;
            let lastPage = 1;

            // Event ketika tanggal berubah
            tanggalInput.addEventListener('change', function() {
                currentTanggal = this.value;
                currentPage = 1;
                if (currentTanggal) {
                    updateTanggalInfo(currentTanggal);
                    loadPresensi(currentTanggal, currentPage, currentPerPage);
                }
            });

            // Event ketika perPage berubah
            perPageSelect.addEventListener('change', function() {
                currentPerPage = this.value;
                currentPage = 1;
                loadPresensi(currentTanggal, currentPage, currentPerPage);
            });

            // Load data presensi untuk tanggal hari ini saat pertama kali halaman dimuat
            const today = new Date().toISOString().split('T')[0];
            currentTanggal = today;
            updateTanggalInfo(currentTanggal);
            loadPresensi(currentTanggal, currentPage, currentPerPage);

            // Fungsi untuk update tanggal info
            function updateTanggalInfo(tanggal) {
                const dateObj = new Date(tanggal);
                const options = {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                tanggalInfo.textContent = 'Tanggal: ' + dateObj.toLocaleDateString('id-ID', options);
            }

            // Fungsi untuk memuat data presensi
            function loadPresensi(tanggal, page, perPage) {
                console.log('Loading presensi data...');
                loadingSpinner.classList.remove('hidden');
                tabelBody.innerHTML =
                    '<tr><td colspan="10" class="px-6 py-8 text-center text-sm text-gray-500"><i class="fas fa-spinner fa-spin text-2xl text-blue-500 mb-2"></i><p>Memuat data presensi...</p></td></tr>';
                paginationContainer.innerHTML = '';

                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('tanggal', tanggal);
                formData.append('page', page);
                formData.append('perPage', perPage);

                fetch('{{ route('getpresensi') }}', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.status);
                        }
                        return response.json();
                    })
                    .then(data => {
                        loadingSpinner.classList.add('hidden');

                        // Update tabel body dengan HTML dari response
                        tabelBody.innerHTML = data.html;

                        // Update informasi pagination
                        if (data.pagination) {
                            totalRecords = data.pagination.total;
                            lastPage = data.pagination.last_page;
                            currentPage = data.pagination.current_page;

                            // Update total data
                            totalDataElement.textContent = totalRecords;

                            // Buat pagination
                            createPagination(data.pagination);
                        }

                        // Update statistics
                        updateStatistics();

                    })
                    .catch(error => {
                        console.error('Error loading presensi:', error);
                        loadingSpinner.classList.add('hidden');
                        tabelBody.innerHTML = `
                        <tr>
                            <td colspan="10" class="px-6 py-8 text-center text-sm text-red-500">
                                <i class="fas fa-exclamation-triangle text-2xl text-red-500 mb-2"></i>
                                <p>Terjadi kesalahan saat memuat data</p>
                                <p class="text-xs mt-2">${error.message}</p>
                            </td>
                        </tr>
                    `;
                        paginationContainer.innerHTML = '';
                    });
            }

            // Fungsi untuk membuat pagination dengan tombol
            function createPagination(pagination) {
                const {
                    current_page,
                    last_page,
                    total,
                    from,
                    to
                } = pagination;

                if (total > 0) {
                    let paginationHTML = `
                        <div class="pagination">
                            <div class="pagination-info">
                                Menampilkan ${from} - ${to} dari ${total} data
                            </div>
                            <div class="pagination-links">
                    `;

                    // Tombol Previous
                    if (current_page > 1) {
                        paginationHTML +=
                            `<a class="page-link" href="#" data-page="${current_page - 1}">&laquo; Sebelumnya</a>`;
                    } else {
                        paginationHTML += `<span class="page-link disabled">&laquo; Sebelumnya</span>`;
                    }

                    // Nomor halaman
                    for (let i = 1; i <= last_page; i++) {
                        if (i === current_page) {
                            paginationHTML += `<span class="page-link active">${i}</span>`;
                        } else {
                            paginationHTML += `<a class="page-link" href="#" data-page="${i}">${i}</a>`;
                        }
                    }

                    // Tombol Next
                    if (current_page < last_page) {
                        paginationHTML +=
                            `<a class="page-link" href="#" data-page="${current_page + 1}">Selanjutnya &raquo;</a>`;
                    } else {
                        paginationHTML += `<span class="page-link disabled">Selanjutnya &raquo;</span>`;
                    }

                    paginationHTML += `
                            </div>
                        </div>
                    `;

                    paginationContainer.innerHTML = paginationHTML;

                    // Attach event listeners untuk pagination
                    attachPaginationEvents();
                } else {
                    paginationContainer.innerHTML = '';
                }
            }

            // Fungsi untuk update statistik
            function updateStatistics() {
                const rows = tabelBody.querySelectorAll('tr');
                let totalData = 0;
                let totalTepatWaktu = 0;
                let totalTerlambat = 0;

                rows.forEach(row => {
                    if (row.cells.length > 1 &&
                        !row.textContent.includes('Tidak ada data') &&
                        !row.textContent.includes('kesalahan') &&
                        !row.textContent.includes('Memuat')) {
                        totalData++;

                        // Cek keterangan
                        const keteranganCell = row.cells[8];
                        if (keteranganCell) {
                            const keterangan = keteranganCell.textContent;
                            if (keterangan.includes('Tepat Waktu')) {
                                totalTepatWaktu++;
                            } else if (keterangan.includes('Terlambat')) {
                                totalTerlambat++;
                            }
                        }
                    }
                });

                // Update UI
                if (totalData > 0) {
                    const persenTepatWaktu = Math.round((totalTepatWaktu / totalData) * 100);
                    statusPresensi.textContent = `${persenTepatWaktu}% Tepat Waktu`;
                    statusDetail.textContent = `${totalTepatWaktu} tepat waktu, ${totalTerlambat} terlambat`;
                    avgAttendance.textContent = `${persenTepatWaktu}%`;
                } else {
                    statusPresensi.textContent = 'Tidak ada data';
                    statusDetail.textContent = 'Tidak ada data presensi untuk tanggal ini';
                    avgAttendance.textContent = '0%';
                }
            }

            // Fungsi untuk menangani klik pada link pagination
            function attachPaginationEvents() {
                const pageLinks = paginationContainer.querySelectorAll('.page-link[data-page]');
                pageLinks.forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const page = this.getAttribute('data-page');
                        if (page) {
                            currentPage = parseInt(page);
                            loadPresensi(currentTanggal, currentPage, currentPerPage);
                        }
                    });
                });
            }
        });
    </script>
@endsection