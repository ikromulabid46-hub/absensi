<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Laporan Presensi Karyawan</title>

    <!-- Normalize CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/7.0.0/normalize.min.css">

    <!-- Paper.css for A4 printing -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.4.1/paper.css">

    <!-- Tailwind CSS CDN (use local in production) -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom Styles -->
    <style>
        @page { size: A4; margin: 10mm; }

        body.A4 .sheet {
            padding: 10mm;
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        /* Ensure table rows have alternating colors */
        .attendance-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Print-specific styles */
        @media print {
            body.A4 .sheet {
                box-shadow: none;
                border: none;
                margin: 0;
            }
            .no-print {
                display: none !important;
            }
            .foto-presensi {
                border: 1px solid #000 !important;
                box-shadow: none !important;
                transform: none !important;
            }
        }

        /* Custom fonts */
        body {
            font-family: 'Arial', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Arial', sans-serif;
            font-weight: bold;
        }

        /* Employee photo styling */
        .employee-photo {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Presensi photo styling */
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

        /* Employee details styling */
        .employee-details {
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .employee-details .label {
            display: inline-block;
            width: 100px;
            font-weight: medium;
            color: #374151;
        }

        .employee-details .value {
            color: #1f2937;
        }

        /* Signature section styling */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .signature-box p {
            margin: 0;
            font-size: 0.9rem;
            color: #374151;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin: 60px 0 10px 0;
        }

        .signature-label {
            font-weight: medium;
            margin-top: 10px;
        }
    </style>
</head>

<body class="A4">
    <section class="sheet padding-10mm">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 pb-4 mb-6">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" class="w-16 h-16 object-contain">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Laporan Presensi Karyawan</h1>
                    <h3 class="text-lg text-gray-600">PT. Teknologi Arindama Andra</h3>
                    <p class="text-sm text-gray-500">Periode: {{ $periode }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Dicetak pada: {{ now()->format('d M Y') }}</p>
                <p class="text-sm text-gray-600">Oleh: {{ Auth::guard('user')->user()->name ?? 'Admin' }}</p>
            </div>
        </div>

        <!-- Employee Details -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-6 shadow-lg border border-blue-100">
            <h4 class="text-lg font-semibold text-gray-800 mb-4">Data Karyawan</h4>
            @if ($karyawan)
                <div class="flex items-start space-x-8">
                    <!-- Employee Photo -->
                    <div>
                        <img src="{{ $karyawan->foto ? asset('uploads/karyawan/' . $karyawan->foto) : 'https://via.placeholder.com/120' }}" 
                             alt="{{ $karyawan->nama_lengkap }}" 
                             class="employee-photo">
                    </div>
                    <!-- Employee Details -->
                    <div class="employee-details">
                        <div class="mb-2">
                            <span class="label">NIK</span>
                            <span class="value">: {{ $karyawan->nik }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="label">Nama</span>
                            <span class="value">: {{ $karyawan->nama_lengkap }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="label">Jabatan</span>
                            <span class="value">: {{ $karyawan->jabatan }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="label">Departemen</span>
                            <span class="value">: {{ $karyawan->nama_dept }}</span>
                        </div>
                        <div>
                            <span class="label">No HP</span>
                            <span class="value">: {{ $karyawan->no_hp }}</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-sm text-gray-600">
                    <i class="fas fa-info-circle mr-2"></i> Data untuk semua karyawan
                </div>
            @endif
        </div>

        <!-- Attendance Table -->
        <div class="overflow-x-auto">
            <table class="w-full attendance-table border-collapse text-sm">
                <thead>
                    <tr class="bg-blue-600 text-white">
                        <th class="p-3 text-left font-semibold">No</th>
                        <th class="p-3 text-left font-semibold">Nama Karyawan</th>
                        <th class="p-3 text-left font-semibold">NIK</th>
                        <th class="p-3 text-left font-semibold">Tanggal</th>
                        <th class="p-3 text-left font-semibold">Jam Masuk</th>
                        <th class="p-3 text-left font-semibold">Foto Masuk</th>
                        <th class="p-3 text-left font-semibold">Jam Pulang</th>
                        <th class="p-3 text-left font-semibold">Foto Pulang</th>
                        <th class="p-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($presensi as $index => $d)
                        @php
                            $foto_in = $d->foto_in ? Storage::url('uploads/absensi/' . $d->foto_in) : null;
                            $foto_out = $d->foto_out ? Storage::url('uploads/absensi/' . $d->foto_out) : null;
                        @endphp
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">{{ $d->nama_lengkap }}</td>
                            <td class="p-3">{{ $d->nik }}</td>
                            <td class="p-3">{{ $d->tgl_presensi }}</td>
                            <td class="p-3">{{ $d->jam_in }}</td>
                            <td class="p-3 text-center">
                                @if ($foto_in)
                                    <img src="{{ url($foto_in) }}" alt="Foto Masuk" class="foto-presensi mx-auto">
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if ($d->jam_out)
                                    <span class="font-medium">{{ $d->jam_out }}</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-clock mr-1"></i> Belum Absen
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if ($d->jam_out && $foto_out)
                                    <img src="{{ url($foto_out) }}" alt="Foto Pulang" class="foto-presensi mx-auto">
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-clock mr-1"></i> Belum Absen
                                    </span>
                                @endif
                            </td>
                            <td class="p-3 text-center">
                                @if ($d->jam_in > '08:00:00')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        <i class="fas fa-exclamation-circle mr-1"></i> Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i> Tepat Waktu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-4 text-center text-gray-500">
                                <i class="fas fa-exclamation-circle mr-2"></i> Tidak ada data presensi untuk periode ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Summary Cards -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <p class="font-medium text-gray-700">Total Karyawan</p>
                <p class="text-lg font-bold text-gray-800">{{ $presensi->count() }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <p class="font-medium text-gray-700">Total Terlambat</p>
                <p class="text-lg font-bold text-red-600">{{ $presensi->where('jam_in', '>', '08:00:00')->count() }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg shadow-sm">
                <p class="font-medium text-gray-700">Total Tepat Waktu</p>
                <p class="text-lg font-bold text-green-600">{{ $presensi->where('jam_in', '<=', '08:00:00')->count() }}</p>
            </div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-box">
                <br>
                <p>HRD</p>
                <br>
                <br>
                <br>
                <p class="signature-label">{{ Auth::guard('user')->user()->name ?? 'Admin' }}</p>
            </div>
            <div class="signature-box">
                <p>Bandar Lampung, {{ now()->format('d M Y') }}</p>
                <p>Direktur</p>
                <br>
                <br>
                <br>
                <p class="signature-label">Catrin</p>
            </div>
        </div>

        

        <!-- Footer -->
        <div class="mt-8 text-center text-gray-500 text-sm">
            <p>Laporan ini dihasilkan oleh sistem presensi PT. Teknologi Arindama Andra</p>
            <p>© {{ now()->year }} PT. Teknologi Arindama Andra. All rights reserved.</p>
        </div>
    </section>
</body>

</html>