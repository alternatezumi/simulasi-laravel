# CONTEXT_TIM — ParkirTertib

## 1. Versi Runtime & Framework
- **PHP:** 8.3.8
- **Laravel:** 13.45.0
- **Database:** MySQL/MariaDB (`db_parkir_tertib`, port `3306`)

## 2. Daftar 7 Tabel & Kolom Penting
1. `korwil`: `id`, `nama_korwil`, `kawasan`
2. `users`: `id`, `name`, `email`, `password`, `role` (`jukir`, `korwil`, `dishub_verif`, `dishub_retribusi`), `no_hp`, `korwil_id`
3. `zona`: `id`, `nama_ruas`, `kecamatan`, `status_zona` (`diizinkan`, `dilarang`), `jam_mulai`, `jam_selesai`, `tarif_retribusi`
4. `titik_parkir`: `id`, `user_id`, `korwil_id`, `zona_id`, `nama_titik`, `jenis_kendaraan`, `kapasitas`, `latitude`, `longitude`, `foto_titik`, `jam_operasional`, `status_peta` (`hijau`, `kuning`, `merah`)
5. `perizinan`: `id`, `titik_parkir_id`, `status` (`Pending`, `Approved`, `Rejected`), `pemeriksa_id`, `catatan`, `masa_berlaku`, `verified_at`
6. `tagihan_retribusi`: `id`, `titik_parkir_id`, `kode_referensi`, `periode`, `nominal`, `status` (`Belum Lunas`, `Lunas`), `petugas_id`, `tanggal_bayar`
7. `log_audit`: `id`, `user_id`, `aksi`, `objek`, `detail_perubahan`

## 3. Daftar 4 Akun Dummy (Password semua: `password`)
| Email | Role | Keterangan |
| :--- | :--- | :--- |
| `jukir@test.com` | `jukir` | Juru Parkir |
| `korwil@test.com` | `korwil` | Koordinator Wilayah |
| `verif@test.com` | `dishub_verif` | Verifikator Dishub |
| `retribusi@test.com` | `dishub_retribusi` | Petugas Retribusi Dishub |

## 4. Struktur Response JSON `GET /api/titik` (untuk `fe-peta`)
Mendukung query filter opsional: `?kecamatan=...&zona_id=...&status_peta=...`

```json
{
  "data": [
    {
      "id": 1,
      "nama_titik": "Parkir Depan Pustaka Wilayah",
      "jenis_kendaraan": "Roda 2 & Roda 4",
      "latitude": 0.5071,
      "longitude": 101.4478,
      "jam_operasional": "08:00 - 17:00",
      "status_peta": "hijau",
      "nama_ruas": "Jl. Cut Nyak Dhien",
      "kecamatan": "Sukajadi"
    }
  ]
}
```

## 5. Daftar Nama Route (`be-core`)
| Nama Route | Method & URI | Akses / Middleware | Keterangan |
| :--- | :--- | :--- | :--- |
| `peta.index` | `GET /` (dan `GET /peta`) | Publik | Halaman utama peta interaktif |
| `peta.detail` | `GET /peta/{id}` | Publik | Detail titik parkir (`zona`, `korwil`, `perizinan`) |
| `api.titik` | `GET /api/titik` | Publik | JSON daftar titik parkir (filter: `kecamatan`, `zona_id`, `status_peta`) |
| `login` | `GET /login`, `POST /login` | `guest` | Form & proses login 4 role |
| `logout` | `POST /logout` | `auth` | Keluar dari sesi |
| `pendaftaran.create` | `GET /pendaftaran` | `auth`, `role:jukir,korwil` | Form pengajuan titik parkir & riwayat |
| `pendaftaran.store` | `POST /pendaftaran` | `auth`, `role:jukir,korwil` | Simpan pengajuan titik baru (`kuning` / `Pending`) |
| `verifikasi.index` | `GET /verifikasi` | `auth`, `role:dishub_verif` | Antrean pengajuan `Pending` |
| `verifikasi.approve` | `POST /verifikasi/{id}/approve` | `auth`, `role:dishub_verif` | Setujui izin (`Approved`, status peta `hijau`) |
| `verifikasi.reject` | `POST /verifikasi/{id}/reject` | `auth`, `role:dishub_verif` | Tolak izin (`Rejected`, status peta `merah`) |

