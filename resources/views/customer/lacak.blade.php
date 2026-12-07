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