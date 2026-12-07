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
    <title>Lacak Pesanan - DV BARRA Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="text-slate-800 p-4 md:p-8 flex flex-col items-center min-h-screen">
    
    <div class="w-full max-w-2xl text-center mb-8 mt-10">
        <h1 class="text-3xl font-extrabold text-[#2b5a8e] mb-2">Lacak Pesanan Kamu</h1>
        <p class="text-slate-500 font-medium text-sm">Masukkan nomor pesanan (Contoh: ORD-261020-XXXX) untuk mengecek status pengiriman.</p>
    </div>

    <!-- Form Pencarian -->
    <div class="w-full max-w-2xl bg-white p-6 rounded-3xl shadow-sm border border-slate-200 mb-8">
        <form action="{{ route('lacak.pesanan') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <input type="text" name="no_pesanan" value="{{ request('no_pesanan') }}" placeholder="Masukkan Nomor Pesanan..." required class="flex-1 px-6 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-[#2b5a8e] font-bold text-slate-700 placeholder-slate-400">
            <button type="submit" class="px-8 py-4 bg-[#2b5a8e] text-white font-extrabold rounded-xl hover:bg-[#1a3e6c] transition-colors shadow-lg">Cari Paket</button>
        </form>
    </div>

    <!-- Hasil Pencarian -->
    @if(request()->has('no_pesanan'))
        @if($pesanan)
            <div class="w-full max-w-2xl bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-start border-b border-slate-100 pb-6 mb-6">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Status Saat Ini</p>
                        <h2 class="text-2xl font-extrabold text-[#2b5a8e]">{{ $pesanan->status_pesanan }}</h2>
                        <p class="text-sm font-medium text-slate-500 mt-1">Pembayaran: <span class="font-bold {{ $pesanan->status_pembayaran == 'Sudah Dibayar' ? 'text-green-600' : 'text-amber-500' }}">{{ $pesanan->status_pembayaran }}</span></p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Nomor Resi ({{ $pesanan->kurir }})</p>
                        <p class="text-lg font-bold text-slate-800">{{ $pesanan->no_resi ?? 'Belum ada resi' }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <p class="font-bold text-slate-800">Rincian Belanja:</p>
                    @foreach($pesanan->rincian as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">{{ $item->jumlah }}x {{ $item->produk->nama_produk ?? 'Produk' }}</span>
                            <span class="font-bold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="w-full max-w-2xl bg-red-50 p-6 rounded-2xl border border-red-100 text-center">
                <p class="text-red-600 font-bold">Pesanan dengan nomor "{{ request('no_pesanan') }}" tidak ditemukan.</p>
            </div>
        @endif
    @endif

</body>
</html>
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
