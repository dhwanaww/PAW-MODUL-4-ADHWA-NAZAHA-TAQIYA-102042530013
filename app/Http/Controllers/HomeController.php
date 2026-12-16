<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian, filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        $query = Buku::query();
        // TODO 3: Lengkapi logika index():
        // 1. Buat query pencarian berdasarkan judul, penulis, atau penerbit jika ada input 'search'
        $query->when($request->filled('search'), function ($q) use ($request) {
        $search = $request->search;

        $q->where(function ($subQuery) use ($search) {
            $subQuery->where('judul', 'like', "%{$search}%")
                     ->orWhere('penulis', 'like', "%{$search}%")
                     ->orWhere('penerbit', 'like', "%{$search}%");
        });
    });
        // 2. Tambahkan filter penerbit dan filter ketersediaan stok jika ada input 'penerbit' / 'status'
         $query->when($request->filled('penerbit'), function ($q) use ($request) {
            $q->where('penerbit', $request->penerbit);
        });
        // 3. Tambahkan pengurutan data berdasarkan input 'sort' (judul, tahun, stok, default: latest)
        $query->when($request->filled('status'), function ($q) use ($request) {
        if ($request->status == 'tersedia') {
            $q->where('stok', '>', 0);
        } elseif ($request->status == 'habis') {
            $q->where('stok', '<=', 0);
        }
    });

        // 4. Lakukan paginasi 8 data dengan withQueryString()
        switch ($request->sort) {
        case 'judul':
            $query->orderBy('judul', 'asc');
            break;

        case 'tahun':
            $query->orderBy('tahun_terbit', 'desc');
            break;

        case 'stok':
            $query->orderBy('stok', 'desc');
            break;

        default:
            $query->latest();
            break;
    }
        // 5. Ambil list penerbit unik untuk opsi dropdown filter
        $buku = $query->paginate(8)->withQueryString();
        // 6. Return view 'home' dengan data buku dan list penerbit
         $listPenerbit = Buku::whereNotNull('penerbit')
        ->where('penerbit', '!=', '')
        ->distinct()
        ->orderBy('penerbit')
        ->pluck('penerbit');

        $buku = Buku::paginate(8);
        $listPenerbit = collect();

        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan halaman detail informasi sebuah buku untuk publik/mahasiswa.
     */
    public function show(Buku $buku)
    {
        // TODO 3: Kembalikan view 'home_show' membawa data $buku
         return view('home', compact('buku', 'listPenerbit'));
        return view('home_show', compact('buku'));
    }
}
