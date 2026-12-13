<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Produk;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PesananController extends Controller
{
    public function checkout()
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('katalog')->with('error', 'Keranjang kamu masih kosong!');
        }

        $total_belanja = 0;
        foreach ($keranjang as $item) {
            $total_belanja += $item['harga'] * $item['jumlah'];
        }

        return view('customer.checkout', compact('keranjang', 'total_belanja'));
    }

    public function prosesCheckout(Request $request)
    {
        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('katalog');
        }

        $no_pesanan = 'ORD-' . date('ymd') . '-' . strtoupper(Str::random(4));

        $pesanan = Pesanan::create([
            'no_pesanan'        => $no_pesanan,
            'nama_pelanggan'    => $request->nama_pelanggan,
            'no_wa'             => $request->no_wa,
            'alamat'            => $request->alamat,
            'total_harga'       => $request->total_harga,
            'ongkir'            => $request->ongkir,
            'total_tagihan'     => $request->total_tagihan,
            'kurir'             => $request->kurir,
            'metode_pembayaran' => 'Midtrans Payment Gateway',
            'status_pembayaran' => 'Belum Dibayar',
            'status_pesanan'    => 'Baru',
        ]);

        foreach ($keranjang as $id => $item) {
            PesananDetail::create([
                'pesanan_id'   => $pesanan->id,
                'produk_id'    => $id,
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal'     => $item['harga'] * $item['jumlah'],
            ]);

            $produk = Produk::find($id);
            if ($produk) {
                $produk->stok = $produk->stok - $item['jumlah'];
                $produk->save();
            }
        }

        session()->forget('keranjang');
        return redirect()->route('checkout.sukses', $pesanan->id);
    }

    public function sukses($id)
    {
        $pesanan = Pesanan::with('rincian.produk')->findOrFail($id);

<<<<<<< HEAD
        $serverKey = config('services.midtrans.server_key');
        $snapToken = null;

        if ($pesanan->status_pembayaran == 'Belum Dibayar' && !empty($serverKey)) {
            Config::$serverKey    = $serverKey;
            Config::$isProduction = (bool) config('services.midtrans.is_production', false);
            Config::$isSanitized  = (bool) config('services.midtrans.is_sanitized', true);
            Config::$is3ds        = (bool) config('services.midtrans.is_3ds', true);

            $params = [
                'transaction_details' => [
                    'order_id'     => $pesanan->no_pesanan,
                    'gross_amount' => (int) $pesanan->total_tagihan,
                ],
=======
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
        Config::$curlOptions  = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],
        ];

        $lastSnapOrderId = session('snap_order_' . $pesanan->id, $pesanan->no_pesanan);

        // 1. Cek status pelunasan langsung ke server Midtrans
        if ($pesanan->status_pembayaran == 'Belum Dibayar') {
            foreach (array_unique([$pesanan->no_pesanan, $lastSnapOrderId]) as $checkOrderId) {
                try {
                    /** @var object|array $statusMidtrans */
                    $statusMidtrans = Transaction::status($checkOrderId);
                    $trxStatus = is_object($statusMidtrans) ? ($statusMidtrans->transaction_status ?? '') : ($statusMidtrans['transaction_status'] ?? '');
                    $payType   = is_object($statusMidtrans) ? ($statusMidtrans->payment_type ?? 'Midtrans') : ($statusMidtrans['payment_type'] ?? 'Midtrans');

                    if (in_array($trxStatus, ['settlement', 'capture'])) {
                        $pesanan->status_pembayaran = 'Sudah Dibayar';
                        $pesanan->metode_pembayaran = 'Midtrans (' . strtoupper(str_replace('_', ' ', $payType)) . ')';
                        $pesanan->save();
                        break;
                    }
                } catch (\Exception $e) {
                    // Lanjut jika transaksi belum dibayar/dibuat
                }
            }
        }

        $snapToken = null;

        if ($pesanan->status_pembayaran == 'Belum Dibayar') {
            $itemDetails = [];
            foreach ($pesanan->rincian as $r) {
                $itemDetails[] = [
                    'id'       => 'PROD-' . $r->produk_id,
                    'price'    => (int) $r->harga_satuan,
                    'quantity' => (int) $r->jumlah,
                    'name'     => Str::limit($r->produk->nama_produk ?? 'Produk DV BARRA', 45),
                ];
            }
            if ((int) $pesanan->ongkir > 0) {
                $itemDetails[] = [
                    'id'       => 'ONGKIR',
                    'price'    => (int) $pesanan->ongkir,
                    'quantity' => 1,
                    'name'     => 'Ongkos Kirim (' . $pesanan->kurir . ')',
                ];
            }

            // 2. Buat Snap Token resmi (menghasilkan GoPay QRIS, ShopeePay QRIS, Virtual Account, & Kartu)
            $snapOrderId = $pesanan->no_pesanan . '-S' . time();
            session(['snap_order_' . $pesanan->id => $snapOrderId]);

            $snapParams = [
                'transaction_details' => [
                    'order_id'     => $snapOrderId,
                    'gross_amount' => (int) $pesanan->total_tagihan,
                ],
                'item_details' => $itemDetails,
>>>>>>> feat/midtrans-payment-gateway
                'customer_details' => [
                    'first_name' => $pesanan->nama_pelanggan,
                    'phone'      => $pesanan->no_wa,
                ],
            ];

<<<<<<< HEAD
            $snapToken = Snap::getSnapToken($params);
=======
            $snapToken = Snap::getSnapToken($snapParams);
>>>>>>> feat/midtrans-payment-gateway
        }

        return view('customer.berhasil', compact('pesanan', 'snapToken'));
    }

    public function bayarSelesai(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->status_pembayaran = 'Sudah Dibayar';
        if ($request->filled('payment_type')) {
            $pesanan->metode_pembayaran = 'Midtrans (' . strtoupper(str_replace('_', ' ', $request->payment_type)) . ')';
        }
        $pesanan->save();

        return redirect()->route('checkout.sukses', $pesanan->id)->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function lacak(Request $request)
    {
        $pesanan = null;
<<<<<<< HEAD

        if ($request->filled('no_pesanan')) {
            $keyword = trim($request->no_pesanan);

            $pesanan = Pesanan::with(['rincian.produk', 'riwayatPengiriman'])
                ->where(function ($query) use ($keyword) {
                    $query->where('no_pesanan', $keyword)
                        ->orWhere('no_resi', $keyword);
                })
=======
        $riwayatPesanan = collect();

        if (Auth::check()) {
            $query = Pesanan::with('rincian.produk')
                ->where('nama_pelanggan', Auth::user()->name)
                ->orderBy('created_at', 'desc');

            if ($request->filled('dari_tanggal')) {
                $query->whereDate('created_at', '>=', $request->dari_tanggal);
            }
            if ($request->filled('sampai_tanggal')) {
                $query->whereDate('created_at', '<=', $request->sampai_tanggal);
            }

            $riwayatPesanan = $query->get();
        }

        if ($request->filled('no_pesanan')) {
            $pesanan = Pesanan::with('rincian.produk')
                ->where('no_pesanan', $request->no_pesanan)
>>>>>>> feat/midtrans-payment-gateway
                ->first();
        } elseif ($riwayatPesanan->isNotEmpty()) {
            $pesanan = $riwayatPesanan->first();
        }

        return view('customer.lacak', compact('pesanan', 'riwayatPesanan'));
    }
}