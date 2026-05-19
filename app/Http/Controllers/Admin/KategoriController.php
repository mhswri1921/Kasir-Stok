<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $kategoris = Kategori::when($search, function ($query) use ($search) {

            $query->where('nama_kategori', 'like', '%'.$search.'%');

        })->latest()->get();

        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $gambar = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('kategori'), $gambar);
        }

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'gambar' => $gambar
        ]);

        return redirect()->route('kat.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);

        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif'
        ]);

        $kategori = Kategori::findOrFail($id);

        if ($request->hasFile('gambar')) {

            $file = $request->file('gambar');

            $gambar = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('kategori'), $gambar);

            $kategori->gambar = $gambar;
        }

        $kategori->nama_kategori = $request->nama_kategori;

        $kategori->save();

        return redirect()->route('kat.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        $kategori->delete();

        return redirect()->route('kat.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}