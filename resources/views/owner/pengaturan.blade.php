<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan.owner.index');
    }

    public function update(Request $request)
    {
        if ($request->has('nama_toko')) {
            $dataToko = [
                'nama_toko'  => $request->input('nama_toko', 'DV BARRA Beauty'),
                'no_wa_cs'   => $request->input('no_wa_cs', '0812-3456-7890'),
                'teks_promo' => $request->input('teks_promo', 'Gratis Ongkir untuk wilayah Kota Padang (S&K Berlaku)'),
                'alamat'     => $request->input('alamat', 'Kota Padang, Sumatera Barat'),
            ];
            Cache::forever('pengaturan_toko_dvbarra', $dataToko);

            return redirect()->back()->with('success', 'Informasi & Banner Toko berhasil disimpan!');
        }

        return $this->simpanAkun($request, 'Pengaturan owner diperbarui!');
    }

    public function adminIndex()
    {
        return view('admin.pengaturan.index');
    }

    public function adminUpdate(Request $request)
    {
        return $this->simpanAkun($request, 'Profil dan sandi kasir berhasil diperbarui!');
    }

    private function simpanAkun(Request $request, string $pesanSukses)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->filled('name')) {
            $user->name = $request->name;
        }

        if ($request->filled('email')) {
            $request->validate([
                'email' => 'required|email|unique:users,email,' . $user->id,
            ]);
            $user->email = $request->email;
        }

        if ($request->filled('password')) {
            if ($request->has('current_password')) {
                $request->validate([
                    'current_password' => 'required',
                    'password'         => 'required|min:6|confirmed',
                ], [
                    'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
                    'password.min'       => 'Password baru minimal 6 karakter.',
                ]);

                if (!Hash::check($request->current_password, $user->password)) {
                    return back()->withErrors(['current_password' => 'Password lama yang Anda masukkan salah.']);
                }
            }

            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', $pesanSukses);
    }

    private function getPengaturanToko()
    {
        return Cache::get('pengaturan_toko_dvbarra', [
            'nama_toko'  => 'DV BARRA Beauty',
            'no_wa_cs'   => '0812-3456-7890',
            'teks_promo' => 'Gratis Ongkir untuk wilayah Kota Padang (S&K Berlaku)',
            'alamat'     => 'Kota Padang, Sumatera Barat',
        ]);
    }

    // =======================================
    // SUB-MENU PENGATURAN (TERHUBUNG KE FORM OWNER)
    // =======================================
    public function informasiToko()
    {
        $pengaturan = $this->getPengaturanToko();
        return view('admin.pengaturan.informasi_toko', compact('pengaturan'));
    }

    public function metodePembayaran()
    {
        $pengaturan = $this->getPengaturanToko();
        return view('admin.pengaturan.metode_pembayaran', compact('pengaturan'));
    }

    public function pengaturanPengiriman()
    {
        return view('admin.pengaturan.pengiriman');
    }

    public function notifikasi()
    {
        return view('admin.pengaturan.notifikasi');
    }

    public function keamanan()
    {
        return view('admin.pengaturan.keamanan');
    }

    public function backup()
    {
        return view('admin.pengaturan.backup');
    }

    public function downloadBackup()
    {
        $tables = DB::select('SHOW TABLES');
        $sqlScript = "-- Backup Database DV BARRA Beauty\n-- Tanggal: " . date('Y-m-d H:i:s') . "\n\n";

        foreach ($tables as $table) {
            $tableArray = (array) $table;
            $tableName = reset($tableArray);

            $createTable = (array) DB::select("SHOW CREATE TABLE `$tableName`")[0];
            $sqlScript .= "DROP TABLE IF EXISTS `$tableName`;\n";
            $sqlScript .= end($createTable) . ";\n\n";

            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $rowArray = (array) $row;
                $columns = implode('`, `', array_keys($rowArray));
                $values = array_map(function ($val) {
                    if ($val === null) return 'NULL';
                    return "'" . addslashes((string) $val) . "'";
                }, array_values($rowArray));
                $sqlScript .= "INSERT INTO `$tableName` (`$columns`) VALUES (" . implode(', ', $values) . ");\n";
            }
            $sqlScript .= "\n\n";
        }

        $fileName = 'backup-db-dvbarra-' . date('Ymd_His') . '.sql';

        return response($sqlScript, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}