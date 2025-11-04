<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function proseslogin(Request $request)
    {
        // Deteksi jika request dari mobile device
        $isMobile = preg_match('/iPhone|iPad|iPod|Android/i', $request->userAgent());
        
        // Jika method bukan POST, handle berdasarkan tipe request
        if (!$request->isMethod('post')) {
            if ($isMobile || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Please use the login form'
                ], 405);
            }
            
            return redirect()->route('login')->with('error', 'Silakan gunakan form login');
        }

        // Validasi input
        $request->validate([
            'nik' => 'required',
            'password' => 'required'
        ]);

        if (Auth::guard('karyawan')->attempt([
            'nik' => $request->nik, 
            'password' => $request->password
        ])) {
            // Response untuk mobile/AJAX
            if ($isMobile || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'redirect' => route('dashboard')
                ]);
            }
            
            // Response untuk web
            return redirect()->route('dashboard');
        } else {
            $errorMessage = 'NIK atau Password salah!';
            
            // Response untuk mobile/AJAX - pastikan mengembalikan JSON
            if ($isMobile || $request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $errorMessage
                ], 401);
            }
            
            // Response untuk web
            return redirect()->route('login')->with('error', $errorMessage);
        }
    }

    public function proseslogout()
    {
        if (Auth::guard('karyawan')->check()) {
            Auth::guard('karyawan')->logout();
        }
        return redirect()->route('login');

    }

    public function proseslogoutadmin()
    {
        if (Auth::guard('user')->check()) {
            Auth::guard('user')->logout();
        }
        return redirect()->route('loginadmin')->with('success', 'Anda telah berhasil logout!');
    }
    
    public function prosesloginadmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if(Auth::guard('user')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboardadmin')->with('success', 'Login berhasil! Selamat datang.');
        } else {
            return redirect()->route('loginadmin')->with('error', 'Email atau password salah!');
        }
    }

}   