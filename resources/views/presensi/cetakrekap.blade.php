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
        @page { 
            size: A4 landscape; 
            margin: 5mm; /* Reduced margin for more space */
        }

        body.A4 .sheet {
            padding: 5mm; /* Reduced padding */
            background: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        /* Ensure table rows have alternating colors */
        .attendance-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        /* Tighten table for wide columns */
        .attendance-table {
            table-layout: fixed;
            width: 100%;
            font-size: 0.6rem; /* Smaller base font for table */
        }

        .attendance-table th, .attendance-table td {
            padding: 0.15rem 0.25rem; /* Further reduced padding */
            text-align: center;
            border: 1px solid #e2e8f0;
            word-break: break-word; /* Prevent text clipping */
            line-height: 1.1; /* Tighter line height */
        }

        .attendance-table th {
            background-color: #f1f5f9;
            font-weight: bold;
        }

        /* Specific widths to fit without clipping */
        .attendance-table th.name, .attendance-table td.name {
            width: 12%; /* Slightly reduced name column */
        }

        .attendance-table th.date, .attendance-table td.date {
            width: 2.2%; /* Slightly wider but still compact */
            padding: 0.1rem; /* Minimal padding */
            font-size: 0.55rem; /* Even smaller font for dates */
        }

        .attendance-table th.hadir, .attendance-table td.hadir {
            width: 2.5%; /* Slightly reduced */
        }

        /* Highlight absent days with neutral gray */
        .attendance-table td.absent {
            background-color: #f0f0f0;
            color: #333;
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
            .attendance-table th, .attendance-table td {
                border: 1px solid #000 !important; /* Ensure borders print clearly */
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

        /* Header adjustments for compactness */
        .header-container {
            padding-bottom: 0.5rem; /* Reduced padding */
            margin-bottom: 0.5rem; /* Reduced margin */
        }

        .header-container h1 {
            font-size: 1.5rem; /* Slightly smaller title */
        }

        .header-container h3 {
            font-size: 0.9rem; /* Slightly smaller subtitle */
        }

        /* Employee photo styling (if added later) */
        .employee-photo {
            width: 100px; /* Slightly smaller */
            height: 100px;
            object-fit: cover;
            border-radius: 8px; /* Smaller radius */
            border: 1px solid #e2e8f0; /* Thinner border */
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1); /* Lighter shadow */
        }

        /* Presensi photo styling */
        .foto-presensi {
            width: 50px; /* Smaller */
            height: 50px;
            object-fit: cover;
            border-radius: 6px; /* Smaller radius */
            border: 1px solid #e5e7eb; /* Thinner border */
            transition: all 0.3s ease;
        }

        .foto-presensi:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Employee details styling */
        .employee-details {
            font-size: 0.8rem; /* Slightly smaller */
            line-height: 1.4; /* Tighter line height */
        }

        .employee-details .label {
            display: inline-block;
            width: 80px; /* Slightly narrower */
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
            margin-top: 20px; /* Reduced margin */
        }

        .signature-box {
            text-align: center;
            width: 45%;
        }

        .signature-box p {
            margin: 0;
            font-size: 0.8rem; /* Smaller font */
            color: #374151;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin: 40px 0 8px 0; /* Reduced margin */
        }

        .signature-label {
            font-weight: medium;
            margin-top: 8px; /* Reduced margin */
            font-size: 0.8rem; /* Smaller font */
        }

        /* Footer adjustments */
        .footer {
            margin-top: 1rem; /* Reduced margin */
            font-size: 0.7rem; /* Smaller font */
        }
    </style>
</head>

<body class="A4 landscape">
    <section class="sheet padding-5mm">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-200 pb-2 mb-4 header-container">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" class="w-12 h-12 object-contain">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Rekap Presensi Karyawan</h1>
                    <h3 class="text-sm text-gray-600">PT. Teknologi Arindama Andra</h3>
                    <p class="text-xs text-gray-500">Periode: {{ $periode }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-600">Dicetak pada: {{ now()->format('d M Y') }}</p>
                <p class="text-xs text-gray-600">Oleh: {{ Auth::guard('user')->user()->name ?? 'Admin' }}</p>
            </div>
        </div>

        <!-- Attendance Table -->
        <div class="attendance-table-wrapper">
            <table class="attendance-table w-full text-left text-gray-500 border-collapse">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th rowspan="2" class="name">Nama Karyawan</th>
                        <th colspan="31" class="px-2 py-1 text-center">Tanggal</th>
                        <th rowspan="2" class="hadir">Hadir</th>
                    </tr>
                    <tr>
                        @for ($i = 1; $i <= 31; $i++)
                            <th class="date">{{ $i }}</th>
                        @endfor
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap as $d)
                        @php
                            $hadir = 0;
                            for ($i = 1; $i <= 31; $i++) {
                                if (!empty($d->{'tgl_'.$i})) {
                                    $hadir++;
                                }
                            }
                        @endphp
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="name">{{ $d->nama_lengkap }}</td>
                            @for ($i = 1; $i <= 31; $i++)
                                <td class="date {{ empty($d->{'tgl_'.$i}) ? 'absent' : '' }}">
                                    {{ $d->{'tgl_'.$i} ?? '-' }}
                                </td>
                            @endfor
                            <td class="hadir font-medium">{{ $hadir }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
                {{-- <div class="signature-line"></div> --}}
                <p class="signature-label">Catrin</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-4 text-center text-gray-500 text-xs footer">
            <p>Laporan ini dihasilkan oleh sistem presensi PT. Teknologi Arindama Andra</p>
            <p>© {{ now()->year }} PT. Teknologi Arindama Andra. All rights reserved.</p>
        </div>
    </section>
</body>

</html>