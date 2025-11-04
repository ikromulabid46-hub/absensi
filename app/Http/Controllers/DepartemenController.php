<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DepartemenController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('departemen');

        // Fitur pencarian
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('kode_dept', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nama_dept', 'like', '%' . $searchTerm . '%');
            });
        }

        // Fitur sorting
        $sortField = $request->get('sort', 'nama_dept');
        $sortDirection = $request->get('direction', 'asc');
        
        $allowedSortFields = ['kode_dept', 'nama_dept'];
        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        } else {
            $query->orderBy('nama_dept', 'asc');
        }

        // Hitung statistik
        $totalDepartemen = DB::table('departemen')->count();
        $totalKaryawan = DB::table('karyawan')->count();
        
        // Departemen dengan karyawan terbanyak
        $mostEmployeesDept = DB::table('karyawan')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->select('departemen.nama_dept', DB::raw('COUNT(*) as total_karyawan'))
            ->groupBy('departemen.nama_dept')
            ->orderBy('total_karyawan', 'desc')
            ->first();

        // Rata-rata karyawan per departemen
        $avgEmployeesPerDept = $totalDepartemen > 0 ? round($totalKaryawan / $totalDepartemen, 1) : 0;

        // Pagination dengan 10 data per halaman
        $departemen = $query->paginate(10);

        return view('departemen.index', compact(
            'departemen', 
            'sortField', 
            'sortDirection',
            'totalDepartemen',
            'totalKaryawan',
            'mostEmployeesDept',
            'avgEmployeesPerDept'
        ));
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_dept' => [
                'required',
                'unique:departemen,kode_dept',
                'max:10',
                'regex:/^[A-Z0-9]+$/'
            ],
            'nama_dept' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/'
            ]
        ], [
            'kode_dept.required' => 'Kode departemen wajib diisi',
            'kode_dept.unique' => 'Kode departemen sudah terdaftar',
            'kode_dept.max' => 'Kode departemen maksimal 10 karakter',
            'kode_dept.regex' => 'Kode departemen hanya boleh berisi huruf kapital dan angka',
            'nama_dept.required' => 'Nama departemen wajib diisi',
            'nama_dept.max' => 'Nama departemen maksimal 50 karakter',
            'nama_dept.regex' => 'Nama departemen hanya boleh berisi huruf dan spasi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::table('departemen')->insert([
                'kode_dept' => $request->kode_dept,
                'nama_dept' => $request->nama_dept,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return redirect()->route('departemen.create')
                ->with('success', 'Data departemen berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($kode_dept)
{
    try {
        \Log::info('Fetching departemen detail for: ' . $kode_dept);

        $departemen = DB::table('departemen')
            ->where('kode_dept', $kode_dept)
            ->first();

        if (!$departemen) {
            \Log::warning('Departemen not found: ' . $kode_dept);
            return response()->json([
                'success' => false,
                'message' => 'Departemen tidak ditemukan'
            ], 404);
        }

        // Hitung jumlah karyawan di departemen ini
        $jumlahKaryawan = DB::table('karyawan')
            ->where('kode_dept', $kode_dept)
            ->count();

        // Data karyawan di departemen ini
        $karyawan = DB::table('karyawan')
            ->where('kode_dept', $kode_dept)
            ->select('nik', 'nama_lengkap', 'jabatan')
            ->get();

        $data = [
            'kode_dept' => $departemen->kode_dept,
            'nama_dept' => $departemen->nama_dept,
            'jumlah_karyawan' => $jumlahKaryawan,
            'karyawan' => $karyawan,
            // Hapus created_at dan updated_at karena tidak ada di tabel
        ];

        \Log::info('Departemen data fetched successfully: ' . $kode_dept);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);

    } catch (\Exception $e) {
        \Log::error('Error fetching departemen detail: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);
    }
}

public function edit($kode_dept)
{
    $departemen = DB::table('departemen')
        ->where('kode_dept', $kode_dept)
        ->first();

    if (!$departemen) {
        return redirect()->route('departemen.index')->with('error', 'Departemen tidak ditemukan');
    }

    return view('departemen.edit', compact('departemen'));
}

    public function update(Request $request, $kode_dept)
    {
        $validator = Validator::make($request->all(), [
            'nama_dept' => [
                'required',
                'max:50',
                'regex:/^[a-zA-Z\s]+$/'
            ]
        ], [
            'nama_dept.required' => 'Nama departemen wajib diisi',
            'nama_dept.max' => 'Nama departemen maksimal 50 karakter',
            'nama_dept.regex' => 'Nama departemen hanya boleh berisi huruf dan spasi'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::table('departemen')
                ->where('kode_dept', $kode_dept)
                ->update([
                    'nama_dept' => $request->nama_dept,
                    'updated_at' => now()
                ]);

            return redirect()->route('departemen.edit', $kode_dept)
                ->with('success', 'Data departemen berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($kode_dept)
    {
        try {
            // Cek apakah ada karyawan yang menggunakan departemen ini
            $karyawanCount = DB::table('karyawan')
                ->where('kode_dept', $kode_dept)
                ->count();

            if ($karyawanCount > 0) {
                return redirect()->route('departemen.index')
                    ->with('error', 'Tidak dapat menghapus departemen karena masih ada karyawan yang terdaftar');
            }

            // Hapus departemen
            DB::table('departemen')
                ->where('kode_dept', $kode_dept)
                ->delete();

            return redirect()->route('departemen.index')
                ->with('success', 'Data departemen berhasil dihapus');

        } catch (\Exception $e) {
            \Log::error('Error deleting departemen: ' . $e->getMessage());
            return redirect()->route('departemen.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}