<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Models\Karyawan;

class KaryawanController extends Controller
{
    // Daftar jabatan yang tersedia
    private $jabatanList = [
        'Manager',
        'Supervisor', 
        'Staff',
        'Admin',
        'Operator',
        'Analyst',
        'Director',
        'Coordinator'
    ];

    public function index(Request $request)
    {
        $query = DB::table('karyawan')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->select('karyawan.*', 'departemen.nama_dept');

        // Fitur pencarian
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('karyawan.nik', 'like', '%' . $searchTerm . '%')
                  ->orWhere('karyawan.nama_lengkap', 'like', '%' . $searchTerm . '%')
                  ->orWhere('karyawan.jabatan', 'like', '%' . $searchTerm . '%')
                  ->orWhere('karyawan.no_hp', 'like', '%' . $searchTerm . '%')
                  ->orWhere('departemen.nama_dept', 'like', '%' . $searchTerm . '%');
            });
        }

        // Fitur filter departemen
        if ($request->has('department') && !empty($request->department) && $request->department !== 'all') {
            $query->where('departemen.nama_dept', $request->department);
        }

        // Fitur sorting
        $sortField = $request->get('sort', 'nama_lengkap');
        $sortDirection = $request->get('direction', 'asc');
        
        $allowedSortFields = ['nik', 'nama_lengkap', 'jabatan', 'no_hp', 'nama_dept'];
        if (in_array($sortField, $allowedSortFields)) {
            if ($sortField == 'nama_dept') {
                $query->orderBy('departemen.nama_dept', $sortDirection);
            } else {
                $query->orderBy('karyawan.' . $sortField, $sortDirection);
            }
        } else {
            $query->orderBy('nama_lengkap', 'asc');
        }

        // Ambil daftar departemen untuk dropdown
        $departments = DB::table('departemen')
            ->orderBy('nama_dept', 'asc')
            ->pluck('nama_dept')
            ->unique();

        // Pagination dengan 5 data per halaman
        $karyawan = $query->paginate(5);

        return view('karyawan.index', compact('karyawan', 'sortField', 'sortDirection', 'departments'));
    }

    public function getDepartments()
    {
        $departments = DB::table('departemen')
            ->select('kode_dept', 'nama_dept')
            ->orderBy('nama_dept', 'asc')
            ->get();
            
        return response()->json($departments);
    }

    public function getJabatanList()
    {
        return response()->json($this->jabatanList);
    }

    public function create()
    {
        $departments = DB::table('departemen')
            ->select('kode_dept', 'nama_dept')
            ->orderBy('nama_dept', 'asc')
            ->get();

        return view('karyawan.create', [
            'departments' => $departments,
            'jabatanList' => $this->jabatanList
        ]);
    }

    public function store(Request $request)
{
    \Log::info('Store method called', $request->all());


$validator = Validator::make($request->all(), [
    'nik' => [
        'required',
        'unique:karyawan,nik',
        'max:5',
        'regex:/^[0-9]{5}$/', // Pastikan tepat 5 digit
    ],
    'nama_lengkap' => [
        'required',
        'max:30',
        'regex:/^[a-zA-Z\s]+$/' // Hanya huruf dan spasi
    ],
    'jabatan' => [
        'required',
        'max:50',
        'in:' . implode(',', $this->jabatanList)
    ],
    'no_hp' => [
        'required',
        'max:16', // +62814659552801 = 16 karakter
        'regex:/^\+62[0-9]{9,13}$/' // +62 diikuti 9-13 digit
    ],
    'kode_dept' => 'required|exists:departemen,kode_dept',
    'password' => [
        'required',
        'min:6',
        'confirmed'
    ],
    'password_confirmation' => 'required',
    'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
], [
    'nik.required' => 'NIK wajib diisi',
    'nik.unique' => 'NIK sudah terdaftar',
    'nik.max' => 'NIK maksimal 5 karakter',
    'nik.regex' => 'NIK harus tepat 5 digit angka',
    'nama_lengkap.required' => 'Nama lengkap wajib diisi',
    'nama_lengkap.max' => 'Nama lengkap maksimal 30 karakter',
    'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi',
    'jabatan.required' => 'Jabatan wajib dipilih',
    'jabatan.max' => 'Jabatan maksimal 50 karakter',
    'jabatan.in' => 'Jabatan yang dipilih tidak valid',
    'no_hp.required' => 'No HP wajib diisi',
    'no_hp.max' => 'No HP maksimal 16 karakter termasuk +62',
    'no_hp.regex' => 'Format No HP tidak valid. Gunakan format +62xxxxxxxxxxx (9-13 digit)',
    'kode_dept.required' => 'Departemen wajib dipilih',
    'kode_dept.exists' => 'Departemen tidak valid',
    'password.required' => 'Password wajib diisi',
    'password.min' => 'Password minimal 6 karakter',
    'password.confirmed' => 'Konfirmasi password tidak sesuai',
    'password_confirmation.required' => 'Konfirmasi password wajib diisi',
    'foto.image' => 'File harus berupa gambar',
    'foto.mimes' => 'Format gambar harus jpeg, png, atau jpg',
    'foto.max' => 'Ukuran gambar maksimal 2MB'
]);

if ($validator->fails()) {
    \Log::error('Validation failed', $validator->errors()->toArray());
    return redirect()->back()
        ->withErrors($validator)
        ->withInput();
}

    try {
        DB::beginTransaction();

        $data = [
            'nik' => $request->nik,
            'nama_lengkap' => $request->nama_lengkap,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'kode_dept' => $request->kode_dept,
            'password' => Hash::make($request->password),
            'remember_token' => null, // tambahkan ini
        ];

        \Log::info('Data to be inserted', $data);

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/karyawan'), $fotoName);
            $data['foto'] = $fotoName;
        }

        // Gunakan Eloquent dengan model yang sudah diperbaiki
        $karyawan = new Karyawan();
        $karyawan->fill($data);
        $karyawan->save();

        \Log::info('Insert successful', ['nik' => $request->nik]);

        DB::commit();

        return redirect()->route('karyawan.create')
            ->with('success', 'Data karyawan berhasil ditambahkan');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error storing karyawan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
            ->withInput();
    }
}

