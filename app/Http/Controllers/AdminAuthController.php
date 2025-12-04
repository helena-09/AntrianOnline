<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function loginPage()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        // Validasi form
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Cari admin berdasarkan username
        $admin = Admin::where('username', $request->username)->first();

        if (!$admin) {
            return back()->with('error', 'Username tidak ditemukan!');
        }

        // Cek password
        if (!Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Password salah!');
        }

        // Simpan session login
        session([
            'admin_logged_in' => true,
            'admin_username' => $admin->username,
        ]);

        return redirect('/admin/dashboard');
    }
}
