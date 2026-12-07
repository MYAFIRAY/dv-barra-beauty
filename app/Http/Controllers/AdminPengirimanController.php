<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
<<<<<<< HEAD
use App\Models\RiwayatPengiriman;

class AdminPengirimanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Ambil pesanan yang sedang diproses atau dikirim beserta riwayat pengirimannya
        $query = Pesanan::with('riwayatPengiriman')
            ->whereIn('status_pesanan', ['Diproses', 'Dikirim']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_pesanan', 'like', "%{$search}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                    ->orWhere('no_resi', 'like', "%{$search}%");
=======

class AdminPengirimanController extends Controller
{
   public function index(Request $request)
    {
        $search = $request->input('search');
        
        // Ambil pesanan yang sedang diproses atau dikirim
        $query = Pesanan::whereIn('status_pesanan', ['Diproses', 'Dikirim']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('no_pesanan', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_resi', 'like', "%{$search}%");
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
            });
        }

        // Variabel diubah menjadi $pengirimans (pakai 's') agar cocok dengan file view
        $pengirimans = $query->orderBy('updated_at', 'desc')->get();

        return view('admin.pengiriman.index', compact('pengirimans'));
    }

    // Menyimpan nomor resi yang diinput admin/kasir
    public function update(Request $request, $id)
    {
        $request->validate([
            'no_resi' => 'required|string|max:255',
        ]);

        $pesanan = Pesanan::findOrFail($id);
<<<<<<< HEAD
        $resiBaruDiinput = empty($pesanan->no_resi);

        $pesanan->no_resi = $request->no_resi;

=======
        $pesanan->no_resi = $request->no_resi;
        
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
        // Otomatis ubah status menjadi "Dikirim" jika resi diinput
        if ($pesanan->status_pesanan == 'Diproses') {
            $pesanan->status_pesanan = 'Dikirim';
        }
<<<<<<< HEAD

        $pesanan->save();

        // Catat riwayat awal otomatis jika ini pertama kali resi diinput
        if ($resiBaruDiinput) {
            RiwayatPengiriman::create([
                'pesanan_id'        => $pesanan->id,
                'status_pengiriman' => 'Diserahkan ke Kurir',
                'lokasi'            => 'Gudang / Toko DV Barra Beauty',
                'keterangan'        => 'Nomor resi ' . $request->no_resi . ' (' . $pesanan->kurir . ') telah diinput.',
            ]);
        }

        return redirect()->back()->with('success', 'Nomor resi pengiriman berhasil disimpan dan status diperbarui!');
    }

    // Menambahkan riwayat posisi & status paket secara berkala oleh Admin/Kasir
    public function storeRiwayat(Request $request, $id)
    {
        $request->validate([
            'status_pengiriman' => 'required|string|max:100',
            'lokasi'            => 'nullable|string|max:150',
            'keterangan'        => 'nullable|string|max:255',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        RiwayatPengiriman::create([
            'pesanan_id'        => $pesanan->id,
            'status_pengiriman' => $request->status_pengiriman,
            'lokasi'            => $request->lokasi,
            'keterangan'        => $request->keterangan,
        ]);

        // Jika status pengiriman sudah diterima/selesai, update juga status_pesanan
        if (in_array(strtolower($request->status_pengiriman), ['diterima', 'pesanan diterima', 'selesai'])) {
            $pesanan->status_pesanan = 'Selesai';
            $pesanan->save();
        } elseif ($pesanan->status_pesanan == 'Diproses') {
            $pesanan->status_pesanan = 'Dikirim';
            $pesanan->save();
        }

        return redirect()->back()->with('success', 'Riwayat posisi paket berhasil ditambahkan!');
    }
=======
        
        $pesanan->save();

        return redirect()->back()->with('success', 'Nomor resi pengiriman berhasil disimpan dan status diperbarui!');
    }
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
}