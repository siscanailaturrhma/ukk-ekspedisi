# Priangan Kilat Express – Sistem Ekspedisi (UKK RPL 2026/2027, Soal 2 Varian B)

> Bagian bertanda **[ISI]** wajib kamu sesuaikan dengan sistem yang benar-benar kamu bangun.

## 1. Ringkasan
**[ISI – tulis ulang dengan kata-katamu sendiri.]** Contoh kerangka: Sistem ini dipakai Admin (input paket, penugasan, setoran COD), Manajer (tarif dan laporan), Kurir (APK) dan publik (cek resi). Masalah utama klien: pencatatan manual yang menyebabkan resi ganda, ongkir tidak konsisten, status tanpa jejak, dan COD tidak tercatat. Alur: paket diinput di loket → resi otomatis dan ongkir dihitung → Transit → ditugaskan ke kurir (Dikirim) → Terkirim / Gagal Kirim (maks. 2×, lalu Retur) → setoran COD dicatat Admin.

## 2. Teknologi
| Bagian | Teknologi | Alasan |
|---|---|---|
| Server + web desktop | **[ISI]** | **[ISI]** |
| Database relasional | **[ISI]** (MySQL/PostgreSQL/SQLite) | **[ISI]** |
| APK Kurir (native, bukan WebView) | **[ISI]** | **[ISI]** |

## 3. Cara menjalankan server
Dibuat untuk perangkat: **[ISI: Windows/Linux]**
1. Clone repositori, salin `.env.example` menjadi `.env`.
2. Buat database **[ISI nama]** dan isi koneksi di `.env`.
3. Isi `PUSAT_WILAYAH_URL` dan `PUSAT_WILAYAH_API_KEY` di `.env` (jangan ditulis di kode).
4. Jalankan migrasi: `[ISI perintah]`
5. Impor data awal CSV: `[ISI perintah]`
6. Seeder akun staf: `[ISI perintah]`
7. Seeder data demo (setelah impor CSV): `[ISI perintah]`
8. Jalankan server: `[ISI perintah]`

## 4. Cara memasang APK
1. File APK ada di `/apk/[ISI nama].apk`. Pasang di HP (Android 8.0 / API 26 ke atas).
2. Atur alamat server di **[ISI: layar pengaturan/ file konfigurasi]**, misalnya `http://192.168.x.x:PORT`. Jangan `localhost`. HP dan laptop harus satu jaringan.

## 5. Akun uji
| Peran | Username / Kode | Password |
|---|---|---|
| Admin | **[ISI]** | **[ISI]** |
| Manajer | **[ISI]** | **[ISI]** |
| Kurir (APK) | KUR-01 | **[ISI]** (sementara, wajib diganti saat login pertama) |
| Kurir demo (20 paket Dikirim) | **[ISI kode kurir]** | **[ISI]** |

## 6. Letak berkas
- Migrasi: `[ISI]`
- Impor data awal CSV: `[ISI]`
- Seeder akun staf: `[ISI]`
- Seeder data demo: `[ISI]` → jalankan `[ISI perintah]`. Seeder idempoten (dijalankan ulang tidak menggandakan data) dan hanya menyiapkan **satu kurir dengan tepat 20 paket berstatus Dikirim**; kurir yang disiapkan: **[ISI]**.
- ERD: `/docs/erd.md` · UML (state diagram paket): `/docs/uml.md`

## 7. Keputusan saya ("Anda tentukan sendiri")
**Penyimpanan harga.** Saat paket diinput, `tarif_per_kg` zona saat itu, `ongkir`, `biaya_cod` disalin ke tabel `paket` (snapshot). Struk dan laporan pendapatan membaca kolom tersebut, bukan tabel tarif, sehingga perubahan tarif tidak mengubah paket lama.

**Nomor resi.** Format `PKE-YYMMDD-0001`. Urutan diambil dari tabel `resi_counter` (satu baris per tanggal) di dalam transaksi database, ditambah `UNIQUE` pada `no_resi`, sehingga tidak ganda dan reset tiap hari.

**Validasi telepon.** Spasi, tanda hubung, dan kurung dibuang. Prefiks `+62` / `62` diubah menjadi `0`. Ditolak bila ada huruf, kurang dari 10 digit, tidak diawali `08` setelah normalisasi, atau lebih dari 13 digit. Disimpan dalam format `08xxxxxxxxxx`.

**Penyamaran telepon (cek resi).** Dilakukan di server: 7 karakter pertama ditampilkan, sisanya diganti `*` (contoh `0812789****`). Nomor lengkap tidak pernah dikirim ke browser.

**Pembulatan berat.** `berat_ditagih = max(1, ceil(berat))`. Express: ongkir × 1,5 (dibulatkan ke rupiah terdekat).

**Biaya COD.** `max(2000, 2% × nilai_cod)`. Biaya dibayar pengirim di loket, tidak dipotong dari setoran kurir.