public function edit($nik)
{
    $karyawan = DB::table('karyawan')
        ->where('nik', $nik)
        ->first();

    if (!$karyawan) {
        return redirect()->route('karyawan')->with('error', 'Karyawan tidak ditemukan');
    }

    $departments = DB::table('departemen')
        ->select('kode_dept', 'nama_dept')
        ->orderBy('nama_dept', 'asc')
        ->get();

    return view('karyawan.edit', [
        'karyawan' => $karyawan,
        'departments' => $departments,
        'jabatanList' => $this->jabatanList
    ]);
}

public function update(Request $request, $nik)
{
    \Log::info('Update method called', $request->all());

    $validator = Validator::make($request->all(), [
        'nama_lengkap' => [
            'required',
            'max:30',
            'regex:/^[a-zA-Z\s]+$/'
        ],
        'jabatan' => [
            'required',
            'max:50',
            'in:' . implode(',', $this->jabatanList)
        ],
        'no_hp' => [
            'required',
            'max:16',
            'regex:/^\+62[0-9]{9,13}$/'
        ],
        'kode_dept' => 'required|exists:departemen,kode_dept',
        'password' => [
            'nullable',
            'min:6',
            'confirmed'
        ],
        'password_confirmation' => 'nullable',
        'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
    ], [
        'nama_lengkap.required' => 'Nama lengkap wajib diisi',
        'nama_lengkap.max' => 'Nama lengkap maksimal 30 karakter',
        'nama_lengkap.regex' => 'Nama lengkap hanya boleh berisi huruf dan spasi',
        'jabatan.required' => 'Jabatan wajib dipilih',
        'jabatan.max' => 'Jabatan maksimal 50 karakter',
        'jabatan.in' => 'Jabatan yang dipilih tidak valid',
        'no_hp.required' => 'No HP wajib diisi',
        'no_hp.max' => 'No HP maksimal 16 karakter termasuk +62',
        'no_hp.regex' => 'Format No HP tidak valid. Gunakan format +62xxxxxxxxxxx (9-13 digit)',
        'kode_dept.required' => 'Departemen wajib dipilih',
        'kode_dept.exists' => 'Departemen tidak valid',
        'password.min' => 'Password minimal 6 karakter',
        'password.confirmed' => 'Konfirmasi password tidak sesuai',
        'foto.image' => 'File harus berupa gambar',
        'foto.mimes' => 'Format gambar harus jpeg, png, atau jpg',
        'foto.max' => 'Ukuran gambar maksimal 2MB'
    ]);

    if ($validator->fails()) {
        \Log::error('Validation failed', $validator->errors()->toArray());
        return redirect()->back()
            ->withErrors($validator)
            ->withInput();
    }

    try {
        DB::beginTransaction();

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'kode_dept' => $request->kode_dept,
        ];

        // Jika password diisi, maka update password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoName = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/karyawan'), $fotoName);
            $data['foto'] = $fotoName;

            // Hapus foto lama jika ada
            $oldFoto = DB::table('karyawan')->where('nik', $nik)->value('foto');
            if ($oldFoto && file_exists(public_path('uploads/karyawan/' . $oldFoto))) {
                unlink(public_path('uploads/karyawan/' . $oldFoto));
            }
        }

        // Update data
        DB::table('karyawan')
            ->where('nik', $nik)
            ->update($data);

        \Log::info('Update successful', ['nik' => $nik]);

        DB::commit();

        return redirect()->route('karyawan.edit', $nik)
            ->with('success', 'Data karyawan berhasil diperbarui');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error updating karyawan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
            ->withInput();
    }
}

