<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

class PresensiController extends Controller
{
    public function create()
    {
        $hariini = date('Y-m-d');
        $nik = Auth::guard('karyawan')->user()->nik;
        $cek = DB::table('presensi')->where('tgl_presensi', $hariini)->where('nik', $nik)->count();
        return view('presensi.create', compact('cek'));
    }

    public function store(Request $request)
    {
       $nik = Auth::guard('karyawan')->user()->nik;
       $tgl_presensi = date('Y-m-d');
       $jam = date('H:i:s');
       $latitudekantor = -5.358695026382551;
       $longitudekantor = 105.28982392698568;
       $lokasi = $request->lokasi;
       $lokasiuser = explode(",", $lokasi);
       $latitudeuser = $lokasiuser[0];
       $longitudeuser = $lokasiuser[1];
       $jarak = $this->distance($latitudekantor, $longitudekantor, $latitudeuser, $longitudeuser);
       $radius = round($jarak['meter']);
       $image = $request->image;
       
       $cek = DB::table('presensi')->where('tgl_presensi', $tgl_presensi)->where('nik', $nik)->count();

       if($cek > 0){
         $ket = 'out';   
       }else{
         $ket = 'in';
       }
       // Ubah path folder
       $folderPath = "uploads/absensi/";
       $formatName = $nik . "-" . $tgl_presensi."-".$ket;
       $image_parts = explode(";base64", $image);
       $image_base64 = base64_decode($image_parts[1]);
       $filename = $formatName . ".png";
       
       if($cek > 0){
        $data_pulang = [
            'jam_out' => $jam,
            'foto_out' => $filename,
            'lokasi_out' => $lokasi,
        ];
          $update = DB::table('presensi')->where('tgl_presensi', $tgl_presensi)->where('nik', $nik)->update($data_pulang);
          if($update){
            // Simpan file ke storage public
            echo "success|Terimakasih,  Hati Hati Di Jalan|out";
            Storage::disk('public')->put($folderPath . $filename, $image_base64);
        }else{
            echo "error|Maaf Gagal absen, Hubungi Tim IT|out";
        }
       } else {
        $data = [
            'nik' => $nik,
            'tgl_presensi' => $tgl_presensi,
            'jam_in' => $jam,
            'foto_in' => $filename,
            'lokasi_in' => $lokasi,
        ];
        $simpan = DB::table('presensi')->insert($data);
            if($simpan){
                // Simpan file ke storage public
                echo "success|Terimakasih, Selamat bekerja|in";
                Storage::disk('public')->put($folderPath . $filename, $image_base64);
            }else{
                echo "error|Maaf Gagal absen, Hubungi Tim IT|in";
            }
       }
       
    }

    function distance($lat1, $lon1, $lat2, $lon2) {
        $theta = $lon1 - $lon2;
        $miles = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yard = $feet / 3;
        $kilometer = $miles * 1.609344;
        $meter = $kilometer * 1000;
        return compact('meter');
    }

