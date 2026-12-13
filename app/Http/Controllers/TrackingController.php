<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\RiwayatPengiriman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $kodeCari = trim((string) $request->query('kode', ''));
        $pesanan = null;

        if ($kodeCari !== '') {
            $pesanan = Pesanan::with('riwayatPengiriman')
                ->where('no_pesanan', $kodeCari)
                ->orWhere('no_resi', $kodeCari)
                ->first();

            if ($pesanan && !empty($pesanan->no_resi)) {
                $this->sinkronkanStatusResi($pesanan);
                $pesanan->load('riwayatPengiriman');
            }
        }

        return view('customer.lacak', compact('pesanan', 'kodeCari'));
    }

    public function sync($id)
    {
        $pesanan = Pesanan::with('riwayatPengiriman')->findOrFail($id);

        if (empty($pesanan->no_resi)) {
            return back()->with('error', 'Nomor resi pada pesanan ini belum diisi.');
        }

        $hasil = $this->sinkronkanStatusResi($pesanan);

        return back()->with('status', $hasil);
    }

    private function sinkronkanStatusResi(Pesanan $pesanan): string
    {
        $url = config('services.shipping.url');
        $key = config('services.shipping.key');
        $kurir = Str::lower((string) $pesanan->kurir);
        $resi = trim((string) $pesanan->no_resi);

        // 1. Jika API URL & API Key tersedia, tarik manifest dari API
        if (!empty($url) && !empty($key)) {
            try {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'Authorization' => $key,
                        'Accept' => 'application/json',
                    ])
                    ->get(rtrim($url, '/') . '/' . $resi, [
                        'courier' => $kurir,
                    ]);

                if ($response->successful()) {
                    $history = $response->json('history')
                        ?? $response->json('data.manifest')
                        ?? [];

                    if (is_array($history) && count($history) > 0) {
                        $ditambah = 0;

                        foreach ($history as $item) {
                            $status = $item['status']
                                ?? $item['manifest_description']
                                ?? 'Update Pengiriman';
                            $lokasi = $item['location']
                                ?? $item['city_name']
                                ?? null;
                            $keterangan = $item['note']
                                ?? $item['manifest_code']
                                ?? $status;

                            $sudahAda = RiwayatPengiriman::where('pesanan_id', $pesanan->id)
                                ->where('status_pengiriman', $status)
                                ->where('keterangan', $keterangan)
                                ->exists();

                            if (!$sudahAda) {
                                RiwayatPengiriman::create([
                                    'pesanan_id' => $pesanan->id,
                                    'status_pengiriman' => $status,
                                    'lokasi' => $lokasi,
                                    'keterangan' => $keterangan,
                                ]);
                                $ditambah++;
                            }
                        }

                        return $ditambah > 0
                            ? "Berhasil menarik {$ditambah} riwayat status resi terbaru."
                            : 'Status resi sudah paling baru.';
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // 2. Fallback otomatis jika API key belum dikonfigurasi / sedang offline
        $statusDefault = match ($pesanan->status_pesanan) {
            'Dikirim' => 'Dalam Pengiriman Kurir',
            'Selesai' => 'Paket Diterima',
            default => 'Menunggu Pickup Kurir',
        };

        $keteranganDefault = "Sinkronisasi otomatis resi {$resi} (" . strtoupper($kurir ?: 'KURIR') . ").";

        $sudahAdaDefault = RiwayatPengiriman::where('pesanan_id', $pesanan->id)
            ->where('status_pengiriman', $statusDefault)
            ->where('keterangan', $keteranganDefault)
            ->exists();

        if (!$sudahAdaDefault) {
            RiwayatPengiriman::create([
                'pesanan_id' => $pesanan->id,
                'status_pengiriman' => $statusDefault,
                'lokasi' => null,
                'keterangan' => $keteranganDefault,
            ]);
        }

        return 'Status pengiriman diperbarui otomatis.';
    }
}