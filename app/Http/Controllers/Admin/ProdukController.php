<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Exports\ProdukExport;
use App\Imports\ProdukImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        
        $produks = Produk::with('kategori')
            ->when($search, function ($query, $search) {
                return $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->paginate(8);
        
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $stokTipis = Produk::where('stok', '<', 5)->count();
        $totalStok = Produk::sum('stok');
        
        return view('admin.produk.index', compact('produks', 'totalProduk', 'totalKategori', 'stokTipis', 'totalStok'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,webp'
        ]);

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('produk'), $gambar);
        }

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'kategori_id' => $request->kategori_id,
            'gambar' => $gambar
        ]);

        return redirect()->route('pro.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg,webp'
        ]);

        $produk = Produk::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('produk'), $gambar);
            $produk->gambar = $gambar;
        }

        $produk->nama_produk = $request->nama_produk;
        $produk->harga = $request->harga;
        $produk->stok = $request->stok;
        $produk->kategori_id = $request->kategori_id;
        $produk->save();

        return redirect()->route('pro.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('pro.index')->with('success', 'Produk berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new ProdukExport, 'produk.xlsx');
    }

    public function importExcel(Request $request)
    {
        Excel::import(new ProdukImport, $request->file('file'));

        return redirect()->back()->with('success', '✅ Import berhasil! Data produk telah ditambahkan.');
    }

    public function exportPdf()
    {
        $produks = Produk::with('kategori')->get();
        $pdf = Pdf::loadView('admin.produk.pdf', compact('produks'));
        return $pdf->download('produk.pdf');
    }
}