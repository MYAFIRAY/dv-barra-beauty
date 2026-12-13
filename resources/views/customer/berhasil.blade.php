<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Pesanan - DV BARRA Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { 'dv-main': '#2b5a8e', 'dv-dark': '#1a3e6c', 'dv-bg': '#dbe8f6', } } } }
    </script>

    @if($pesanan->status_pembayaran == 'Belum Dibayar')
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; } </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 md:p-8 antialiased text-slate-800 relative overflow-x-hidden">

    <div class="fixed top-[-10%] left-[-10%] w-[500px] h-[500px] bg-dv-bg rounded-full mix-blend-multiply filter blur-[80px] opacity-70 pointer-events-none"></div>

    <div class="w-full max-w-xl bg-white rounded-3xl shadow-[0_8px_32px_rgba(43,90,142,0.08)] border border-slate-100 p-6 md:p-10 relative z-10">

        <!-- Header Brand & Status -->
        <div class="text-center mb-6">
            <img src="{{ asset('images/logo-dv-barra.jpg') }}" alt="DV BARRA" class="h-10 mx-auto object-contain mix-blend-multiply mb-4">

            <div class="w-14 h-14 {{ $pesanan->status_pembayaran == 'Sudah Dibayar' ? 'bg-green-100 text-green-600' : 'bg-amber-100 text-amber-500' }} rounded-full flex items-center justify-center mx-auto mb-3">
                @if($pesanan->status_pembayaran == 'Sudah Dibayar')
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                @else
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                @endif
            </div>

            <h1 class="text-2xl font-extrabold text-slate-800 mb-1">
                {{ $pesanan->status_pembayaran == 'Sudah Dibayar' ? 'Pembayaran Berhasil!' : 'Selesaikan Pembayaran' }}
            </h1>
            <p class="text-sm font-medium text-slate-500">
                Terima kasih <strong class="text-slate-800">{{ $pesanan->nama_pelanggan }}</strong>, pesananmu telah tercatat.
            </p>
            <div class="inline-block mt-3 px-4 py-1 bg-dv-bg/60 text-dv-main rounded-full font-bold text-xs tracking-wider">
                {{ $pesanan->no_pesanan }}
            </div>
        </div>

        <!-- Ringkasan Rincian Belanja & Pengiriman -->
        <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-5 md:p-6 mb-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total Pembayaran</p>
                    <h2 class="text-2xl font-extrabold text-dv-main">Rp {{ number_format($pesanan->total_tagihan, 0, ',', '.') }}</h2>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status</p>
                    @if($pesanan->status_pembayaran == 'Sudah Dibayar')
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 font-extrabold text-xs rounded-full">✓ Lunas</span>
                    @else
                        <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 font-extrabold text-xs rounded-full">Menunggu Pembayaran</span>
                    @endif
                </div>
            </div>

            <!-- Daftar Item Produk -->
            <div class="space-y-2 border-b border-slate-200 pb-4">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Rincian Produk</p>
                @foreach($pesanan->rincian as $item)
                    <div class="flex justify-between text-xs md:text-sm">
                        <span class="text-slate-600 font-medium">{{ $item->jumlah }}x {{ $item->produk->nama_produk ?? 'Produk' }}</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between text-xs text-slate-500 pt-1">
                    <span>Ongkos Kirim ({{ $pesanan->kurir }})</span>
                    <span class="font-bold text-slate-700">{{ $pesanan->ongkir > 0 ? 'Rp ' . number_format($pesanan->ongkir, 0, ',', '.') : 'Gratis' }}</span>
                </div>
            </div>

            <!-- Info Pengiriman & Metode -->
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <span class="font-bold text-slate-800">{{ $pesanan->status_pembayaran == 'Sudah Dibayar' ? $pesanan->metode_pembayaran : 'GoPay QRIS / Virtual Account Bank / E-Wallet' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500 whitespace-nowrap">Alamat Tujuan</span>
                    <span class="font-semibold text-slate-700 text-right">{{ $pesanan->alamat }}</span>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="space-y-3">
            @if($pesanan->status_pembayaran == 'Belum Dibayar')
                <button id="pay-button" onclick="bukaPembayaran()" class="w-full py-4 bg-dv-main text-white font-extrabold rounded-xl shadow-lg shadow-dv-main/25 hover:bg-dv-dark transition-all text-sm cursor-pointer">
                    💳 Bayar Sekarang (GoPay QRIS / Virtual Account / E-Wallet)
                </button>
                <button onclick="location.reload()" class="w-full py-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold rounded-xl hover:bg-emerald-100 transition-colors text-xs cursor-pointer">
                    🔄 Saya Sudah Membayar — Cek Status Otomatis
                </button>
            @else
                <button onclick="window.print()" class="w-full py-4 bg-green-600 text-white font-extrabold rounded-xl shadow-lg hover:bg-green-700 transition-all text-sm cursor-pointer">
                    🖨️ Cetak Invoice Pembayaran
                </button>
            @endif

            <div class="grid grid-cols-2 gap-3 pt-1">
                <a href="{{ route('lacak.pesanan', ['no_pesanan' => $pesanan->no_pesanan]) }}" class="flex items-center justify-center py-3 bg-dv-bg/60 text-dv-main font-extrabold rounded-xl hover:bg-dv-bg transition-colors text-xs">
                    📦 Lacak & Riwayat Pesanan
                </a>
                <a href="{{ route('katalog') }}" class="flex items-center justify-center py-3 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition-colors text-xs">
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>

    @if($pesanan->status_pembayaran == 'Belum Dibayar' && $snapToken)
    <script>
        function bukaPembayaran() {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    var payType = result && result.payment_type ? result.payment_type : 'Midtrans';
                    window.location.href = "{{ route('checkout.bayar_selesai', $pesanan->id) }}?payment_type=" + payType;
                },
                onPending: function(result){
                    location.reload();
                },
                onError: function(result){
                    alert("Pembayaran gagal! Silakan pilih metode pembayaran lainnya.");
                },
                onClose: function(){}
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(bukaPembayaran, 300);
        });
    </script>
    @endif
</body>
</html>