**Setoran COD.** Tabel `setoran_cod` dengan `UNIQUE(paket_id)` sehingga satu paket tidak bisa disetor dua kali; hanya paket COD berstatus Terkirim. Paket historis Terkirim dianggap sudah disetor (dibuatkan baris setoran saat impor).

**Zona manual.** Jika Pusat Wilayah mati, API key ditolak, timeout, atau `"zona": null`, Admin mengisi zona manual dan paket ditandai `zona_manual = true`.

**Kurir.** Password disimpan sebagai hash; flag `wajib_ganti_password` bernilai true untuk akun baru dan setelah reset Admin. Hak akses diperiksa di server (middleware peran) pada web maupun REST API; kurir hanya bisa membuka paket dengan `kurir_id` miliknya.

**Penanganan data awal CSV.**
- `pelanggan.csv`: telepon dinormalisasi ke `08...`; nama dijadikan Title Case.
- `paket_historis.csv`: resi ganda digabung menjadi satu baris (**[ISI: aturan memilih baris, mis. baris pertama/terlengkap]**); berat kosong → `perlu_verifikasi = true`; telepon dan nama penerima dirapikan seperti di atas; `tanggal_masuk` = kolom `tanggal_terima`.
- Baris yang gagal divalidasi: **[ISI: dilewati + dicatat di log / dll.]**

## 8. Lembar self-check
Isi kolom klaim **sesuai kenyataan** (klaim berlebihan menurunkan nilai).

| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Input paket, resi otomatis/unik/reset harian, telepon divalidasi | **[Ya/Tidak]** | Admin input 2 paket → resi berurutan; input telepon `08abc` → ditolak |
| 2 | Ongkir otomatis, bulat ke atas min 1 kg, Express +50%, paket lama tetap saat tarif berubah (inti) | **[Ya/Tidak]** | Input 1,2 kg Zona 2 Reguler → Rp24.000; Express → Rp36.000; Manajer ubah tarif → struk paket lama tetap |
| 3 | Status berjenjang, loncat ditolak, Terkirim & Retur final (inti) | **[Ya/Tidak]** | Coba Diterima → Dikirim → ditolak; ubah status paket Terkirim → ditolak |
| 4 | Riwayat status (waktu, pelaku, catatan) | **[Ya/Tidak]** | Buka riwayat paket setelah beberapa perubahan |
| 5 | Gagal kirim maks 2×, lalu hanya Retur oleh Admin | **[Ya/Tidak]** | Gagalkan paket 2×, coba kirim ulang → ditolak, ubah ke Retur oleh Admin |
| 6 | Penugasan → Dikirim, batas 20, kurir nonaktif ditolak | **[Ya/Tidak]** | Tugaskan paket ke-21 pada kurir demo → ditolak; tugaskan ke kurir nonaktif → ditolak |
| 7 | Cek resi publik, telepon disamarkan di server | **[Ya/Tidak]** | Buka tanpa login; cek respons jaringan hanya berisi nomor tersamar |
| 8 | Biaya COD, setoran COD, rekap COD per kurir | **[Ya/Tidak]** | COD Rp50.000 → biaya Rp2.000; catat setoran 2× → ditolak; cek rekap di laporan Manajer |
| 9 | Laporan, pendapatan per zona, hak akses | **[Ya/Tidak]** | Admin buka `/laporan` lewat URL → ditolak; Admin ubah tarif → ditolak |
| 10 | Impor CSV: resi ganda, berat kosong, telepon rapi | **[Ya/Tidak]** | Cek paket "perlu verifikasi", tidak ada resi ganda, format telepon seragam |
| 11 | Integrasi Pusat Wilayah + fallback | **[Ya/Tidak]** | Ganti API key salah → input paket tetap bisa dengan zona manual |
| 12 | Akun kurir lengkap (APK) | **[Ya/Tidak]** | Admin buat akun → login KUR-xx → wajib ganti password → reset Admin → wajib ganti lagi |
| 13 | Kurir (APK) lihat & ubah paket Dikirim miliknya | **[Ya/Tidak]** | Terkirim / Gagal Kirim (catatan wajib); buka paket kurir lain → ditolak |
| 14 | Kurir (APK) lihat COD Terkirim & total belum disetor | **[Ya/Tidak]** | Bandingkan total di APK dengan rekap Manajer |

**Fitur opsional dikerjakan:** O1 [Ya/Tidak] · O2 [Ya/Tidak] · O3 [Ya/Tidak] · O4 [Ya/Tidak] · O5 [Ya/Tidak]

## 9. Belum selesai / keterbatasan
**[ISI jujur.]**

## 10. Referensi dan Bantuan
**[ISI jujur.]** Contoh: "Saya memakai Claude (AI) untuk membuat draf README, ERD, dan diagram status. Saya mengubah **[apa]** dan memahami isinya. Dokumentasi resmi **[framework]** dipakai untuk **[bagian]**."