    public function editprofile()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        return view('presensi.editprofile', compact('karyawan'));
    }

    public function updateprofile(Request $request, $nik)
    {
        // Verifikasi bahwa user hanya dapat mengupdate profil sendiri
        if ($nik != Auth::guard('karyawan')->user()->nik) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak diizinkan mengupdate profil orang lain'
            ], 403);
        }
    
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();
        
        $request->validate([
            'nama_lengkap' => 'required',
            'no_hp' => 'required'
        ]);
    
        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'no_hp' => $request->no_hp,
        ];
    
        // Hanya update password jika diisi
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }
    
        // Handle upload foto
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $fileName = $nik . '-' . time() . '.' . $extension;
            $path = 'uploads/karyawan/';
            
            // Buat direktori jika belum ada
            if (!file_exists(public_path($path))) {
                mkdir(public_path($path), 0777, true);
            }
            
            // Pindahkan file ke direktori
            $file->move(public_path($path), $fileName);
            
            // Hapus foto lama jika ada
            if ($karyawan->foto && file_exists(public_path($path . $karyawan->foto))) {
                unlink(public_path($path . $karyawan->foto));
            }
            
            $data['foto'] = $fileName;
        }
    
        try {
            $update = DB::table('karyawan')->where('nik', $nik)->update($data);
            
            if ($update) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil diupdate',
                    'redirect' => route('editprofile')
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak ada perubahan data'
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function histori()
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $histori = DB::table('presensi')->where('nik', $nik)->get();
        $namabulan = ["","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
        $namatahun = ["","2022","2023","2024","2025","2026","2027","2028","2029","2030","2031","2032","2033","2034","2035","2036","2037","2038","2039","2040","2041","2042","2043","2044","2045","2046","2047","2048","2049","2050"];
        return view('presensi.histori', compact('histori', 'namabulan', 'namatahun'));
    }

    public function gethistori(Request $request)
    {
        $nik = Auth::guard('karyawan')->user()->nik;
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $histori = DB::table('presensi')->where('nik', $nik)->whereMonth('tgl_presensi', $bulan)->whereYear('tgl_presensi', $tahun)->orderBy('tgl_presensi', 'asc')->get();
        return view('presensi.gethistori', compact('histori'));
    }

    public function izin()
    {
        $dataizin = DB::table('pengajuan_izin')->where('nik', Auth::guard('karyawan')->user()->nik)->get();
        return view('presensi.izin', compact('dataizin'));
    }

    public function buatizin(Request $request)
    {
       
        return view('presensi.buatizin');
    }

    public function simpanizin(Request $request)
{
    // Deteksi jika request dari mobile device
    $isMobile = preg_match('/iPhone|iPad|iPod|Android/i', $request->userAgent());
    
    // Jika method bukan POST, handle berdasarkan tipe request
    if (!$request->isMethod('post')) {
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Silakan gunakan form izin untuk mengajukan izin'
            ], 405);
        }
        
        return redirect()->route('buatizin')->with('error', 'Silakan gunakan form izin untuk mengajukan izin');
    }

    // Validasi input
    $validator = Validator::make($request->all(), [
        'tgl_izin' => [
            'required', 
            'date',
            function ($attribute, $value, $fail) {
                $today = now()->format('Y-m-d');
                
                // Cek apakah tanggal tidak kurang dari hari ini
                if ($value < $today) {
                    $fail('Tidak dapat mengajukan izin untuk tanggal yang sudah lewat.');
                }
            }
        ],
        'status' => 'required|in:i,s',
        'keterangan' => 'required|min:5|max:255',
    ], [
        'tgl_izin.required' => 'Tanggal izin harus diisi',
        'tgl_izin.date' => 'Format tanggal tidak valid',
        'status.required' => 'Jenis izin harus dipilih',
        'status.in' => 'Jenis izin tidak valid',
        'keterangan.required' => 'Keterangan harus diisi',
        'keterangan.min' => 'Keterangan minimal 5 karakter',
        'keterangan.max' => 'Keterangan maksimal 255 karakter',
    ]);

    // Jika validasi gagal
    if ($validator->fails()) {
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }
        
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    $nik = Auth::guard('karyawan')->user()->nik;
    $tgl_izin = $request->tgl_izin;
    $status = $request->status;
    $keterangan = $request->keterangan;
    
    // Cek apakah sudah ada pengajuan untuk tanggal yang sama
    $existingIzin = DB::table('pengajuan_izin')
        ->where('nik', $nik)
        ->where('tgl_izin', $tgl_izin)
        ->first();
        
    if ($existingIzin) {
        $message = 'Anda sudah mengajukan izin untuk tanggal ' . date('d-m-Y', strtotime($tgl_izin));
        
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => $message
            ], 422);
        }
        
        return redirect()->back()->with('error', $message)->withInput();
    }
    
    $data = [
        'nik' => $nik,
        'tgl_izin' => $tgl_izin,
        'status' => $status,
        'keterangan' => $keterangan,
        'status_approved' => 0, // Default pending
        'created_at' => now(),
        'updated_at' => now(),
    ];
    
    try {
        $simpan = DB::table('pengajuan_izin')->insert($data);
        
        // Response untuk mobile/AJAX
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            if ($simpan) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Pengajuan izin berhasil dikirim. Menunggu persetujuan.',
                    'redirect' => route('izin')
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan pengajuan izin'
                ], 500);
            }
        }
        
        // Response untuk web
        if ($simpan) {
            return redirect()->route('izin')->with('success', 'Pengajuan izin berhasil dikirim. Menunggu persetujuan.');
        } else {
            return redirect()->route('izin')->with('error', 'Gagal menyimpan pengajuan izin');
        }
    } catch (\Exception $e) {
        \Log::error('Error simpan izin: ' . $e->getMessage());
        
        // Response untuk mobile/AJAX
        if ($isMobile || $request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
        
        // Response untuk web
        return redirect()->route('izin')->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
    }
}

    public function monitoring()
    {
        return view('presensi.monitoring');
    }

    public function getpresensi(Request $request)
    {
        $tanggal = $request->tanggal;
        $perPage = $request->input('perPage', 10);

        $presensi = DB::table('presensi')
            ->select('presensi.*', 'karyawan.nama_lengkap', 'departemen.nama_dept')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->where('tgl_presensi', $tanggal)
            ->paginate($perPage);

        if ($request->ajax()) {
            // Return JSON dengan data dan pagination info
            return response()->json([
                'html' => view('presensi.getpresensi', compact('presensi'))->render(),
                'pagination' => [
                    'current_page' => $presensi->currentPage(),
                    'last_page' => $presensi->lastPage(),
                    'per_page' => $presensi->perPage(),
                    'total' => $presensi->total(),
                    'from' => $presensi->firstItem(),
                    'to' => $presensi->lastItem(),
                ]
            ]);
        }

        return view('presensi.getpresensi', compact('presensi'));
    }

    public function tampilkanpeta($id)
    {
        $presensi = DB::table('presensi')
            ->select('presensi.*', 'karyawan.nama_lengkap', 'departemen.nama_dept')
            ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->where('presensi.id', $id)
            ->first();

        if (!$presensi) {
            abort(404, 'Data presensi tidak ditemukan');
        }

        return view('presensi.showmap', compact('presensi'));
    }

    public function laporanpresensi()
    {
        $namatahun = ["","2022","2023","2024","2025","2026","2027","2028","2029","2030","2031","2032","2033","2034","2035","2036","2037","2038","2039","2040","2041","2042","2043","2044","2045","2046","2047","2048","2049","2050"];
        $namabulan = ["","Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
        $karyawan = DB::table('karyawan')->get();
        return view('presensi.laporanpresensi', compact('namabulan', 'namatahun', 'karyawan'));    
    }

public function cetaklaporan(Request $request)
{
    $nik = $request->nik;
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    // Build the presensi query with filters
    $query = DB::table('presensi')
        ->select('presensi.nik', 'presensi.tgl_presensi', 'presensi.jam_in', 'presensi.jam_out', 'presensi.foto_in', 'presensi.foto_out', 'karyawan.nama_lengkap')
        ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik');

    // Apply filters if provided
    if ($nik) {
        $query->where('presensi.nik', $nik);
    }
    if ($bulan) {
        $query->whereMonth('tgl_presensi', $bulan);
    }
    if ($tahun) {
        $query->whereYear('tgl_presensi', $tahun);
    }

    // Order by date for consistent display
    $presensi = $query->orderBy('tgl_presensi', 'asc')->get();

    // Format periode for display (e.g., "Januari 2025")
    $namabulan = [
        "", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    $periode = ($bulan && $tahun) ? $namabulan[(int)$bulan] . " " . $tahun : 'Semua Periode';

    // Fetch employee details if nik is provided
    $karyawan = null;
    if ($nik) {
        $karyawan = DB::table('karyawan')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->select('karyawan.nik', 'karyawan.nama_lengkap', 'karyawan.jabatan', 'karyawan.no_hp', 'karyawan.foto', 'departemen.nama_dept')
            ->where('karyawan.nik', $nik)
            ->first();
    }

    return view('presensi.cetaklaporan', compact('presensi', 'periode', 'karyawan'));
}

public function rekap()
{
    $namabulan = [
        "", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    return view('presensi.rekap', compact('namabulan'));
}

public function cetakrekap(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        $namabulan = [
            "", "Januari", "Februari", "Maret", "April", "Mei", "Juni",
            "Juli", "Agustus", "September", "Oktober", "November", "Desember"
        ];
        $periode = ($bulan && $tahun) ? $namabulan[(int)$bulan] . " " . $tahun : 'Semua Periode';

        $rekap = DB::table('karyawan')
            ->leftJoin('presensi', function ($join) use ($bulan, $tahun) {
                $join->on('karyawan.nik', '=', 'presensi.nik')
                     ->whereRaw('MONTH(presensi.tgl_presensi) = ?', [$bulan])
                     ->whereRaw('YEAR(presensi.tgl_presensi) = ?', [$tahun]);
            })
            ->selectRaw('karyawan.nik, karyawan.nama_lengkap,
            MAX(IF(DAY(tgl_presensi) = 1,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_1,
            MAX(IF(DAY(tgl_presensi) = 2,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_2,
            MAX(IF(DAY(tgl_presensi) = 3,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_3,
            MAX(IF(DAY(tgl_presensi) = 4,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_4,
            MAX(IF(DAY(tgl_presensi) = 5,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_5,
            MAX(IF(DAY(tgl_presensi) = 6,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_6,
            MAX(IF(DAY(tgl_presensi) = 7,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_7,
            MAX(IF(DAY(tgl_presensi) = 8,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_8,
            MAX(IF(DAY(tgl_presensi) = 9,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_9,
            MAX(IF(DAY(tgl_presensi) = 10,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_10,
            MAX(IF(DAY(tgl_presensi) = 11,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_11,
            MAX(IF(DAY(tgl_presensi) = 12,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_12,
            MAX(IF(DAY(tgl_presensi) = 13,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_13,
            MAX(IF(DAY(tgl_presensi) = 14,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_14,
            MAX(IF(DAY(tgl_presensi) = 15,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_15,
            MAX(IF(DAY(tgl_presensi) = 16,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_16,
            MAX(IF(DAY(tgl_presensi) = 17,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_17,
            MAX(IF(DAY(tgl_presensi) = 18,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_18,
            MAX(IF(DAY(tgl_presensi) = 19,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_19,
            MAX(IF(DAY(tgl_presensi) = 20,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_20,
            MAX(IF(DAY(tgl_presensi) = 21,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_21,
            MAX(IF(DAY(tgl_presensi) = 22,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_22,
            MAX(IF(DAY(tgl_presensi) = 23,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_23,
            MAX(IF(DAY(tgl_presensi) = 24,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_24,
            MAX(IF(DAY(tgl_presensi) = 25,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_25,
            MAX(IF(DAY(tgl_presensi) = 26,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_26,
            MAX(IF(DAY(tgl_presensi) = 27,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_27,
            MAX(IF(DAY(tgl_presensi) = 28,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_28,
            MAX(IF(DAY(tgl_presensi) = 29,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_29,
            MAX(IF(DAY(tgl_presensi) = 30,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_30,
            MAX(IF(DAY(tgl_presensi) = 31,CONCAT(jam_in,"-",IFNULL(jam_out,"00:00:00")),"")) as tgl_31')
            ->groupBy('karyawan.nik', 'karyawan.nama_lengkap')
            ->get();

        return view('presensi.cetakrekap', compact('rekap', 'periode', 'namabulan'));
    }

    public function izinsakit(Request $request)
    {
        $query = DB::table('pengajuan_izin')
            ->join('karyawan', 'pengajuan_izin.nik', '=', 'karyawan.nik')
            ->select('pengajuan_izin.*', 'karyawan.nama_lengkap');

        // Filter berdasarkan tanggal dari
        if ($request->has('dari') && $request->dari != '') {
            $query->whereDate('tgl_izin', '>=', $request->dari);
        }

        // Filter berdasarkan tanggal sampai
        if ($request->has('sampai') && $request->sampai != '') {
            $query->whereDate('tgl_izin', '<=', $request->sampai);
        }

        // Filter berdasarkan pencarian (NIK atau Nama Lengkap)
        if ($request->has('cari') && $request->cari != '') {
            $search = $request->cari;
            $query->where(function ($q) use ($search) {
                $q->where('pengajuan_izin.nik', 'like', "%{$search}%")
                  ->orWhere('karyawan.nama_lengkap', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status approved
        if ($request->has('status_approved') && $request->status_approved != '') {
            $query->where('status_approved', $request->status_approved);
        }

        $izinsakit = $query->orderBy('tgl_izin', 'desc')->get();

        return view('presensi.izinsakit', compact('izinsakit'));
    }

    public function approveizinsakit(Request $request)
    {
        $id = $request->id;
        $status_approved = $request->status_approved;

        $update = DB::table('pengajuan_izin')
            ->where('id', $id)
            ->update(['status_approved' => $status_approved]);

        if ($update) {
            return redirect()->route('izinsakit')->with('success', 'Status approval berhasil diubah');
        } else {
            return redirect()->route('izinsakit')->with('error', 'Gagal mengubah status approval');
        }
    }

}