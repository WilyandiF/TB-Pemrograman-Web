<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Riwayat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonasiController extends Controller
{
    // Halaman Publik
    public function index()
    {
        $donasis = Donasi::latest()->get();
        return view('donasi.index', compact('donasis'))->with('isAdmin', false);
    }

    // Halaman Dashboard Admin
    public function admin()
    {
        if (!session('is_admin_logged_in')) {
            return redirect()->route('login.form')->with('error', 'Silakan login dulu!');
        }

        $donasis = Donasi::latest()->get();
        $riwayats = Riwayat::with('donasi')->latest()->get();

        return view('donasi.index', compact('donasis', 'riwayats'))->with('isAdmin', true);
    }

    // Form Tambah Campaign
    public function create()
    {
        if (!session('is_admin_logged_in')) return redirect('/');
        return view('donasi.create');
    }

    // Proses Simpan Campaign Baru
    public function store(Request $request)
    {
        if (!session('is_admin_logged_in')) return redirect('/');

        $request->validate([
            'judul' => 'required|max:255',
            'target_dana' => 'required|numeric',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'deskripsi' => 'required',
        ]);

        $imagePath = $request->file('gambar')->store('donasi-images', 'public');

        Donasi::create([
            'judul' => $request->judul,
            'gambar' => $imagePath,
            'deskripsi' => $request->deskripsi,
            'penyelenggara' => $request->penyelenggara ?? 'Mahasiswa ITG',
            'target_dana' => $request->target_dana,
            'dana_terkumpul' => 0
        ]);

        return redirect()->route('admin.home')->with('success', 'Program donasi berhasil diterbitkan!');
    }

    // --- FUNGSI EDIT YANG TADI ERROR ---
    public function edit($id)
    {
        if (!session('is_admin_logged_in')) return redirect('/');
        
        $donasi = Donasi::findOrFail($id);
        return view('donasi.edit', compact('donasi'));
    }

    // Proses Update Data
    public function update(Request $request, $id)
    {
        if (!session('is_admin_logged_in')) return redirect('/');

        $request->validate([
            'judul' => 'required|max:255',
            'target_dana' => 'required|numeric',
            'deskripsi' => 'required',
        ]);

        $donasi = Donasi::findOrFail($id);
        $data = $request->except(['gambar']);

        if ($request->hasFile('gambar')) {
            if ($donasi->gambar) {
                Storage::disk('public')->delete($donasi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('donasi-images', 'public');
        }

        $donasi->update($data);

        return redirect()->route('admin.home')->with('success', 'Data berhasil diperbarui!');
    }

    // Hapus Campaign
    public function destroy($id)
    {
        if (!session('is_admin_logged_in')) return redirect('/');

        $donasi = Donasi::findOrFail($id);
        if ($donasi->gambar) {
            Storage::disk('public')->delete($donasi->gambar);
        }
        $donasi->delete();

        return redirect()->route('admin.home')->with('success', 'Campaign berhasil dihapus!');
    }

    // Proses Donasi dari User
    public function donasiNow(Request $request, $id)
    {
        $request->validate([
            'nama_donatur' => 'required|string|max:255',
            'nominal_donasi' => 'required|numeric|min:1000',
        ]);

        $donasi = Donasi::findOrFail($id);
        
        Riwayat::create([
            'donasi_id' => $id,
            'nama_donatur' => $request->nama_donatur,
            'nominal' => $request->nominal_donasi,
        ]);

        $donasi->increment('dana_terkumpul', $request->nominal_donasi);

        return redirect()->back()->with('success', "Terima kasih Kak $request->nama_donatur!");
    }

    // Login & Logout Admin
    public function showLogin() { return view('login_admin'); }

    public function processLogin(Request $request)
    {
        if ($request->password == 'admin123') {
            session(['is_admin_logged_in' => true]);
            return redirect()->route('admin.home');
        }
        return back()->with('error', 'Password salah!');
    }

    public function logout()
    {
        session()->forget('is_admin_logged_in');
        return redirect()->route('home');
    }
}