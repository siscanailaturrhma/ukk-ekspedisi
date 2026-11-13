# UML – Diagram Status Paket (State Diagram)

```mermaid
stateDiagram-v2
    [*] --> Diterima : Admin input paket (resi dibuat)
    Diterima --> Transit : Admin
    Transit --> Dikirim : Admin menugaskan ke kurir aktif (maks 20 Dikirim/kurir)
    Dikirim --> Terkirim : Kurir (APK)
    Dikirim --> GagalKirim : Kurir (APK), catatan wajib, jumlah_gagal + 1
    GagalKirim --> Dikirim : Admin kirim ulang, hanya bila jumlah_gagal < 2
    GagalKirim --> Retur : Admin, hanya bila jumlah_gagal = 2
    Terkirim --> [*] : final
    Retur --> [*] : final
```

Aturan: tidak boleh loncat status; Terkirim dan Retur final; setiap transisi dicatat di `riwayat_status` (waktu, pelaku, catatan).
