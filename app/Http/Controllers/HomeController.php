<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Foto;
use App\Models\Album;
use App\Models\likefoto;
use App\Models\komentarfoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $fotos = Foto::with(['user', 'album'])->latest('id')->get();
        // Cek jika user login untuk menampilkan album di form upload
        $albums = Auth::check() ? Album::where('UserID', Auth::id())->get() : collect([]);
        
        return view('home', compact('fotos', 'albums'));
    }

    public function show($id)
    {
        $foto = Foto::with(['user', 'album', 'comments.user', 'likes'])->findOrFail($id);
        return view('foto.show', compact('foto'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'JudulFoto' => 'required',
            'DeskripsiFoto' => 'required',
            'LokasiFile' => 'required|image|max:2048',
            'AlbumID' => 'required|exists:album,id',
        ]);

        $path = $request->file('LokasiFile')->store('fotos', 'public');

        Foto::create([
            'JudulFoto' => $request->JudulFoto,
            'DeskripsiFoto' => $request->DeskripsiFoto,
            'TanggalUnggah' => now(),
            'LokasiFile' => $path,
            'AlbumID' => $request->AlbumID,
            'UserID' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Foto berhasil diunggah');
    }

    public function storeAlbum(Request $request)
    {
        $request->validate([
            'NamaAlbum' => 'required',
            'Deskripsi' => 'required',
        ]);

        Album::create([
            'NamaAlbum' => $request->NamaAlbum,
            'Deskripsi' => $request->Deskripsi,
            'TanggalDibuat' => now(),
            'UserID' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Album berhasil dibuat');
    }

    public function like(Request $request, $id)
    {
        $foto = Foto::find($id);
        if (!$foto) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan');
        }

        $userId = Auth::id();
        $existingLike = likefoto::where('FotoID', $id)->where('UserID', $userId)->first();

        if ($existingLike) {
            $existingLike->delete();
            return redirect()->back()->with('success', 'Like dihapus');
        } else {
            likefoto::create([
                'FotoID' => $id,
                'UserID' => $userId,
                'TanggalLike' => now(),
            ]);
            return redirect()->back()->with('success', 'Foto disukai');
        }
    }

    public function comment(Request $request, $id)
    {
        $request->validate([
            'IsiKomentar' => 'required'
        ]);

        komentarfoto::create([
            'FotoID' => $id,
            'UserID' => Auth::id(),
            'IsiKomentar' => $request->IsiKomentar,
            'TanggalKomentar' => now(),
        ]);

        return redirect()->back()->with('success', 'Komentar ditambahkan');
    }

    public function deleteComment($id)
    {
        $comment = komentarfoto::findOrFail($id);

        // Hanya admin yang bisa hapus komentar (Sesuai request: "hanya admin")
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Hanya admin yang berhak menghapus komentar.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Komentar dihapus');
    }

    public function destroy($id)
    {
        $foto = Foto::findOrFail($id);
        
        // Hanya admin yang boleh menghapus foto
        if (Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Hanya admin yang berhak menghapus foto ini');
        }

        if ($foto->LokasiFile && Storage::disk('public')->exists($foto->LokasiFile)) {
            Storage::disk('public')->delete($foto->LokasiFile);
        }

        // Hapus related comments dan likes terlebih dahulu untuk menghindari constraint error
        $foto->comments()->delete();
        $foto->likes()->delete();

        $foto->delete();

        return redirect()->route('home')->with('success', 'Foto berhasil dihapus');
    }
}
