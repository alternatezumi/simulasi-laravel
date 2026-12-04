<?php

namespace Database\Seeders;

use App\Models\Korwil;
use App\Models\LogAudit;
use App\Models\Perizinan;
use App\Models\TagihanRetribusi;
use App\Models\TitikParkir;
use App\Models\User;
use App\Models\Zona;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Korwil
        $korwilSukajadi = Korwil::create([
            'nama_korwil' => 'Korwil Sukajadi',
            'kawasan' => 'Kecamatan Sukajadi & Sekitarnya',
        ]);

        $korwilTampan = Korwil::create([
            'nama_korwil' => 'Korwil Tampan',
            'kawasan' => 'Kecamatan Tampan & Panam',
        ]);

        // 2. Users (password: password)
        $jukir = User::create([
            'name' => 'Budi Santoso (Jukir)',
            'email' => 'jukir@test.com',
            'password' => Hash::make('password'),
            'role' => 'jukir',
            'no_hp' => '081234567890',
            'korwil_id' => $korwilSukajadi->id,
        ]);

        $korwil = User::create([
            'name' => 'Andi Wijaya (Korwil)',
            'email' => 'korwil@test.com',
            'password' => Hash::make('password'),
            'role' => 'korwil',
            'no_hp' => '081234567891',
            'korwil_id' => $korwilSukajadi->id,
        ]);

        $verif = User::create([
            'name' => 'Siti Aminah (Dishub Verifikator)',
            'email' => 'verif@test.com',
            'password' => Hash::make('password'),
            'role' => 'dishub_verif',
            'no_hp' => '081234567892',
            'korwil_id' => null,
        ]);

        $retribusi = User::create([
            'name' => 'Rudi Hartono (Dishub Retribusi)',
            'email' => 'retribusi@test.com',
            'password' => Hash::make('password'),
            'role' => 'dishub_retribusi',
            'no_hp' => '081234567893',
            'korwil_id' => null,
        ]);

        // 3. Zona Pekanbaru
        $zonaCutNyak = Zona::create([
            'nama_ruas' => 'Jl. Cut Nyak Dhien',
            'kecamatan' => 'Sukajadi',
            'status_zona' => 'diizinkan',
            'jam_mulai' => '07:00:00',
            'jam_selesai' => '21:00:00',
            'tarif_retribusi' => 20000,
        ]);

        $zonaSoebrantas = Zona::create([
            'nama_ruas' => 'Jl. HR Soebrantas',
            'kecamatan' => 'Tampan',
            'status_zona' => 'dilarang',
            'jam_mulai' => '00:00:00',
            'jam_selesai' => '23:59:59',
            'tarif_retribusi' => 0,
        ]);

        $zonaRumbai = Zona::create([
            'nama_ruas' => 'Kawasan Rumbai',
            'kecamatan' => 'Rumbai',
            'status_zona' => 'diizinkan',
            'jam_mulai' => '06:00:00',
            'jam_selesai' => '22:00:00',
            'tarif_retribusi' => 15000,
        ]);

        // 4. 6 Titik Parkir + Perizinan (Pekanbaru)
        $titikData = [
            [
                'zona_id' => $zonaCutNyak->id,
                'korwil_id' => $korwilSukajadi->id,
                'nama_titik' => 'Parkir Depan Pustaka Wilayah',
                'jenis_kendaraan' => 'Roda 2 & Roda 4',
                'kapasitas' => 25,
                'latitude' => 0.5071000,
                'longitude' => 101.4478000,
                'jam_operasional' => '08:00 - 17:00',
                'status_peta' => 'hijau',
                'izin_status' => 'Approved',
                'catatan' => 'Memenuhi syarat marka dan tidak mengganggu arus lalu lintas.',
                'masa_berlaku' => '2027-12-31',
                'verified_at' => now()->subDays(10),
                'pemeriksa_id' => $verif->id,
            ],
            [
                'zona_id' => $zonaRumbai->id,
                'korwil_id' => $korwilSukajadi->id,
                'nama_titik' => 'Parkir Pasar Rumbai Pesisir',
                'jenis_kendaraan' => 'Roda 2',
                'kapasitas' => 40,
                'latitude' => 0.5562000,
                'longitude' => 101.4285000,
                'jam_operasional' => '06:00 - 14:00',
                'status_peta' => 'hijau',
                'izin_status' => 'Approved',
                'catatan' => 'Area parkir resmi kawasan pasar.',
                'masa_berlaku' => '2027-12-31',
                'verified_at' => now()->subDays(5),
                'pemeriksa_id' => $verif->id,
            ],
            [
                'zona_id' => $zonaCutNyak->id,
                'korwil_id' => $korwilSukajadi->id,
                'nama_titik' => 'Parkir Samping Kantor Pos',
                'jenis_kendaraan' => 'Roda 2 & Roda 4',
                'kapasitas' => 15,
                'latitude' => 0.5115000,
                'longitude' => 101.4452000,
                'jam_operasional' => '08:00 - 20:00',
                'status_peta' => 'kuning',
                'izin_status' => 'Pending',
                'catatan' => null,
                'masa_berlaku' => null,
                'verified_at' => null,
                'pemeriksa_id' => null,
            ],
            [
                'zona_id' => $zonaRumbai->id,
                'korwil_id' => $korwilTampan->id,
                'nama_titik' => 'Parkir Gerbang Kampus Rumbai',
                'jenis_kendaraan' => 'Roda 2',
                'kapasitas' => 30,
                'latitude' => 0.5701000,
                'longitude' => 101.4234000,
                'jam_operasional' => '07:00 - 18:00',
                'status_peta' => 'kuning',
                'izin_status' => 'Pending',
                'catatan' => null,
                'masa_berlaku' => null,
                'verified_at' => null,
                'pemeriksa_id' => null,
            ],
            [
                'zona_id' => $zonaSoebrantas->id,
                'korwil_id' => $korwilTampan->id,
                'nama_titik' => 'Parkir Trotoar Simpang Panam',
                'jenis_kendaraan' => 'Roda 2',
                'kapasitas' => 20,
                'latitude' => 0.4648000,
                'longitude' => 101.3852000,
                'jam_operasional' => '09:00 - 22:00',
                'status_peta' => 'merah',
                'izin_status' => 'Rejected',
                'catatan' => 'Berada di zona dilarang parkir (Jl. HR Soebrantas) dan memakan badan trotoar.',
                'masa_berlaku' => null,
                'verified_at' => now()->subDays(2),
                'pemeriksa_id' => $verif->id,
            ],
            [
                'zona_id' => $zonaSoebrantas->id,
                'korwil_id' => $korwilTampan->id,
                'nama_titik' => 'Parkir Depan Mall SKA Bahu Jalan',
                'jenis_kendaraan' => 'Roda 4',
                'kapasitas' => 12,
                'latitude' => 0.4998000,
                'longitude' => 101.4188000,
                'jam_operasional' => '10:00 - 22:00',
                'status_peta' => 'merah',
                'izin_status' => 'Rejected',
                'catatan' => 'Menyebabkan kemacetan di ruas jalan utama.',
                'masa_berlaku' => null,
                'verified_at' => now()->subDays(1),
                'pemeriksa_id' => $verif->id,
            ],
        ];

        $titikModels = [];
        foreach ($titikData as $item) {
            $titik = TitikParkir::create([
                'user_id' => $jukir->id,
                'korwil_id' => $item['korwil_id'],
                'zona_id' => $item['zona_id'],
                'nama_titik' => $item['nama_titik'],
                'jenis_kendaraan' => $item['jenis_kendaraan'],
                'kapasitas' => $item['kapasitas'],
                'latitude' => $item['latitude'],
                'longitude' => $item['longitude'],
                'foto_titik' => null,
                'jam_operasional' => $item['jam_operasional'],
                'status_peta' => $item['status_peta'],
            ]);

            Perizinan::create([
                'titik_parkir_id' => $titik->id,
                'status' => $item['izin_status'],
                'pemeriksa_id' => $item['pemeriksa_id'],
                'catatan' => $item['catatan'],
                'masa_berlaku' => $item['masa_berlaku'],
                'verified_at' => $item['verified_at'],
            ]);

            $titikModels[] = $titik;
        }

        // 5. 2 Tagihan Retribusi
        TagihanRetribusi::create([
            'titik_parkir_id' => $titikModels[0]->id,
            'kode_referensi' => 'RET-202612-001',
            'periode' => '2026-12',
            'nominal' => 20000,
            'status' => 'Lunas',
            'petugas_id' => $retribusi->id,
            'tanggal_bayar' => now()->subDays(1),
        ]);

        TagihanRetribusi::create([
            'titik_parkir_id' => $titikModels[1]->id,
            'kode_referensi' => 'RET-202612-002',
            'periode' => '2026-12',
            'nominal' => 15000,
            'status' => 'Belum Lunas',
            'petugas_id' => null,
            'tanggal_bayar' => null,
        ]);

        // 6. 2 Log Audit
        LogAudit::create([
            'user_id' => $verif->id,
            'aksi' => 'APPROVE_PERIZINAN',
            'objek' => 'titik_parkir#' . $titikModels[0]->id,
            'detail_perubahan' => 'Status perizinan diubah menjadi Approved dan status_peta menjadi hijau.',
        ]);

        LogAudit::create([
            'user_id' => $retribusi->id,
            'aksi' => 'KONFIRMASI_PEMBAYARAN',
            'objek' => 'tagihan_retribusi#1',
            'detail_perubahan' => 'Tagihan RET-202612-001 ditandai Lunas.',
        ]);
    }
}
