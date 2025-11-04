<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hariini = date('Y-m-d');
        $bulanini = date('m') * 1;
        $tahunini = date('Y');
        $nik = Auth::guard('karyawan')->user()->nik;
        $presensihariini = DB::table('presensi')->where('tgl_presensi', $hariini)->where('nik', $nik)->first();
        $historibulanini = DB::table('presensi')
        ->whereRaw('MONTH(tgl_presensi) = ' . $bulanini . ' AND YEAR(tgl_presensi) = ' . $tahunini . ' AND nik = ' . $nik)
        ->orderBy('tgl_presensi', 'desc')
        ->get();

        $rekappresensi = DB::table('presensi')
        ->selectRaw('COUNT(nik) as jumlahhadir, SUM(IF(jam_in < "08:00:00", 1, 0)) as jumlahtelat')
        ->where('nik', $nik)
        ->whereRaw('MONTH(tgl_presensi) = ' . $bulanini . ' AND YEAR(tgl_presensi) = ' . $tahunini)
        ->first();

        $leaderboard = DB::table('presensi')
        ->join('karyawan', 'presensi.nik', '=', 'karyawan.nik')
        ->where('tgl_presensi', $hariini)
        ->orderBy('jam_in', 'asc')
        ->get();
        $namabulan = ["", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        
        $rekapizin = DB::table('pengajuan_izin')
        ->selectRaw('SUM(IF(status="i",1,0)) as jumlahizin, SUM(IF(status="s",1,0)) as jumlahsakit')
        ->where('nik', $nik)
        ->whereRaw('MONTH(tgl_izin) = ' . $bulanini . ' AND YEAR(tgl_izin) = ' . $tahunini)
        ->where('status_approved', '1')
        ->first();
        return view('dashboard.dashboard', compact('presensihariini', 'historibulanini', 'namabulan', 
        'bulanini', 'tahunini', 'rekappresensi', 'leaderboard', 'rekapizin'));
    }

    public function dashboardadmin()
    {
        $hariini = date('Y-m-d');
        $rekappresensi = DB::table('presensi')
        ->selectRaw('COUNT(nik) as jumlahhadir, SUM(IF(jam_in > "08:00:00", 1, 0)) as jumlahtelat')
        ->where('tgl_presensi', $hariini)
        ->first();

        $rekapizin = DB::table('pengajuan_izin')
        ->selectRaw('SUM(IF(status="i",1,0)) as jumlahizin, SUM(IF(status="s",1,0)) as jumlahsakit')
        ->where('tgl_izin', $hariini)
        ->where('status_approved', '1')
        ->first();

        return view('dashboard.dashboardadmin', compact('rekappresensi', 'rekapizin'));
    }
}