public function destroy($nik)
{
    try {
        DB::beginTransaction();

        // Cari karyawan berdasarkan NIK
        $karyawan = DB::table('karyawan')->where('nik', $nik)->first();

        if (!$karyawan) {
            return redirect()->route('karyawan')
                ->with('error', 'Karyawan tidak ditemukan');
        }

        // Hapus foto jika ada
        if ($karyawan->foto && file_exists(public_path('uploads/karyawan/' . $karyawan->foto))) {
            unlink(public_path('uploads/karyawan/' . $karyawan->foto));
        }

        // Hapus data karyawan
        DB::table('karyawan')->where('nik', $nik)->delete();

        DB::commit();

        return redirect()->route('karyawan')
            ->with('success', 'Data karyawan berhasil dihapus');

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error deleting karyawan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return redirect()->route('karyawan')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function show($nik)
{
    try {
        $karyawan = DB::table('karyawan')
            ->join('departemen', 'karyawan.kode_dept', '=', 'departemen.kode_dept')
            ->select('karyawan.*', 'departemen.nama_dept')
            ->where('karyawan.nik', $nik)
            ->first();

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan'
            ], 404);
        }

        // Format data untuk response
        $data = [
            'nik' => $karyawan->nik,
            'nama_lengkap' => $karyawan->nama_lengkap,
            'jabatan' => $karyawan->jabatan,
            'no_hp' => $karyawan->no_hp,
            'nama_dept' => $karyawan->nama_dept,
            'foto' => $karyawan->foto ? asset('uploads/karyawan/' . $karyawan->foto) : null,
            'created_at' => $karyawan->created_at ? \Carbon\Carbon::parse($karyawan->created_at)->translatedFormat('d F Y H:i') : '-',
            'updated_at' => $karyawan->updated_at ? \Carbon\Carbon::parse($karyawan->updated_at)->translatedFormat('d F Y H:i') : '-'
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);

    } catch (\Exception $e) {
        \Log::error('Error fetching karyawan detail: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan saat mengambil data: ' . $e->getMessage()
        ], 500);
    }
}

}