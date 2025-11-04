@extends('layouts.admin.master')

@section('content')
    <div class="main-content flex-1">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="flex items-center justify-between p-4">
                <div class="flex items-center">
                    <a href="{{ route('monitoring') }}" class="flex items-center text-blue-600 hover:text-blue-800 mr-4">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="flex items-center space-x-2 group">
                            <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=200&q=80"
                                alt="Admin"
                                class="w-8 h-8 rounded-full border-2 border-white shadow-lg group-hover:border-primary transition-all duration-300">
                            <span class="text-gray-700 font-medium group-hover:text-primary transition-colors duration-300">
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
                            <h1 class="text-3xl font-bold mb-2">Lokasi Presensi Karyawan</h1>
                            <p class="text-blue-100">Detail lokasi presensi {{ $presensi->nama_lengkap ?? 'Karyawan' }}</p>
                        </div>
                        <div class="bg-white/20 p-4 rounded-xl backdrop-blur-sm">
                            <i class="fas fa-map-marker-alt text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            @if ($presensi)
                <!-- Info Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Presensi</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Nama Karyawan</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->nama_lengkap }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">NIK</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->nik }}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Departemen</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->nama_dept }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Tanggal Presensi</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->tgl_presensi }}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Jam Masuk</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->jam_in }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Jam Pulang</label>
                                <p class="font-semibold text-gray-800">{{ $presensi->jam_out ?? 'Belum absen pulang' }}</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Status</label>
                                <p
                                    class="font-semibold {{ $presensi->jam_in > '08:00:00' ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $presensi->jam_in > '08:00:00' ? 'Terlambat' : 'Tepat Waktu' }}
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Koordinat</label>
                                <p class="font-semibold text-gray-800 text-sm">
                                    {{ $presensi->lokasi_in ?? 'Tidak tersedia' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peta Section -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Peta Lokasi Presensi</h3>
                                <p class="text-sm text-gray-600">Lokasi absensi masuk karyawan</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($presensi->lokasi_in && str_contains($presensi->lokasi_in, ','))
                            @php
                                $lokasi_parts = explode(',', $presensi->lokasi_in);
                                $latitude = trim($lokasi_parts[0]);
                                $longitude = trim($lokasi_parts[1]);
                            @endphp

                            <div id="map" style="height: 500px; width: 100%; border-radius: 8px;"></div>

                            <div class="mt-4 flex items-center justify-between">
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Latitude: {{ $latitude }}, Longitude: {{ $longitude }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    <i class="fas fa-satellite mr-1"></i>
                                    Zoom: <span id="zoom-level">15</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-12">
                                <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-4"></i>
                                <h4 class="text-xl font-semibold text-gray-700 mb-2">Data Lokasi Tidak Tersedia</h4>
                                <p class="text-gray-600 max-w-md mx-auto">
                                    Koordinat lokasi presensi tidak ditemukan atau format tidak valid.
                                    Pastikan data lokasi tersimpan dalam format "latitude,longitude".
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Error State -->
                <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                    <i class="fas fa-exclamation-circle text-5xl text-red-500 mb-4"></i>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-2">Data Tidak Ditemukan</h3>
                    <p class="text-gray-600 mb-6">Data presensi yang diminta tidak tersedia atau telah dihapus.</p>
                    <button onclick="window.history.back()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Monitoring
                    </button>
                </div>
            @endif
        </main>
    </div>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <style>
        #map {
            border: 2px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .leaflet-container {
            border-radius: 8px;
        }

        .info-panel {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        @media print {
            .no-print {
                display: none !important;
            }

            #map {
                height: 400px !important;
            }
        }
    </style>

    @if ($presensi && $presensi->lokasi_in && str_contains($presensi->lokasi_in, ','))
        <!-- Leaflet JS -->
        <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @php
                    $lokasi_parts = explode(',', $presensi->lokasi_in);
                    $latitude = trim($lokasi_parts[0]);
                    $longitude = trim($lokasi_parts[1]);
                @endphp

                var latitude = {{ $latitude }};
                var longitude = {{ $longitude }};

                // Initialize map
                var map = L.map('map').setView([latitude, longitude], 15);

                // Add tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);

                // Custom icon
                var customIcon = L.divIcon({
                    html: '<div style="background-color: #3b82f6; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.3);"></div>',
                    className: 'custom-marker',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                });

                // Add marker
                var marker = L.marker([latitude, longitude], {
                        icon: customIcon
                    }).addTo(map)
                    .bindPopup(`
                        <div class="info-panel">
                            <strong>Lokasi Presensi</strong><br>
                            <hr class="my-2">
                            <strong>Nama:</strong> {{ $presensi->nama_lengkap }}<br>
                            <strong>Tanggal:</strong> {{ $presensi->tgl_presensi }}<br>
                            <strong>Jam Masuk:</strong> {{ $presensi->jam_in }}<br>
                            <strong>Koordinat:</strong><br>
                            <small>Lat: ${latitude.toFixed(6)}</small><br>
                            <small>Lng: ${longitude.toFixed(6)}</small>
                        </div>
                    `)
                    .openPopup();

                // Add circle to indicate accuracy (radius 50 meter)
                var circle = L.circle([latitude, longitude], {
                    color: '#3b82f6',
                    fillColor: '#3b82f6',
                    fillOpacity: 0.1,
                    radius: 50
                }).addTo(map);

                // Update zoom level display
                map.on('zoomend', function() {
                    document.getElementById('zoom-level').textContent = map.getZoom();
                });

                // Add scale control
                L.control.scale({
                    imperial: false
                }).addTo(map);
            });
        </script>
    @endif
@endsection
