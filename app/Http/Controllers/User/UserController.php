<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class UserController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')->get();

        return view('user.dashboard', compact('produks'));
    }
}