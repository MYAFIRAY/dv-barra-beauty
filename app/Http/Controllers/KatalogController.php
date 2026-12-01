<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');

        $query = Produk::where('stok', '>', 0)->orderBy('created_at', 'desc');

        if ($search) {
            $query->where('nama_produk', 'like', "%{$search}%");
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $produks = $query->get();

        return view('customer.katalog', compact('produks'));
    }
}