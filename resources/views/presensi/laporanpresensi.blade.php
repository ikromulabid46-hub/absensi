@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1 bg-gray-100 min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4 max-w-7xl mx-auto">
                <div class="flex items-center w-full max-w-md">
                    <div class="relative w-full">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class="fas fa-search text-gray-400"></i>
                        </span>
                        <input type="text" placeholder="Cari..."
                            class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-gray-50 transition duration-300">
                    </div>
                </div>
                <div class="flex items-center space-x-6">
                    <button class="relative text-gray-500 hover:text-blue-600 transition-colors duration-300">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 h-2 w-2 bg-red-500 rounded-full"></span>
                    </button>
                    <div class="relative">
                        <button class="flex items-center space-x-2 group">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80"
                                alt="Admin"
                                class="w-8 h-8 rounded-full border-2 border-white shadow-lg group-hover:border-blue-500 transition-all duration-300">
                            <span
                                class="text-gray-700 font-medium group-hover:text-blue-600 transition-colors duration-300">
                                {{ Auth::guard('user')->user()->name ?? 'Admin' }}
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto p-6">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-6 text-white shadow-lg mb-8">
                <h1 class="text-3xl font-bold mb-2">Laporan Presensi Karyawan</h1>
                <p class="text-blue-100">Filter dan cetak laporan presensi berdasarkan bulan, tahun, dan NIK karyawan</p>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-6">Filter Laporan</h3>
                <form action="{{ route('cetaklaporan') }}" target="_blank" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Bulan -->
                        <div class="form-group">
                            <label for="bulan" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                            <select name="bulan" id="bulan"
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition duration-300">
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $i == date('m') ? 'selected' : '' }}>
                                        {{ $namabulan[$i] }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- Tahun -->
                        <div class="form-group">
                            <label for="tahun" class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                            <select name="tahun" id="tahun"
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition duration-300">
                                <option value="">Pilih Tahun</option>
                                @php
                                    $tahunmulai = 2022;
                                    $tahunini = date('Y');
                                @endphp
                                @for ($i = $tahunmulai; $i <= $tahunini; $i++)
                                    <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>
                                        {{ $i }}</option>
                                @endfor
                            </select>
                        </div>

                        <!-- NIK -->
                        <div class="form-group">
                            <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">NIK</label>
                            <select name="nik" id="nik"
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white transition duration-300">
                                <option value="">Pilih NIK</option>
                                @foreach ($karyawan as $d)
                                    <option value="{{ $d->nik }}">{{ $d->nama_lengkap }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="mt-6 flex space-x-4">
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300 flex items-center">
                            <i class="fas fa-print mr-2"></i> Cetak
                        </button>
                        <button type="button"
                            class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition duration-300 flex items-center">
                            <i class="fas fa-file-excel mr-2"></i> Export Excel
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <!-- Tailwind CSS CDN (for development; use local in production) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
