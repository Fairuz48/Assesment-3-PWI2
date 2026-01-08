<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class AccountController extends Controller
{
    /**
     * Tampilkan halaman profil akun
     */
    public function index()
    {
        return view('pages.account');
    }

    /**
     * Handle Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Hapus Akun & Semua Data Foto Terkait
     */
    public function destroy(Request $request)
    {
        $user = Auth::user();

        try {
            \DB::transaction(function () use ($user) {
                // 1. Hapus file fisik (WAJIB sebelum hapus user)
                // Kita ambil relasi photos()
                foreach ($user->photos as $photo) {
                    if (Storage::disk('public')->exists('photos/' . $photo->filename)) {
                        Storage::disk('public')->delete('photos/' . $photo->filename);
                    }
                }

                // 2. Logout secara paksa
                Auth::logout();

                // 3. Hapus User (Foto di database akan ikut terhapus jika ada onDelete cascade)
                $user->delete();
            });

            // 4. Bersihkan Session
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Sistem gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }
}