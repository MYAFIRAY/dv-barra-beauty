<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - DV BARRA Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'dv-main': '#2b5a8e',
                        'dv-dark': '#1a3e6c',
                        'dv-bg': '#dbe8f6',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="text-slate-800 antialiased flex flex-col min-h-screen">

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 md:px-6 h-16 md:h-20 flex items-center justify-between">
            <a href="{{ route('katalog') }}" class="flex items-center gap-2 text-slate-500 hover:text-dv-main transition-colors font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Katalog
            </a>
            <img src="{{ asset('images/logo-dv-barra.jpg') }}" alt="DV BARRA" class="h-10 md:h-12 w-auto object-contain">
            <div class="w-24"></div>
        </div>
    </header>

    <main class="flex-grow max-w-5xl mx-auto w-full px-4 md:px-6 py-8 md:py-12">
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-800 tracking-tight">Riwayat & Status Pesanan</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status pembayaran, proses pengemasan, dan nomor resi pengiriman kamu di sini.</p>
        </div>

        @if(isset($pesanans) && count($pesanans) > 0)
            <div class="space-y-4">
                @foreach($pesanans as $order)
                    <div class="bg-white p-5 md:p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-extrabold text-dv-main text-base">{{ $order->no_pesanan ?? ('ORD-' . $order->id) }}</span>
                                <span class="text-xs text-slate-400">• {{ date('d M Y, H:i', strtotime($order->created_at)) }}</span>
                            </div>
                            <p class="text-sm text-slate-600">
                                Kurir: <span class="font-bold text-slate-800">{{ strtoupper($order->kurir ?? '-') }}</span>
                                @if(!empty($order->no_resi))
                                    • No. Resi: <span class="px-2.5 py-0.5 bg-blue-50 text-dv-main font-extrabold rounded-md">{{ $order->no_resi }}</span>
                                @else
                                    • <span class="text-slate-400 italic">Menunggu input resi kasir</span>
                                @endif
                            </p>
                            <p class="text-base font-extrabold text-slate-800 pt-1">
                                Total: Rp {{ number_format($order->total_tagihan ?? ($order->total_harga ?? 0), 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 md:justify-end">
                            @php
                                $statusBayar = $order->status_pembayaran ?? ($order->status ?? 'Belum Dibayar');
                                $statusKirim = $order->status_pesanan ?? 'Baru';
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ in_array(strtolower($statusBayar), ['lunas', 'paid', 'settlement']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $statusBayar }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-dv-main">
                                {{ $statusKirim }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-100 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-800 mb-2">Belum Ada Riwayat Pesanan</h2>
                <p class="text-sm text-slate-500 mb-6">Pesanan yang sudah kamu checkout akan otomatis muncul di halaman ini.</p>
                <a href="{{ route('katalog') }}" class="inline-block px-7 py-3 bg-dv-main text-white font-bold text-sm rounded-full hover:bg-dv-dark">
                    Belanja Sekarang
                </a>
            </div>
        @endif
    </main>

</body>
</html>