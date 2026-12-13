<<<<<<< HEAD
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4 space-y-6">
    {{-- Form Pencarian Pesanan / Resi --}}
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-800">Lacak Pesanan</h1>
        <p class="text-sm text-slate-500 mt-1">
            Masukkan nomor pesanan (contoh: <span class="font-semibold text-slate-700">ORD-261207-JKUL</span>) atau nomor resi untuk melihat status dan riwayat posisi paket.
        </p>

        <form action="{{ route('lacak.pesanan') }}" method="GET" class="mt-4 flex flex-col sm:flex-row gap-3">
            <input
                type="text"
                name="no_pesanan"
                value="{{ request('no_pesanan') }}"
                placeholder="Masukkan No. Pesanan atau No. Resi..."
                class="flex-1 px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-sm font-medium text-slate-800 focus:outline-none focus:border-blue-500"
                required
            >
            <button
                type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white font-bold text-sm rounded-xl hover:bg-blue-700 transition-colors"
            >
                Lacak Paket
            </button>
        </form>
    </div>

    @if(request()->filled('no_pesanan') && !$pesanan)
        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-xl text-sm font-medium">
            Pesanan atau nomor resi <span class="font-bold">"{{ request('no_pesanan') }}"</span> tidak ditemukan.
        </div>
    @endif

    @if($pesanan)
        {{-- Informasi Resi & Kurir --}}
        <div class="bg-white p-5 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs text-slate-400 font-semibold uppercase">No. Pesanan & Penerima</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $pesanan->no_pesanan }} — {{ $pesanan->nama_pelanggan }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-semibold uppercase">Kurir Pengiriman</p>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $pesanan->kurir ?: '-' }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-semibold uppercase">Nomor Resi</p>
                <p class="text-sm font-bold text-blue-600 mt-0.5">
                    {{ $pesanan->no_resi ?: 'Menunggu input resi' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-slate-400 font-semibold uppercase">Status Pesanan</p>
                <span class="inline-block mt-1 px-3 py-1 text-xs font-bold rounded-full bg-blue-50 text-blue-700">
                    {{ $pesanan->status_pesanan }}
                </span>
            </div>
        </div>

        {{-- Timeline Riwayat Keberadaan Paket --}}
        <div class="bg-white p-6 rounded-xl border border-slate-200">
            <h2 class="text-base font-bold text-slate-800 mb-5">Riwayat Status & Posisi Paket</h2>

            @if($pesanan->riwayatPengiriman && $pesanan->riwayatPengiriman->count() > 0)
                <ol class="relative border-l-2 border-blue-200 ml-2.5 space-y-6">
                    @foreach($pesanan->riwayatPengiriman as $index => $riwayat)
                        <li class="ml-6">
                            <span class="absolute -left-2.5 flex items-center justify-center w-4 h-4 rounded-full ring-4 ring-white {{ $index === 0 ? 'bg-blue-600' : 'bg-slate-300' }}"></span>

                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                                <p class="text-sm font-bold {{ $index === 0 ? 'text-blue-700' : 'text-slate-800' }}">
                                    {{ $riwayat->status_pengiriman }}
                                    @if($riwayat->lokasi)
                                        <span class="font-semibold text-slate-500">— {{ $riwayat->lokasi }}</span>
                                    @endif
                                </p>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ optional($riwayat->created_at)->format('d M Y, H:i') }} WIB
                                </span>
                            </div>

                            @if($riwayat->keterangan)
                                <p class="text-xs sm:text-sm text-slate-600 mt-1">{{ $riwayat->keterangan }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-sm text-slate-500">
                    Belum ada pembaruan riwayat posisi paket untuk pesanan ini.
                </p>
            @endif
        </div>
    @endif
</div>
@endsection
=======
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat & Lacak Pesanan - DV BARRA Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="text-slate-800 p-4 md:p-8 flex flex-col items-center min-h-screen">

    <!-- Top Navigation -->
    <div class="w-full max-w-4xl flex items-center justify-between mb-6">
        <a href="{{ route('katalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-[#2b5a8e] transition-colors bg-white px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm">
            ← Kembali ke Katalog
        </a>
        @auth
            <span class="text-xs font-bold text-slate-500 bg-white px-4 py-2 rounded-xl border border-slate-200">
                Akun: <span class="text-[#2b5a8e]">{{ Auth::user()->name }}</span>
            </span>
        @endauth
    </div>

    <div class="w-full max-w-4xl text-center mb-6">
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#2b5a8e] mb-2">Riwayat Transaksi & Pelacakan Paket</h1>
        <p class="text-slate-500 font-medium text-sm">Pantau posisi pengiriman barang secara real-time atau cari menggunakan nomor pesanan.</p>
    </div>

    <!-- Form Pencarian Manual Nomor Pesanan -->
    <div class="w-full max-w-4xl bg-white p-5 rounded-3xl shadow-sm border border-slate-200 mb-8">
        <form action="{{ route('lacak.pesanan') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <input type="text" name="no_pesanan" value="{{ request('no_pesanan') }}" placeholder="Cari Nomor Pesanan (Contoh: ORD-261213-XXXX)..." class="flex-1 px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#2b5a8e] font-bold text-sm text-slate-700 placeholder-slate-400">
            <button type="submit" class="px-7 py-3.5 bg-[#2b5a8e] text-white font-extrabold text-sm rounded-xl hover:bg-[#1a3e6c] transition-colors shadow-md">
                Lacak Paket
            </button>
        </form>
    </div>

    <!-- Detail Posisi Barang (Timeline Visual) -->
    @if($pesanan)
        @php
            $status = strtolower($pesanan->status_pesanan);
            $lunas = $pesanan->status_pembayaran == 'Sudah Dibayar';
            $step = 1;
            if ($lunas) $step = 2;
            if (in_array($status, ['diproses', 'dikemas'])) $step = 3;
            if ($status == 'dikirim') $step = 4;
            if ($status == 'selesai') $step = 5;
        @endphp

        <div class="w-full max-w-4xl bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-200 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-100 pb-6 mb-6 gap-4">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="px-3 py-1 bg-blue-50 text-[#2b5a8e] text-xs font-extrabold rounded-full">{{ $pesanan->no_pesanan }}</span>
                        <span class="text-xs text-slate-400 font-semibold">{{ $pesanan->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-800 mt-1">
                        Posisi Barang:
                        <span class="text-[#2b5a8e]">
                            @if($status == 'dibatalkan') Pesanan Dibatalkan
                            @elseif(!$lunas) Menunggu Pembayaran
                            @elseif($status == 'baru') Pembayaran Diterima (Menunggu Diproses Kasir)
                            @elseif($status == 'diproses') Sedang Dikemas di Toko DV BARRA
                            @elseif($status == 'dikirim') Dalam Perjalanan Kurir ({{ $pesanan->kurir }})
                            @elseif($status == 'selesai') Paket Telah Diterima Pelanggan
                            @else {{ $pesanan->status_pesanan }}
                            @endif
                        </span>
                    </h2>
                    <p class="text-xs font-semibold text-slate-500 mt-1">
                        Status Pembayaran:
                        <span class="font-extrabold {{ $lunas ? 'text-green-600' : 'text-amber-500' }}">{{ $pesanan->status_pembayaran }}</span>
                    </p>
                </div>

                <div class="md:text-right bg-slate-50 px-4 py-3 rounded-2xl border border-slate-200 w-full md:w-auto">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Ekspedisi & Nomor Resi</p>
                    <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pesanan->kurir }} — {{ $pesanan->no_resi ?? 'Menunggu input resi' }}</p>
                    <p class="text-xs text-slate-500 mt-0.5 truncate max-w-xs">{{ $pesanan->alamat }}</p>
                </div>
            </div>

            <!-- Visual Stepper Posisi Barang -->
            @if($status != 'dibatalkan')
                <div class="grid grid-cols-5 gap-2 mb-8 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold {{ $step >= 1 ? 'bg-[#2b5a8e] text-white' : 'bg-slate-200 text-slate-500' }}">1</div>
                        <p class="text-[11px] font-bold mt-2 {{ $step >= 1 ? 'text-[#2b5a8e]' : 'text-slate-400' }}">Pesanan Dibuat</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold {{ $step >= 2 ? 'bg-[#2b5a8e] text-white' : 'bg-slate-200 text-slate-500' }}">2</div>
                        <p class="text-[11px] font-bold mt-2 {{ $step >= 2 ? 'text-[#2b5a8e]' : 'text-slate-400' }}">Sudah Dibayar</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold {{ $step >= 3 ? 'bg-[#2b5a8e] text-white' : 'bg-slate-200 text-slate-500' }}">3</div>
                        <p class="text-[11px] font-bold mt-2 {{ $step >= 3 ? 'text-[#2b5a8e]' : 'text-slate-400' }}">Dikemas Toko</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold {{ $step >= 4 ? 'bg-[#2b5a8e] text-white' : 'bg-slate-200 text-slate-500' }}">4</div>
                        <p class="text-[11px] font-bold mt-2 {{ $step >= 4 ? 'text-[#2b5a8e]' : 'text-slate-400' }}">Dikirim Kurir</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold {{ $step >= 5 ? 'bg-green-600 text-white' : 'bg-slate-200 text-slate-500' }}">5</div>
                        <p class="text-[11px] font-bold mt-2 {{ $step >= 5 ? 'text-green-600' : 'text-slate-400' }}">Selesai</p>
                    </div>
                </div>
            @endif

            <!-- Rincian Produk yang Dibeli -->
            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-100 space-y-3">
                <p class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Rincian Produk Dipesan</p>
                @foreach($pesanan->rincian as $item)
                    <div class="flex justify-between text-sm">
                        <span class="text-slate-700 font-medium">{{ $item->jumlah }}x {{ $item->produk->nama_produk ?? 'Produk' }}</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="border-t border-slate-200 pt-3 flex justify-between text-xs text-slate-500">
                    <span>Ongkos Kirim ({{ $pesanan->kurir }})</span>
                    <span class="font-bold">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-[#2b5a8e]">
                    <span>Total Tagihan</span>
                    <span>Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</span>
                </div>
            </div>

            @if(!$lunas && $status != 'dibatalkan')
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('checkout.sukses', $pesanan->id) }}" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-extrabold text-sm rounded-xl shadow-md transition-colors">
                        Lanjutkan Pembayaran Midtrans →
                    </a>
                </div>
            @endif
        </div>
    @elseif(request()->filled('no_pesanan'))
        <div class="w-full max-w-4xl bg-red-50 p-6 rounded-2xl border border-red-100 text-center mb-8">
            <p class="text-red-600 font-bold text-sm">Pesanan dengan nomor "{{ request('no_pesanan') }}" tidak ditemukan.</p>
        </div>
    @endif

    <!-- Daftar Riwayat Transaksi Customer (Otomatis Muncul Saat Login + Filter Periode sesuai KF-03) -->
    @auth
        <div class="w-full max-w-4xl bg-white p-6 md:p-8 rounded-3xl shadow-sm border border-slate-200">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800">Riwayat Transaksi Belanja Anda</h3>
                    <p class="text-xs text-slate-500">Menampilkan seluruh pesanan atas nama <strong>{{ Auth::user()->name }}</strong></p>
                </div>

                <!-- Filter Periode Tanggal (KF-03) -->
                <form action="{{ route('lacak.pesanan') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600">
                    <span class="text-xs font-bold text-slate-400">s/d</span>
                    <input type="date" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600">
                    <button type="submit" class="px-4 py-2 bg-[#2b5a8e] text-white text-xs font-extrabold rounded-xl hover:bg-[#1a3e6c]">Filter</button>
                    @if(request()->filled('dari_tanggal') || request()->filled('sampai_tanggal'))
                        <a href="{{ route('lacak.pesanan') }}" class="px-3 py-2 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl">Reset</a>
                    @endif
                </form>
            </div>

            @if($riwayatPesanan->isEmpty())
                <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-500 mb-3">Belum ada riwayat transaksi pada periode ini.</p>
                    <a href="{{ route('katalog') }}" class="inline-block px-5 py-2.5 bg-[#2b5a8e] text-white text-xs font-extrabold rounded-xl">Mulai Belanja Sekarang</a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[11px] font-extrabold text-slate-400 uppercase">
                                <th class="py-3 px-3">No. Pesanan & Tanggal</th>
                                <th class="py-3 px-3">Total</th>
                                <th class="py-3 px-3">Pembayaran</th>
                                <th class="py-3 px-3">Posisi Barang</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @foreach($riwayatPesanan as $item)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 px-3">
                                        <p class="font-extrabold text-[#2b5a8e]">{{ $item->no_pesanan }}</p>
                                        <p class="text-xs text-slate-400">{{ $item->created_at->format('d M Y, H:i') }}</p>
                                    </td>
                                    <td class="py-4 px-3 font-extrabold text-slate-800">
                                        Rp {{ number_format($item->total_tagihan, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold {{ $item->status_pembayaran == 'Sudah Dibayar' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ $item->status_pembayaran }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-3">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-blue-50 text-[#2b5a8e]">
                                            {{ $item->status_pesanan }}
                                        </span>
                                        @if($item->no_resi)
                                            <p class="text-[11px] text-slate-500 mt-1 font-semibold">Resi: {{ $item->no_resi }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 text-right">
                                        <a href="{{ route('lacak.pesanan', ['no_pesanan' => $item->no_pesanan]) }}" class="inline-block px-3.5 py-2 bg-slate-800 hover:bg-[#2b5a8e] text-white text-xs font-bold rounded-xl transition-colors">
                                            Cek Detail & Posisi
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endauth

</body>
</html>
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
