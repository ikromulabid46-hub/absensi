@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center">
                    <input type="text" placeholder="Cari..."
                        class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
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
            <!-- Page Header dengan Gradient -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">Data Departemen</h1>
                            <p class="text-blue-100">Kelola data seluruh departemen perusahaan dengan mudah</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-sitemap text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-primary hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Departemen</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $totalDepartemen }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-sitemap text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-green-600 text-sm">
                        <i class="fas fa-building mr-1"></i>
                        <span>Semua departemen</span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Total Karyawan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $totalKaryawan }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-users text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-green-600 text-sm">
                        <i class="fas fa-user-check mr-1 text-xs"></i>
                        <span>Semua departemen</span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Rata-rata per Dept</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $avgEmployeesPerDept }}</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-chart-pie text-orange-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-orange-600 text-sm">
                        <i class="fas fa-calculator mr-1"></i>
                        <span>karyawan per departemen</span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Terbanyak Karyawan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $mostEmployeesDept->nama_dept ?? 'N/A' }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-trophy text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-purple-600 text-sm">
                        <i class="fas fa-users mr-1"></i>
                        <span>{{ $mostEmployeesDept->total_karyawan ?? 0 }} karyawan</span>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('departemen.create') }}"
                            class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Departemen</span>
                        </a>
                        <button
                            class="border border-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-50 transition-colors duration-300 flex items-center space-x-2">
                            <i class="fas fa-file-export"></i>
                            <span>Export</span>
                        </button>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="flex space-x-2">
                            <button
                                class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button
                                class="p-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-300">
                                <i class="fas fa-list"></i>
                            </button>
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
                            <h3 class="text-lg font-semibold text-gray-800">Daftar Departemen</h3>
                            <p class="text-sm text-gray-500 mt-1">Total {{ $totalDepartemen }} departemen terdaftar</p>
                        </div>

                        <!-- Search Box -->
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                                placeholder="Cari departemen..."
                                class="pl-10 pr-4 py-2 w-64 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-300"
                                autocomplete="off">
                            @if (request('search'))
                                <button id="clear-search" class="absolute right-3 top-3 text-gray-400 hover:text-gray-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'kode_dept', 'direction' => request('direction') == 'asc' && request('sort') == 'kode_dept' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>No</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'kode_dept' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'kode_dept' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'kode_dept', 'direction' => request('direction') == 'asc' && request('sort') == 'kode_dept' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>Kode Dept</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'kode_dept' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'kode_dept' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nama_dept', 'direction' => request('direction') == 'asc' && request('sort') == 'nama_dept' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>Nama Departemen</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'nama_dept' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'nama_dept' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Jumlah Karyawan
                                </th>
                                <th
                                    class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                            @foreach ($departemen as $d)
                                @php
                                    $jumlahKaryawan = DB::table('karyawan')->where('kode_dept', $d->kode_dept)->count();
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ ($departemen->currentPage() - 1) * $departemen->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">
                                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md font-semibold">
                                            {{ $d->kode_dept }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $d->nama_dept }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <span class="text-sm text-gray-900 font-semibold mr-2">
                                                {{ $jumlahKaryawan }}
                                            </span>
                                            <span class="text-xs text-gray-500">karyawan</span>
                                            @if ($jumlahKaryawan > 0)
                                                <span class="ml-2 text-green-600">
                                                    <i class="fas fa-users"></i>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('departemen.edit', $d->kode_dept) }}"
                                                class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="showDetail('{{ $d->kode_dept }}')"
                                                class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan <span class="font-medium">{{ $departemen->firstItem() }}</span>
                            hingga <span class="font-medium">{{ $departemen->lastItem() }}</span>
                            dari <span class="font-medium">{{ $departemen->total() }}</span> hasil
                        </div>
                        <div class="flex space-x-2">
                            <!-- Previous Page -->
                            @if ($departemen->onFirstPage())
                                <span class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $departemen->previousPageUrl() }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}"
                                    class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($departemen->getUrlRange(1, $departemen->lastPage()) as $page => $url)
                                @if ($page == $departemen->currentPage())
                                    <span class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}"
                                        class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors duration-200">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next Page --}}
                            @if ($departemen->hasMorePages())
                                <a href="{{ $departemen->nextPageUrl() }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}"
                                    class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-chevron-right"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Footer -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-xl p-6 border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Departemen Terbesar</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                {{ $mostEmployeesDept->nama_dept ?? 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-600">{{ $mostEmployeesDept->total_karyawan ?? 0 }} karyawan</p>
                        </div>
                        <div class="bg-blue-500 p-3 rounded-lg">
                            <i class="fas fa-trophy text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-xl p-6 border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Kepadatan</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2">{{ $avgEmployeesPerDept }}</p>
                            <p class="text-sm text-gray-600">rata-rata karyawan per dept</p>
                        </div>
                        <div class="bg-green-500 p-3 rounded-lg">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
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

            <!-- Detail Departemen Modal -->
            <div id="detailModal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div
                    class="bg-white rounded-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0">
                    <!-- Modal content akan diisi via JavaScript -->
                </div>
            </div>
        </main>
    </div>

    <style>
        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 8px;
            height: 8px;
            background-color: #EF4444;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.5);
                opacity: 0.7;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        table {
            border-collapse: separate;
            border-spacing: 0;
        }

        th {
            background: linear-gradient(to bottom, #f9fafb, #f3f4f6);
        }

        tr:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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

        /* Sticky header untuk tabel */
        #detailModal thead th {
            position: sticky;
            top: 0;
            background: #f9fafb;
            z-index: 10;
        }

        /* Hover effect untuk tabel rows */
        #detailModal tbody tr {
            transition: all 0.2s ease;
        }

        #detailModal tbody tr:hover {
            background-color: #f8fafc !important;
            transform: translateX(2px);
        }

        /* Responsive design improvements */
        @media (max-width: 1024px) {
            #detailModal .bg-white {
                margin: 1rem;
                width: calc(100% - 2rem);
            }

            #detailModal .grid-cols-1.lg\\:grid-cols-4 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    {{-- SweetAlert untuk konfirmasi delete --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const tableBody = document.getElementById('table-body');
            let searchTimeout;

            // Real-time search functionality
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const searchTerm = this.value.trim();

                searchTimeout = setTimeout(() => {
                    if (searchTerm.length >= 2 || searchTerm.length === 0) {
                        performSearch(searchTerm);
                    }
                }, 500);
            });

            // Clear search functionality
            document.addEventListener('click', function(e) {
                if (e.target.id === 'clear-search' || e.target.closest('#clear-search')) {
                    searchInput.value = '';
                    performSearch('');
                }
            });

            // Enter key to search
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch(this.value.trim());
                }
            });

            function performSearch(searchTerm) {
                const currentUrl = new URL(window.location.href);
                const searchParams = new URLSearchParams(currentUrl.search);

                // Handle search term
                if (searchTerm) {
                    searchParams.set('search', searchTerm);
                } else {
                    searchParams.delete('search');
                }

                // Reset to page 1 when filtering
                searchParams.set('page', '1');

                // Add loading state
                tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center">
                        <div class="flex justify-center items-center">
                            <i class="fas fa-spinner fa-spin text-2xl text-primary mr-3"></i>
                            <span class="text-gray-600">Memuat data...</span>
                        </div>
                    </td>
                </tr>
            `;

                // Update URL without page reload using History API
                const newUrl = `${currentUrl.pathname}?${searchParams.toString()}`;
                history.pushState({}, '', newUrl);

                // Fetch new data
                fetch(newUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newTableBody = doc.getElementById('table-body');
                        const newPagination = doc.querySelector(
                            '.px-6.py-4.border-t.border-gray-200.bg-gray-50');

                        if (newTableBody) {
                            tableBody.innerHTML = newTableBody.innerHTML;
                        }

                        if (newPagination) {
                            const existingPagination = document.querySelector(
                                '.px-6.py-4.border-t.border-gray-200.bg-gray-50');
                            if (existingPagination && newPagination) {
                                existingPagination.innerHTML = newPagination.innerHTML;
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-red-600">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Terjadi kesalahan saat memuat data
                        </td>
                    </tr>
                `;
                    });
            }
        });

        function confirmDelete(kode_dept, nama) {
            Swal.fire({
                title: 'Hapus Data Departemen?',
                html: `Apakah Anda yakin ingin menghapus departemen <strong>${nama}</strong> (Kode: ${kode_dept})?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form jika konfirmasi
                    const form = document.querySelector(`form[action="{{ url('departemen') }}/${kode_dept}"`);
                    if (form) {
                        form.submit();
                    }
                }
            });
        }

        // Handle success/error messages from controller
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        // Fungsi untuk menampilkan modal detail departemen
        async function showDetail(kode_dept) {
            try {
                console.log('Fetching detail for:', kode_dept);

                const modal = document.getElementById('detailModal');
                const modalContent = modal.querySelector('.bg-white');

                // Reset modal content ke loading state
                modalContent.innerHTML = `
            <div class="flex items-center justify-center p-12">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-3xl text-primary mb-3"></i>
                    <p class="text-gray-600">Memuat data departemen...</p>
                </div>
            </div>
        `;

                // Tampilkan modal dengan animasi
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 50);

                // Fetch data dari API - gunakan route yang benar
                const response = await fetch(`/departemen/${kode_dept}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                console.log('Response status:', response.status);

                if (!response.ok) {
                    // Jika response tidak ok, coba parse error message
                    let errorMessage = 'Network response was not ok';
                    try {
                        const errorData = await response.json();
                        errorMessage = errorData.message || errorMessage;
                    } catch (e) {
                        // Jika tidak bisa parse JSON, gunakan status text
                        errorMessage = `${response.status} - ${response.statusText}`;
                    }
                    throw new Error(errorMessage);
                }

                const result = await response.json();
                console.log('API Response:', result);

                if (!result.success) {
                    throw new Error(result.message || 'Gagal memuat data');
                }

                // Render modal content dengan data
                renderModalContent(result.data);

            } catch (error) {
                console.error('Error fetching detail:', error);
                showErrorModal(error.message);
            }
        }

        // Fungsi untuk render konten modal departemen
        function renderModalContent(data) {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');

            // Format daftar karyawan - menggunakan tabel untuk data banyak
            let karyawanHTML = '';
            if (data.karyawan && data.karyawan.length > 0) {
                karyawanHTML = `
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIK</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Karyawan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jabatan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        ${data.karyawan.map((karyawan, index) => `
                                    <tr class="hover:bg-gray-50 transition-colors duration-150 ${index % 2 === 0 ? 'bg-white' : 'bg-gray-50'}">
                                        <td class="px-4 py-3 whitespace-nowrap text-sm font-mono text-gray-900">${karyawan.nik}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">${karyawan.nama_lengkap}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">${karyawan.jabatan}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-sm">
                                            <button onclick="viewEmployeeDetail('${karyawan.nik}')" 
                                                    class="text-blue-600 hover:text-blue-900 px-2 py-1 rounded hover:bg-blue-50 transition-colors duration-200"
                                                    title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `).join('')}
                    </tbody>
                </table>
            </div>
            
            <!-- Summary -->
            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-blue-700 font-medium">
                        <i class="fas fa-info-circle mr-2"></i>
                        Total ${data.jumlah_karyawan} karyawan
                    </span>
                    <span class="text-blue-600">
                        ${data.jumlah_karyawan > 10 ? 'Gunakan scroll untuk melihat semua data' : ''}
                    </span>
                </div>
            </div>
        `;
            } else {
                karyawanHTML = `
            <div class="text-center p-8 text-gray-500">
                <i class="fas fa-users text-4xl mb-3 text-gray-300"></i>
                <p class="text-lg font-medium">Tidak ada karyawan</p>
                <p class="text-sm mt-1">Belum ada karyawan yang terdaftar di departemen ini</p>
            </div>
        `;
            }

            // Buat HTML untuk modal content
            modalContent.innerHTML = `
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white">
            <div class="flex justify-between items-center">
                <div class="flex-1">
                    <h2 class="text-2xl font-bold">${data.nama_dept}</h2>
                    <div class="flex items-center mt-2 space-x-4">
                        <span class="text-blue-100 flex items-center">
                            <i class="fas fa-code mr-2"></i>
                            Kode: ${data.kode_dept}
                        </span>
                        <span class="text-blue-100 flex items-center">
                            <i class="fas fa-users mr-2"></i>
                            ${data.jumlah_karyawan} Karyawan
                        </span>
                    </div>
                </div>
                <button onclick="closeDetailModal()" class="text-white hover:text-blue-200 transition-colors duration-200 p-2 rounded-full hover:bg-white/10 ml-4">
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
                                <p class="text-2xl font-bold text-gray-900">${data.nama_dept}</p>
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
                                <p class="text-2xl font-bold text-gray-900">${data.jumlah_karyawan}</p>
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
                                <p class="text-2xl font-bold text-gray-900">
                                    ${data.jumlah_karyawan > 0 ? 
                                        Math.round((data.jumlah_karyawan / {{ $totalKaryawan }}) * 100) : 0
                                    }%
                                </p>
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
                                <p class="text-lg font-bold ${data.jumlah_karyawan > 0 ? 'text-green-600' : 'text-gray-600'}">
                                    ${data.jumlah_karyawan > 0 ? 'Aktif' : 'Tidak Ada Karyawan'}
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
                                        ${data.jumlah_karyawan} karyawan terdaftar di departemen ini
                                    </p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <div class="relative">
                                        <i class="fas fa-search absolute left-3 top-2 text-gray-400"></i>
                                        <input type="text" 
                                               placeholder="Cari karyawan..." 
                                               class="pl-10 pr-4 py-2 w-64 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                                               onkeyup="filterEmployeeTable(this.value)">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table Container -->
                        <div class="p-4">
                            ${karyawanHTML}
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    ${data.jumlah_karyawan > 0 ? `
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-blue-50 rounded-lg p-4 text-center">
                                    <i class="fas fa-download text-blue-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-blue-800">Export Data</p>
                                    <p class="text-xs text-blue-600 mt-1">Download daftar karyawan</p>
                                </div>
                                <div class="bg-green-50 rounded-lg p-4 text-center">
                                    <i class="fas fa-print text-green-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-green-800">Print</p>
                                    <p class="text-xs text-green-600 mt-1">Cetak daftar karyawan</p>
                                </div>
                                <div class="bg-purple-50 rounded-lg p-4 text-center">
                                    <i class="fas fa-chart-bar text-purple-600 text-xl mb-2"></i>
                                    <p class="text-sm font-medium text-purple-800">Analytics</p>
                                    <p class="text-xs text-purple-600 mt-1">Lihat statistik lengkap</p>
                                </div>
                            </div>
                            ` : ''}
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="border-t bg-gray-50 px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-600">
                    <i class="fas fa-database mr-1"></i>
                    Data diperbarui: ${new Date().toLocaleDateString('id-ID', { 
                        day: 'numeric', 
                        month: 'long', 
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
                </div>
                <div class="flex space-x-3">
                    <button onclick="closeDetailModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-times"></i>
                        <span>Tutup</span>
                    </button>
                    <a href="/departemen/${data.kode_dept}/edit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
                        <i class="fas fa-edit"></i>
                        <span>Edit Departemen</span>
                    </a>
                </div>
            </div>
        </div>
    `;
        }

        // Fungsi untuk filter tabel karyawan
        function filterEmployeeTable(searchTerm) {
            const tableBody = document.querySelector('#detailModal tbody');
            if (!tableBody) return;

            const rows = tableBody.getElementsByTagName('tr');
            searchTerm = searchTerm.toLowerCase();

            for (let row of rows) {
                const cells = row.getElementsByTagName('td');
                let found = false;

                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        found = true;
                        break;
                    }
                }

                row.style.display = found ? '' : 'none';
            }
        }

        // Fungsi untuk melihat detail karyawan (placeholder)
        function viewEmployeeDetail(nik) {
            // Anda bisa mengintegrasikan dengan modal detail karyawan yang sudah ada
            console.log('View employee detail:', nik);
            // showDetailKaryawan(nik); // Jika Anda memiliki fungsi ini
            alert('Fitur detail karyawan akan diintegrasikan dengan modal karyawan yang sudah ada. NIK: ' + nik);
        }

        // Fungsi untuk menampilkan error modal
        function showErrorModal(message) {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');

            modalContent.innerHTML = `
        <div class="flex items-center justify-center p-12">
            <div class="text-center text-red-600">
                <i class="fas fa-exclamation-triangle text-3xl mb-3"></i>
                <p class="text-lg font-semibold">Gagal memuat data</p>
                <p class="text-sm mt-1">${message}</p>
                <div class="mt-4 text-xs text-gray-500">
                    <p>Tips:</p>
                    <p>• Periksa koneksi internet</p>
                    <p>• Refresh halaman dan coba lagi</p>
                </div>
                <button onclick="closeDetailModal()" class="mt-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    `;
        }

        // Fungsi untuk menutup modal
        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');

            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Event listener untuk close modal
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('detailModal');

            // Close modal ketika klik di luar konten
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeDetailModal();
                    }
                });
            }

            // Close modal dengan ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeDetailModal();
                }
            });
        });
    </script>
@endsection
