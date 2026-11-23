# UML – State Diagram Paket

```mermaid
stateDiagram-v2
    direction LR
    state "Gagal Kirim" as GagalKirim

    [*] --> Diterima : Admin input paket
    Diterima --> Transit : Admin
    Transit --> Dikirim : Admin menugaskan ke kurir (kurir aktif, paket Dikirim kurang dari 20)
    Dikirim --> Terkirim : Kurir
    Dikirim --> GagalKirim : Kurir, catatan wajib, jumlah_gagal + 1
    GagalKirim --> Dikirim : Admin kirim ulang (jumlah_gagal kurang dari 2, kurir aktif, Dikirim kurang dari 20)
    GagalKirim --> Retur : Admin (jumlah_gagal = 2)
    Terkirim --> [*]
    Retur --> [*]
```

## Aturan perpindahan status

| Dari | Ke | Pelaku | Syarat |
|---|---|---|---|
| (awal) | Diterima | Admin | Paket diinput di loket |
| Diterima | Transit | Admin | - |
| Transit | Dikirim | Admin | Kurir aktif dan paket Dikirim milik kurir kurang dari 20 |
| Dikirim | Terkirim | Kurir | Status final |
| Dikirim | Gagal Kirim | Kurir | Catatan wajib, `jumlah_gagal` bertambah 1 |
| Gagal Kirim | Dikirim | Admin | `jumlah_gagal` kurang dari 2, kurir aktif, Dikirim kurang dari 20 |
| Gagal Kirim | Retur | Admin | `jumlah_gagal` = 2, status final |

Perpindahan di luar tabel ini (misalnya Diterima langsung ke Dikirim) ditolak oleh server.