<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function gallery()
    {
        // Gunakan auth()->user()->photos jika relasi sudah ada di Model User
        $photos = auth()->user()->photos()->latest()->get();
        return view('pages.gallery', compact('photos'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|string'
            ]);

            $image = $request->image;
            $image = preg_replace('/^data:image\/\w+;base64,/', '', $image);
            $image = base64_decode($image);

            $filename = Str::random(20) . '.png';

            // Pastikan folder 'photos' otomatis dibuat jika belum ada
            Storage::disk('public')->put('photos/' . $filename, $image);

            // Simpan ke database
            $photo = Photo::create([
                'user_id' => auth()->id(),
                'filename' => $filename
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil disimpan',
                'url' => asset('storage/photos/' . $filename)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() // Ini akan membantu kamu debug jika gagal
            ], 500);
        }
    }

    public function destroy($id) // Harus $id sesuai rute {id}
    {
        // Cari foto berdasarkan ID dan milik User yang sedang login
        $photo = Photo::where('id', $id)->where('user_id', auth()->id())->first();

        if ($photo) {
            // Hapus file fisik dari folder storage
            Storage::disk('public')->delete('photos/' . $photo->filename);
            
            // Hapus data dari database
            $photo->delete();

            return response()->json(['success' => true, 'message' => 'Foto dihapus']);
        }
    }

    public function edit($id) {
        $photo = Photo::findOrFail($id);
        $allPhotos = Photo::all(); // Tambahkan ini
        return view('pages.edit', compact('photo', 'allPhotos'));
    }
    public function update(Request $request, $id)
    {
        $photo = Photo::findOrFail($id);

        if ($request->has('image')) {
            $imageData = $request->input('image');
            
            // Bersihkan string Base64
            $image = str_replace('data:image/png;base64,', '', $imageData);
            $image = str_replace(' ', '+', $image);
            
            // Simpan file (menimpa file lama atau buat baru)
            $filename = $photo->filename; // Tetap pakai nama lama
            \Storage::disk('public')->put('photos/' . $filename, base64_decode($image));

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }
}