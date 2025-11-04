@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1 min-h-screen bg-gray-100 flex-1 pl-[260px] transition-all duration-300 lg:pl-0" id="main-content">
        <!-- Header -->
        <header class="bg-white shadow-lg">
            <div class="container mx-auto px-4 py-4 flex items-center justify-between">
                <!-- Sidebar Toggle Button (Visible on Mobile) -->
                <button id="mobileSidebarToggle" class="lg:hidden text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Search Bar -->
                <div class="relative w-full max-w-xs">
                    <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15A7 7 0 1 0 4 11a7 7 0 0 0 14.35 0z"></path>
                    </svg>
                    <input type="text" placeholder="Cari..." class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300 bg-gray-50 text-gray-700 placeholder-gray-400">
                </div>

                <!-- User and Notification -->
                <div class="flex items-center space-x-6">
                    <!-- Notification Bell -->
                    <button class="relative text-gray-500 hover:text-indigo-600 transition-colors duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full ring-2 ring-white animate-pulse"></span>
                    </button>

                    <!-- User Profile -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80"
                                alt="Admin" class="w-10 h-10 rounded-full border-2 border-white shadow-md group-hover:border-indigo-500 transition-all duration-300">
                            <span class="text-gray-700 font-semibold group-hover:text-indigo-600 transition-colors duration-300">{{ Auth::guard('user')->user()->name }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="container mx-auto px-4 py-8">
            <!-- Alert Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Page Header -->
            <div class="mb-8">
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl p-8 text-white shadow-xl transform hover:scale-[1.01] transition-transform duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-4xl font-extrabold mb-2 tracking-tight">Data Izin / Sakit</h1>
                            <p class="text-indigo-100 text-lg">Kelola data izin dan sakit karyawan dengan mudah</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-md">
                            <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter Data</h2>
                <form action="{{ route('izinsakit') }}" method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Dari</label>
                        <input type="date" name="dari" value="{{ request('dari') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Sampai</label>
                        <input type="date" name="sampai" value="{{ request('sampai') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cari (NIK/Nama)</label>
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari NIK atau Nama" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status Approval</label>
                        <select name="status_approved" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="0" {{ request('status_approved') == '0' ? 'selected' : '' }}>Pending</option>
                            <option value="1" {{ request('status_approved') == '1' ? 'selected' : '' }}>Disetujui</option>
                            <option value="2" {{ request('status_approved') == '2' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="lg:col-span-4 flex items-center justify-end space-x-3 pt-2">
                        <a href="{{ route('izinsakit') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-300 font-medium">
                            Reset
                        </a>
                        <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-300 font-medium">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                        <h2 class="text-2xl font-semibold text-gray-800 mb-2 md:mb-0">Daftar Izin/Sakit</h2>
                        <div class="text-sm text-gray-600">
                            Total Data: <span class="font-semibold">{{ $izinsakit->count() }}</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto border-collapse">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">NIK</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Nama Lengkap</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Keterangan</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Status Approve</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($izinsakit as $item)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $item->nik }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $item->nama_lengkap }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ date('d-m-Y', strtotime($item->tgl_izin)) }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $item->status == 'i' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $item->status == 'i' ? 'Izin' : 'Sakit' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $item->keterangan }}</td>
                                        <td class="px-6 py-4 text-sm">
                                            @if ($item->status_approved == 1)
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Disetujui</span>
                                            @elseif ($item->status_approved == 2)
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Ditolak</span>
                                            @else
                                                <span class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <button type="button" 
                                                    class="btn-edit inline-block px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-300"
                                                    data-id="{{ $item->id }}"
                                                    data-nik="{{ $item->nik }}"
                                                    data-nama="{{ $item->nama_lengkap }}"
                                                    data-status="{{ $item->status_approved ?? 0 }}">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">
                                            @if(request()->hasAny(['dari', 'sampai', 'cari', 'status_approved']))
                                                Tidak ada data yang sesuai dengan filter yang dipilih
                                            @else
                                                Tidak ada data
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Edit Status Approved -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 transform transition-all duration-300 scale-95" id="modalContent">
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-t-2xl p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-white">Edit Status Approval</h3>
                    <button type="button" id="closeModalBtn" class="text-white hover:text-gray-200 transition-colors duration-200">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <form action="{{ route('approveizinsakit') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">NIK</label>
                        <input type="text" id="edit_nik" class="w-full px-4 py-3 bg-gray-100 rounded-lg text-gray-700 font-medium cursor-not-allowed" readonly>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" id="edit_nama" class="w-full px-4 py-3 bg-gray-100 rounded-lg text-gray-700 font-medium cursor-not-allowed" readonly>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status Approval</label>
                        <select name="status_approved" id="edit_status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-300">
                            <option value="0">Pending</option>
                            <option value="1">Disetujui</option>
                            <option value="2">Ditolak</option>
                        </select>
                    </div>
                </div>
                
                <div class="flex items-center justify-end space-x-3 mt-6 pt-6 border-t border-gray-200">
                    <button type="button" id="cancelBtn" class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-300 font-medium">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 font-medium shadow-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar functionality
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('-translate-x-full');
                    mainContent.classList.toggle('pl-[260px]');
                    mainContent.classList.toggle('pl-0');
                });
            }

            if (mobileSidebarToggle) {
                mobileSidebarToggle.addEventListener('click', function () {
                    sidebar.classList.toggle('-translate-x-full');
                });
            }

            // Dropdown toggle
            document.querySelectorAll('.dropdown-toggle').forEach(item => {
                item.addEventListener('click', function () {
                    const dropdownMenu = this.nextElementSibling;
                    const arrow = this.querySelector('.dropdown-arrow');
                    if (dropdownMenu) {
                        dropdownMenu.classList.toggle('hidden');
                    }
                    if (arrow) {
                        arrow.classList.toggle('rotate-180');
                    }
                });
            });

            // Modal functionality
            const modal = document.getElementById('editModal');
            const modalContent = document.getElementById('modalContent');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const cancelBtn = document.getElementById('cancelBtn');

            // Function to open modal
            function openModal(id, nik, nama, status) {
                console.log('Opening modal:', {id, nik, nama, status});
                
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nik').value = nik;
                document.getElementById('edit_nama').value = nama;
                document.getElementById('edit_status').value = status;
                
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                
                setTimeout(() => {
                    modal.style.opacity = '1';
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }, 10);
            }

            // Function to close modal
            function closeModal() {
                modal.style.opacity = '0';
                modalContent.classList.remove('scale-100');
                modalContent.classList.add('scale-95');
                
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 300);
            }

            // Event listeners for edit buttons
            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const nik = this.getAttribute('data-nik');
                    const nama = this.getAttribute('data-nama');
                    const status = this.getAttribute('data-status');
                    openModal(id, nik, nama, status);
                });
            });

            // Event listeners to close modal
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });

            // Set default dates for filter (current month)
            const today = new Date();
            const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
            const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            
            // Format dates to YYYY-MM-DD
            const formatDate = (date) => {
                return date.toISOString().split('T')[0];
            };

            // Set default values if no filter is applied
            const dariInput = document.querySelector('input[name="dari"]');
            const sampaiInput = document.querySelector('input[name="sampai"]');
            
            if (!dariInput.value && !sampaiInput.value) {
                dariInput.value = formatDate(firstDay);
                sampaiInput.value = formatDate(lastDay);
            }
        });
    </script>
@endsection