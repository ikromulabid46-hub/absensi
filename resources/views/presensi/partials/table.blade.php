@foreach ($presensi as $d)
@php
    $foto_in = Storage::url('uploads/absensi/'.$d->foto_in);
    $foto_out = Storage::url('uploads/absensi/'.$d->foto_out);
@endphp
<tr class="hover:bg-gray-50 transition-colors duration-150">
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 font-medium text-center">
        {{ ($presensi->currentPage() - 1) * $presensi->perPage() + $loop->iteration }}
    </td>
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ $d->nik }}</td>
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $d->nama_lengkap }}</td>
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $d->nama_dept }}</td>
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 font-medium text-center">{{ $d->jam_in }}</td>
    <td class="px-4 py-4 whitespace-nowrap text-center">
        <img src="{{ url($foto_in) }}" alt="Foto Masuk" class="foto-presensi mx-auto">
    </td>
    <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
        @if($d->jam_out != null)
            <span class="font-medium">{{ $d->jam_out }}</span>
        @else
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                <i class="fas fa-clock mr-1"></i> Belum Absen
            </span>
        @endif
    </td>
    <td class="px-4 py-4 whitespace-nowrap text-center">
        @if($d->jam_out != null)
            <img src="{{ url($foto_out) }}" alt="Foto Pulang" class="foto-presensi mx-auto">
        @else
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                <i class="fas fa-clock mr-1"></i> Belum Absen
            </span>
        @endif
    </td>
    <td class="px-4 py-4 whitespace-nowrap text-center">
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
@endforeach

@if($presensi->isEmpty())
<tr>
    <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500">
        <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
        <p>Tidak ada data presensi untuk tanggal ini</p>
    </td>
</tr>
@endif