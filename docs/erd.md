# ERD

Sesuaikan nama tabel/kolom dengan database yang kamu pakai. Render Mermaid di GitHub/GitLab, atau ekspor ke PNG.

```mermaid
erDiagram
    USERS ||--o{ PAKET : "mencatat (created_by)"
    USERS ||--o{ RIWAYAT_STATUS : "pelaku (Admin)"
    USERS ||--o{ SETORAN_COD : "mencatat"
    KURIR ||--o{ PAKET : "membawa (kurir_id)"
    KURIR ||--o{ RIWAYAT_STATUS : "pelaku (Kurir)"
    PELANGGAN ||--o{ PAKET : "pengirim"
    PAKET ||--|{ RIWAYAT_STATUS : "punya"
    PAKET ||--o| SETORAN_COD : "maks 1"
    TARIF_ZONA ||--o{ PAKET : "acuan saat input"

    USERS {
        int id PK
        string username UK
        string password_hash
        string role "ADMIN | MANAJER"
    }
    KURIR {
        int id PK
        string kode UK "KUR-01"
        string nama
        string telepon
        string password_hash
        bool wajib_ganti_password
        bool aktif
    }
    PELANGGAN {
        int id PK
        string nama
        string telepon
        string alamat
    }
    TARIF_ZONA {
        int zona PK "1,2,3"
        string nama_zona
        int tarif_per_kg
        datetime diubah_at
        int diubah_oleh FK
    }
    RESI_COUNTER {
        date tanggal PK
        int nomor_terakhir
    }
    PAKET {
        int id PK
        string no_resi UK
        date tanggal_masuk
        int pelanggan_id FK
        string nama_penerima
        string telepon_penerima
        string alamat_penerima
        string kota_tujuan
        int zona
        bool zona_manual
        decimal berat_aktual "nullable"
        int berat_ditagih
        bool perlu_verifikasi
        string layanan "REGULER | EXPRESS"
        int tarif_per_kg_snapshot
        int ongkir
        bool is_cod
        int nilai_cod
        int biaya_cod
        string status
        int jumlah_gagal
        int kurir_id FK "nullable"
        int created_by FK
    }
    RIWAYAT_STATUS {
        int id PK
        int paket_id FK
        string status_dari
        string status_ke
        datetime waktu
        string pelaku_tipe "ADMIN | KURIR"
        int pelaku_id
        string catatan
    }
    SETORAN_COD {
        int id PK
        int paket_id FK, UK
        int jumlah
        datetime waktu
        int dicatat_oleh FK
    }
```

Catatan constraint: `paket.no_resi` UNIQUE, `setoran_cod.paket_id` UNIQUE (cegah setor dua kali), `kurir.kode` UNIQUE, `paket.status` dibatasi CHECK, `paket.kurir_id` wajib terisi bila status = Dikirim.
