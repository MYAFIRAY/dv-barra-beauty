<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    // =======================================
    // PENGATURAN KHUSUS OWNER (SUPER ADMIN)
    // =======================================
    public function index()
    {
        return view('admin.pengaturan.owner.index');
    }

    public function update(Request $request)
    {
        return $this->simpanAkun($request, 'Pengaturan owner diperbarui!');
    }

    // =======================================
    // PENGATURAN KHUSUS ADMIN KASIR
    // =======================================
    public function adminIndex()
    {
        return view('admin.pengaturan.index');
    }

    public function adminUpdate(Request $request)
    {
        return $this->simpanAkun($request, 'Profil dan sandi kasir berhasil diperbarui!');
    }

    // =======================================
    // FUNGSI SIMPAN PROFIL & SANDI KE DATABASE
    // =======================================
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

    // =======================================
    // SUB-MENU PENGATURAN (TAMPILAN / GET)
    // =======================================
    public function informasiToko()
    {
        return view('admin.pengaturan.informasi_toko');
    }

    public function metodePembayaran()
    {
        return view('admin.pengaturan.metode_pembayaran');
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

    // =======================================
    // SUB-MENU PENGATURAN (AKSI SIMPAN / POST)
    // =======================================
    public function updateInformasiToko(Request $request)
    {
        return redirect()->back()->with('success', 'Informasi toko berhasil diperbarui!');
    }

    public function updateMetodePembayaran(Request $request)
    {
        return redirect()->back()->with('success', 'Konfigurasi metode pembayaran berhasil disimpan!');
    }

    public function updatePengaturanPengiriman(Request $request)
    {
        return redirect()->back()->with('success', 'Pengaturan jasa pengiriman berhasil disimpan!');
    }

    public function updateNotifikasi(Request $request)
    {
        return redirect()->back()->with('success', 'Preferensi notifikasi sistem berhasil disimpan!');
    }

    public function updateKeamanan(Request $request)
    {
        return $this->simpanAkun($request, 'Password akun berhasil diperbarui!');
    }

    public function generateBackup()
    {
        $tables = DB::select('SHOW TABLES');
        $dbName = config('database.connections.mysql.database');
        $keyName = 'Tables_in_' . $dbName;

        $sqlScript = "-- Backup Database DV BARRA Beauty\n";
        $sqlScript .= "-- Tanggal: " . date('Y-m-d H:i:s') . "\n\n";
        $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $tableName = $table->$keyName;

            // Struktur Tabel
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`")[0];
            $createSql = $createTable->{'Create Table'};
            $sqlScript .= "DROP TABLE IF EXISTS `$tableName`;\n";
            $sqlScript .= $createSql . ";\n\n";

            // Isi Data Tabel
            $rows = DB::table($tableName)->get();
            foreach ($rows as $row) {
                $rowArray = (array) $row;
                $columns = array_map(fn($col) => "`$col`", array_keys($rowArray));
                $values = array_map(function ($val) {
                    if (is_null($val)) return 'NULL';
                    return "'" . addslashes($val) . "'";
                }, array_values($rowArray));

                $sqlScript .= "INSERT INTO `$tableName` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
            $sqlScript .= "\n\n";
        }

        $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $fileName = 'backup-db-dvbarra-' . date('Ymd-His') . '.sql';

        return response($sqlScript, 200, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}