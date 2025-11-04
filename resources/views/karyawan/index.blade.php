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
                            <h1 class="text-3xl font-bold mb-2">Data Karyawan</h1>
                            <p class="text-blue-100">Kelola data seluruh karyawan perusahaan dengan mudah</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-users text-3xl"></i>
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
                            <p class="text-gray-500 text-sm">Total Karyawan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $karyawan->total() }}</p>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-lg">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div
                        class="mt-2 flex items-center text-sm {{ $karyawan->total() > 0 ? 'text-green-600' : 'text-gray-400' }}">
                        <i class="fas {{ $karyawan->total() > 0 ? 'fa-arrow-up' : 'fa-minus' }} mr-1"></i>
                        <span>
                            @if (request('department') && request('department') !== 'all')
                                di {{ request('department') }}
                            @else
                                semua departemen
                            @endif
                        </span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Aktif</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $karyawan->total() }}</p>
                        </div>
                        <div class="bg-green-100 p-3 rounded-lg">
                            <i class="fas fa-user-check text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-green-600 text-sm">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        <span>100% aktif</span>
                    </div>
                </div>

                @php
                    // Hitung jumlah departemen unik dari seluruh data (bukan hanya halaman saat ini)
                    $uniqueDepts = DB::table('departemen')->count();
                    $departemenCount = $karyawan->unique('nama_dept')->count();
                @endphp

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Departemen</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $uniqueDepts }}</p>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-lg">
                            <i class="fas fa-sitemap text-orange-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-orange-600 text-sm">
                        <i class="fas fa-building mr-1"></i>
                        <span>
                            @if (request('department') && request('department') !== 'all')
                                di {{ request('department') }}
                            @else
                                semua departemen
                            @endif
                        </span>
                    </div>
                </div>

                <div
                    class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Jabatan</p>
                            <p class="text-2xl font-bold text-gray-800">{{ $karyawan->unique('jabatan')->count() }}</p>
                        </div>
                        <div class="bg-purple-100 p-3 rounded-lg">
                            <i class="fas fa-briefcase text-purple-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center text-purple-600 text-sm">
                        <i class="fas fa-chart-bar mr-1"></i>
                        <span>
                            @if (request('department') && request('department') !== 'all')
                                di {{ request('department') }}
                            @else
                                semua departemen
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Bar -->
            <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <div class="flex items-center space-x-4">
                        <!-- Pastikan route ini sesuai -->
                        <a href="{{ route('karyawan.create') }}"
                            class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Karyawan</span>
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

                        <select id="department-filter" name="department"
                            class="border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary transition-all duration-300">
                            <option value="all"
                                {{ !request('department') || request('department') == 'all' ? 'selected' : '' }}>
                                Semua Departemen
                            </option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept }}"
                                    {{ request('department') == $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Daftar Karyawan</h3>
                            @if (request('department') && request('department') !== 'all')
                                <div class="flex items-center mt-1">
                                    <span class="text-xs text-gray-500">Filter: </span>
                                    <span
                                        class="ml-2 inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-filter mr-1 text-xs"></i>
                                        Departemen: {{ request('department') }}
                                        <button onclick="clearDepartmentFilter()"
                                            class="ml-1 text-blue-600 hover:text-blue-800">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Search Box -->
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                                placeholder="Cari karyawan..."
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
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nik', 'direction' => request('direction') == 'asc' && request('sort') == 'nik' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>No</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'nik' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'nik' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nik', 'direction' => request('direction') == 'asc' && request('sort') == 'nik' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>NIK</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'nik' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'nik' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nama_lengkap', 'direction' => request('direction') == 'asc' && request('sort') == 'nama_lengkap' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>Nama Lengkap</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'nama_lengkap' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'nama_lengkap' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'jabatan', 'direction' => request('direction') == 'asc' && request('sort') == 'jabatan' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>Jabatan</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'jabatan' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'jabatan' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'no_hp', 'direction' => request('direction') == 'asc' && request('sort') == 'no_hp' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>No HP</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'no_hp' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'no_hp' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Foto
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'nama_dept', 'direction' => request('direction') == 'asc' && request('sort') == 'nama_dept' ? 'desc' : 'asc']) }}"
                                        class="flex items-center space-x-2 hover:text-gray-700 transition-colors duration-200">
                                        <span>Departemen</span>
                                        <div class="flex flex-col">
                                            <i
                                                class="fas fa-caret-up text-xs {{ request('sort') == 'nama_dept' && request('direction') == 'asc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                            <i
                                                class="fas fa-caret-down text-xs -mt-1 {{ request('sort') == 'nama_dept' && request('direction') == 'desc' ? 'text-primary' : 'text-gray-300' }}"></i>
                                        </div>
                                    </a>
                                </th>
                                <th
                                    class="px-6 py-4 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="table-body">
                            @foreach ($karyawan as $d)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ ($karyawan->currentPage() - 1) * $karyawan->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-mono">
                                        {{ $d->nik }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $d->nama_lengkap }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $d->jabatan }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $d->no_hp ?? 'Tidak ada' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($d->foto)
                                            <div
                                                class="w-10 h-10 rounded-full flex items-center justify-center border-2 border-white shadow-sm overflow-hidden">
                                                <img src="{{ asset('uploads/karyawan/' . $d->foto) }}"
                                                    alt="Foto {{ $d->nama_lengkap }}" class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                                <i class="fas fa-user text-blue-600 text-sm"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $deptColors = [
                                                'IT' => 'bg-blue-100 text-blue-800',
                                                'HR' => 'bg-purple-100 text-purple-800',
                                                'Marketing' => 'bg-green-100 text-green-800',
                                                'Finance' => 'bg-red-100 text-red-800',
                                                'Operations' => 'bg-orange-100 text-orange-800',
                                                'Sales' => 'bg-teal-100 text-teal-800',
                                                'Production' => 'bg-indigo-100 text-indigo-800',
                                            ];
                                            $color = $deptColors[$d->nama_dept] ?? 'bg-gray-100 text-gray-800';
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $color }}">
                                            <i class="fas fa-building mr-1 text-xs"></i>
                                            {{ $d->nama_dept }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <a href="{{ route('karyawan.edit', $d->nik) }}"
                                                class="text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50 transition-colors duration-200"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="showDetail('{{ $d->nik }}')"
                                                class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200"
                                                title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form action="{{ route('karyawan.destroy', $d->nik) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="confirmDelete('{{ $d->nik }}', '{{ $d->nama_lengkap }}')"
                                                    class="text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50 transition-colors duration-200"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
                            Menampilkan <span class="font-medium">{{ $karyawan->firstItem() }}</span>
                            hingga <span class="font-medium">{{ $karyawan->lastItem() }}</span>
                            dari <span class="font-medium">{{ $karyawan->total() }}</span> hasil
                        </div>
                        <div class="flex space-x-2">
                            <!-- Pagination Links - Contoh untuk Previous -->
                            @if ($karyawan->onFirstPage())
                                <span class="px-3 py-1 border border-gray-300 rounded-lg text-gray-400 cursor-not-allowed">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $karyawan->previousPageUrl() }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}{{ request('department') ? '&department=' . request('department') : '' }}"
                                    class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors duration-200">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            @endif

                            {{-- Page Numbers --}}
                            @foreach ($karyawan->getUrlRange(1, $karyawan->lastPage()) as $page => $url)
                                @if ($page == $karyawan->currentPage())
                                    <span class="px-3 py-1 bg-primary text-white rounded-lg">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}"
                                        class="px-3 py-1 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors duration-200">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- Next Page --}}
                            @if ($karyawan->hasMorePages())
                                <a href="{{ $karyawan->nextPageUrl() }}{{ request('search') ? '&search=' . request('search') : '' }}{{ request('sort') ? '&sort=' . request('sort') : '' }}{{ request('direction') ? '&direction=' . request('direction') : '' }}"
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
                            <h4 class="font-semibold text-gray-800">Karyawan Terbanyak</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                @php
                                    // Query untuk mendapatkan departemen dengan karyawan terbanyak
                                    $mostCommonDept = DB::table('karyawan')
                                        ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
                                        ->select('departemen.nama_dept', DB::raw('COUNT(*) as total'))
                                        ->groupBy('departemen.nama_dept')
                                        ->orderBy('total', 'desc')
                                        ->first();
                                @endphp
                                {{ $mostCommonDept->nama_dept ?? 'N/A' }}
                            </p>
                            <p class="text-sm text-gray-600">{{ $mostCommonDept->total ?? 0 }} karyawan</p>
                        </div>
                        <div class="bg-blue-500 p-3 rounded-lg">
                            <i class="fas fa-trophy text-white text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-emerald-100 rounded-xl p-6 border border-green-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="font-semibold text-gray-800">Rata-rata per Dept</h4>
                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                {{ number_format($karyawan->total() / max($uniqueDepts, 1), 1) }}
                            </p>
                            <p class="text-sm text-gray-600">karyawan per departemen</p>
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

            <!-- Detail Karyawan Modal -->
            <div id="detailModal"
                class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                <div
                    class="bg-white rounded-2xl w-full max-w-4xl mx-4 max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0">
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-2xl font-bold" id="modalTitle">Detail Karyawan</h2>
                                <p class="text-blue-100 mt-1" id="modalSubtitle">Informasi lengkap data karyawan</p>
                            </div>
                            <button onclick="closeDetailModal()"
                                class="text-white hover:text-blue-200 transition-colors duration-200 p-2 rounded-full hover:bg-white/10">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Content -->
                    <div class="p-6 overflow-y-auto max-h-[calc(90vh-200px)]">
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Foto Profil -->
                            <div class="lg:col-span-1 flex flex-col items-center">
                                <div class="w-48 h-48 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 border-4 border-white shadow-xl mb-4 overflow-hidden"
                                    id="photoContainer">
                                    <!-- Foto akan dimuat via JavaScript -->
                                </div>
                                <div class="text-center">
                                    <h3 class="text-xl font-bold text-gray-800" id="detailNama">-</h3>
                                    <p class="text-gray-600 mt-1" id="detailNik">NIK: -</p>
                                    <div class="mt-3" id="statusBadge">
                                        <!-- Status badge akan dimuat via JavaScript -->
                                    </div>
                                </div>
                            </div>

                            <!-- Informasi Detail -->
                            <div class="lg:col-span-2">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Informasi Pribadi -->
                                    <div class="space-y-4">
                                        <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                                            <i class="fas fa-user-circle mr-2 text-primary"></i>
                                            Informasi Pribadi
                                        </h4>

                                        <div class="space-y-3">
                                            <div
                                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-id-card text-blue-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">NIK</p>
                                                    <p class="font-semibold text-gray-800" id="detailNikFull">-</p>
                                                </div>
                                            </div>

                                            <div
                                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                                <div class="bg-green-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-phone text-green-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">No. Telepon</p>
                                                    <p class="font-semibold text-gray-800" id="detailNoHp">-</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Informasi Pekerjaan -->
                                    <div class="space-y-4">
                                        <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                                            <i class="fas fa-briefcase mr-2 text-primary"></i>
                                            Informasi Pekerjaan
                                        </h4>

                                        <div class="space-y-3">
                                            <div
                                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                                <div class="bg-purple-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-sitemap text-purple-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">Departemen</p>
                                                    <p class="font-semibold text-gray-800" id="detailDept">-</p>
                                                </div>
                                            </div>

                                            <div
                                                class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                                <div class="bg-orange-100 p-2 rounded-lg mr-3">
                                                    <i class="fas fa-user-tie text-orange-600"></i>
                                                </div>
                                                <div>
                                                    <p class="text-sm text-gray-500">Jabatan</p>
                                                    <p class="font-semibold text-gray-800" id="detailJabatan">-</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Timeline Informasi -->
                                <div class="mt-6 space-y-4">
                                    <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                                        <i class="fas fa-history mr-2 text-primary"></i>
                                        Riwayat Sistem
                                    </h4>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                            <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                                <i class="fas fa-calendar-plus text-blue-600"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">Dibuat Pada</p>
                                                <p class="font-semibold text-gray-800" id="detailCreated">-</p>
                                            </div>
                                        </div>

                                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                            <div class="bg-green-100 p-2 rounded-lg mr-3">
                                                <i class="fas fa-calendar-check text-green-600"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-500">Diperbarui Pada</p>
                                                <p class="font-semibold text-gray-800" id="detailUpdated">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="border-t bg-gray-50 px-6 py-4">
                        <div class="flex justify-end space-x-3">
                            <button onclick="closeDetailModal()"
                                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                                <i class="fas fa-times"></i>
                                <span>Tutup</span>
                            </button>
                            <a id="editButton" href="#"
                                class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
                                <i class="fas fa-edit"></i>
                                <span>Edit Data</span>
                            </a>
                        </div>
                    </div>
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

        /* Hover effects untuk info cards */
        .bg-gray-50:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Custom scrollbar untuk modal */
        #detailModal .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }

        #detailModal .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #detailModal .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        #detailModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>

    {{-- SweetAlert untuk konfirmasi delete --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const tableBody = document.getElementById('table-body');
            const departmentFilter = document.getElementById('department-filter');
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

            // Department filter functionality
            departmentFilter.addEventListener('change', function() {
                performSearch(searchInput.value.trim());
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

                // Handle department filter
                const selectedDepartment = departmentFilter.value;
                if (selectedDepartment && selectedDepartment !== 'all') {
                    searchParams.set('department', selectedDepartment);
                } else {
                    searchParams.delete('department');
                }

                // Reset to page 1 when filtering
                searchParams.set('page', '1');

                // Add loading state
                tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center">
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
                        <td colspan="8" class="px-6 py-8 text-center text-red-600">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Terjadi kesalahan saat memuat data
                        </td>
                    </tr>
                `;
                    });
            }
        });

        function confirmDelete(nik, nama) {
            Swal.fire({
                title: 'Hapus Data Karyawan?',
                html: `Apakah Anda yakin ingin menghapus data <strong>${nama}</strong> (NIK: ${nik})?`,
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
                    const form = document.querySelector(`form[action="{{ url('karyawan') }}/${nik}"`);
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

        // Fungsi untuk menampilkan modal detail
        async function showDetail(nik) {
            try {
                // Tampilkan modal terlebih dahulu
                const modal = document.getElementById('detailModal');
                const modalContent = modal.querySelector('.bg-white');

                // Reset modal content ke loading state
                modalContent.innerHTML = `
            <div class="flex items-center justify-center p-12">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-3xl text-primary mb-3"></i>
                    <p class="text-gray-600">Memuat data karyawan...</p>
                </div>
            </div>
        `;

                // Tampilkan modal dengan animasi
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 50);

                // Fetch data dari API
                const response = await fetch(`/karyawan/${nik}`);

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                const result = await response.json();

                if (!result.success) {
                    throw new Error(result.message || 'Gagal memuat data');
                }

                const data = result.data;

                // Render modal content dengan data
                renderModalContent(data);

            } catch (error) {
                console.error('Error fetching detail:', error);
                showErrorModal(error.message);
            }
        }

        // Fungsi untuk render konten modal
        function renderModalContent(data) {
            const modal = document.getElementById('detailModal');
            const modalContent = modal.querySelector('.bg-white');

            // Buat HTML untuk modal content
            modalContent.innerHTML = `
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-primary to-secondary p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold" id="modalTitle">Detail Karyawan</h2>
                    <p class="text-blue-100 mt-1" id="modalSubtitle">Informasi lengkap data karyawan</p>
                </div>
                <button onclick="closeDetailModal()" class="text-white hover:text-blue-200 transition-colors duration-200 p-2 rounded-full hover:bg-white/10">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Modal Content -->
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-200px)]">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Foto Profil -->
                <div class="lg:col-span-1 flex flex-col items-center">
                    <div class="w-48 h-48 rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 border-4 border-white shadow-xl mb-4 overflow-hidden">
                        ${data.foto ? 
                            `<img src="${data.foto}" alt="${data.nama_lengkap}" class="w-full h-full object-cover">` :
                            `<div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-user text-6xl text-blue-400"></i>
                                </div>`
                        }
                    </div>
                    <div class="text-center">
                        <h3 class="text-xl font-bold text-gray-800">${data.nama_lengkap}</h3>
                        <p class="text-gray-600 mt-1">NIK: ${data.nik}</p>
                        <div class="mt-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-circle mr-1 text-xs"></i>
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Detail -->
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Informasi Pribadi -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                                <i class="fas fa-user-circle mr-2 text-primary"></i>
                                Informasi Pribadi
                            </h4>
                            
                            <div class="space-y-3">
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                        <i class="fas fa-id-card text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">NIK</p>
                                        <p class="font-semibold text-gray-800">${data.nik}</p>
                                    </div>
                                </div>

                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                    <div class="bg-green-100 p-2 rounded-lg mr-3">
                                        <i class="fas fa-phone text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">No. Telepon</p>
                                        <p class="font-semibold text-gray-800">${data.no_hp || 'Tidak ada'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Pekerjaan -->
                        <div class="space-y-4">
                            <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                                <i class="fas fa-briefcase mr-2 text-primary"></i>
                                Informasi Pekerjaan
                            </h4>
                            
                            <div class="space-y-3">
                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                    <div class="bg-purple-100 p-2 rounded-lg mr-3">
                                        <i class="fas fa-sitemap text-purple-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Departemen</p>
                                        <p class="font-semibold text-gray-800">${data.nama_dept}</p>
                                    </div>
                                </div>

                                <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                    <div class="bg-orange-100 p-2 rounded-lg mr-3">
                                        <i class="fas fa-user-tie text-orange-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">Jabatan</p>
                                        <p class="font-semibold text-gray-800">${data.jabatan}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Informasi -->
                    <div class="mt-6 space-y-4">
                        <h4 class="text-lg font-semibold text-gray-800 border-b pb-2 flex items-center">
                            <i class="fas fa-history mr-2 text-primary"></i>
                            Riwayat Sistem
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-calendar-plus text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Dibuat Pada</p>
                                    <p class="font-semibold text-gray-800">${data.created_at}</p>
                                </div>
                            </div>

                            <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                <div class="bg-green-100 p-2 rounded-lg mr-3">
                                    <i class="fas fa-calendar-check text-green-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Diperbarui Pada</p>
                                    <p class="font-semibold text-gray-800">${data.updated_at}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="border-t bg-gray-50 px-6 py-4">
            <div class="flex justify-end space-x-3">
                <button onclick="closeDetailModal()" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Tutup</span>
                </button>
                <a href="/karyawan/${data.nik}/edit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-edit"></i>
                    <span>Edit Data</span>
                </a>
            </div>
        </div>
    `;

            // Update judul modal
            const modalTitle = modalContent.querySelector('#modalTitle');
            const modalSubtitle = modalContent.querySelector('#modalSubtitle');

            if (modalTitle) modalTitle.textContent = data.nama_lengkap;
            if (modalSubtitle) modalSubtitle.textContent = `NIK: ${data.nik} - ${data.jabatan}`;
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
