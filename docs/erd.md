# ERD – Priangan Kilat Express

Diagram dibuat dengan Mermaid (tampil otomatis di GitHub). Nama tabel dan kolom mengikuti migration di `database/migrations/`.

```mermaid
erDiagram
    PELANGGAN ||--o{ PAKET : mengirim
    TARIF_ZONA ||--o{ PAKET : "ditujukan ke"
    KURIR |o--o{ PAKET : mengantar
    USERS |o--o{ PAKET : "membuat (created_by)"
    PAKET ||--o{ RIWAYAT_STATUS : memiliki
    PAKET ||--o| SETORAN_COD : disetor
    USERS ||--o{ SETORAN_COD : mencatat
    USERS |o--o{ TARIF_ZONA :"mengubahtarif"
    KURIR ||--o{ PERSONAL_ACCESS_TOKENS : "punya token API"

    PELANGGAN {
        bigint id PK
        string nama
        string telepon
        string alamat "boleh kosong"
        timestamp created_at
        timestamp updated_at
    }

    TARIF_ZONA {
        tinyint zona PK
        string nama_zona
        int tarif_per_kg
        bigint diubah_oleh FK "boleh kosong"
        timestamp created_at
        timestamp updated_at
    }

    KURIR {
        bigint id PK
        string kode "KUR-01, KUR-02, dst"
        string nama
        string telepon
        string password "hash"
        boolean wajib_ganti_password
        boolean aktif
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        string name
        string email
        string password "hash"
        string role "ADMIN atau MANAJER"
        timestamp created_at
        timestamp updated_at
    }

    PAKET {
        bigint id PK
        string no_resi UK "PKE-YYMMDD-0001"
        date tanggal_masuk
        bigint pelanggan_id FK
        string nama_penerima
        string telepon_penerima
        string alamat_penerima "boleh kosong"
        string kota_tujuan
        tinyint zona FK
        boolean zona_manual
        decimal berat_aktual "boleh kosong"
        int berat_ditagih "dibulatkan ke atas, min 1 kg"
        boolean perlu_verifikasi
        string layanan "REGULER atau EXPRESS"
        int tarif_per_kg_snapshot
        int ongkir
        boolean is_cod
        int nilai_cod
        int biaya_cod
        string status
        tinyint jumlah_gagal "0 sampai 2"
        bigint kurir_id FK "boleh kosong"
        bigint created_by FK "boleh kosong"
        timestamp created_at
        timestamp updated_at
    }

    RIWAYAT_STATUS {
        bigint id PK
        bigint paket_id FK
        string status_dari "kosong pada status awal"
        string status_ke
        datetime waktu
        string pelaku_tipe "ADMIN atau KURIR"
        bigint pelaku_id "menunjuk users atau kurir"
        string catatan
    }

    SETORAN_COD {
        bigint id PK
        bigint paket_id FK, UK
        int jumlah
        datetime waktu
        bigint dicatat_oleh FK
    }

    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        string tokenable_type "App Models Kurir"
        bigint tokenable_id "menunjuk kurir"
        string name
        string token UK
        text abilities
        timestamp last_used_at
        timestamp expires_at
    }

    RESI_COUNTER {
        date tanggal PK "satu baris per hari"
        int nomor_terakhir "reset tiap hari"
    }

```

## Keterangan relasi

| Relasi | Kardinalitas | Keterangan |
|---|---|---|
| pelanggan – paket | 1 : N | Satu pelanggan (pengirim) bisa mengirim banyak paket |
| tarif_zona – paket | 1 : N | Zona tujuan menentukan tarif per kg |
| kurir – paket | 1 : N | `kurir_id` kosong sampai paket ditugaskan |
| users – paket | 1 : N | `created_by` mencatat Admin yang menginput paket |
| paket – riwayat_status | 1 : N | Setiap perubahan status tercatat dengan waktu, pelaku, dan catatan |
| paket – setoran_cod | 1 : 0..1 | `UNIQUE(paket_id)`: satu paket tidak bisa disetor dua kali |
| users – setoran_cod | 1 : N | Admin yang mencatat setoran |
| kurir – personal_access_tokens | 1 : N | Token Sanctum untuk login REST API kurir |
| users – tarif_zona | 1 : N | `diubah_oleh` mencatat Manajer yang terakhir mengubah tarif |

Catatan: `pelaku_id` di `riwayat_status` menunjuk ke `users` atau `kurir` tergantung `pelaku_tipe`, jadi tidak memakai foreign key. Harga di tabel `paket` adalah snapshot saat input, sehingga perubahan `tarif_zona` tidak mengubah paket lama.