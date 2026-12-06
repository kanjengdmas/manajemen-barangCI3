# DESIGN SYSTEM — Manajemen Barang (Crimson & Clean Slate)

> **Versi:** 3.0.0 (Tailwind CSS CLI Edition)  
> **Stack Frontend:** Tailwind CSS v4 CLI (`@tailwindcss/cli`), Vanilla JS UI Kit (tanpa Bootstrap CSS/JS), Bootstrap Icons 1.11, Chart.js 4.4, SweetAlert2 11, `html5-qrcode`  
> **Arsitektur:** CodeIgniter 3 (Server-Side Rendering) dengan 1 file CSS terkompilasi lokal (`assets/css/tailwind.css`)

---

## 1. Filosofi & Arah Visual

Sistem desain **Crimson & Clean Slate** dirancang untuk aplikasi operasional gudang dan manajemen inventaris real-time dengan fokus pada:

1. **Kejelasan Data Tinggi (High-Density Readability):** Angka stok, SKU, nomor lot, dan waktu transaksi menggunakan font monospace dengan `tabular-nums` agar sejajar vertikal pada tabel dan kartu KPI.
2. **Aksen Tegas yang Terkendali:** Warna **Crimson (`#dc2626`)** dipakai secara terarah sebagai identitas merek, indikator menu aktif, dan CTA utama — sementara permukaan utama dijaga tetap netral dan tenang.
3. **Adaptif 6 Palet Tema:** Seluruh komponen dibangun di atas **CSS Custom Properties (`--mb-*`)** sehingga pergantian tema berlangsung instan tanpa kedip (anti-flash inline script di `<head>`).
4. **Dual-Layout Mobile-First:** Tabel berdensitas tinggi pada desktop (`>= 768px`) bertransformasi menjadi kartu data sentuh (`.mobile-data-card` & `.mobile-mutation-card`) pada mobile (`< 768px`), didukung **Mobile Bottom Navigation Dock** dengan tombol tengah melayang (FAB) untuk **Scan QR**.

---

## 2. Arsitektur CSS (Tailwind CSS CLI)

Proyek ini **tidak lagi memuat Bootstrap CSS maupun Bootstrap Bundle JS**. Seluruh styling dikelola melalui pipeline Tailwind CSS CLI:

```text
assets/css/src/input.css   --->  (Tailwind CLI)  --->  assets/css/tailwind.css
  ├── @import "tailwindcss";
  ├── @source "../../application/views/**/*.php";
  ├── @source "../js/**/*.js";
  ├── @theme { ... }             (Mapping token warna, font, radius, breakpoint)
  ├── 6 Palet Tema (:root & [data-bs-theme="*"])
  └── Komponen Sistem Desain (.mb-card, .table-modern, .app-sidebar, dll.)
```

### Perintah Build
```bash
# Build produksi (minified) ke assets/css/tailwind.css
npm run build:css

# Mode development (watch otomatis saat mengubah view/CSS)
npm run watch:css
```

> **Pengecualian:** `application/views/stok/bukti.php` (Cetak A4) dan `application/views/laporan/pdf_template.php` (Dompdf) sengaja menggunakan CSS inline mandiri agar hasil cetak dan ekspor PDF konsisten lintas browser & engine PDF.

---

## 3. Sistem Warna & 6 Palet Tema

Tema diaktifkan melalui atribut `data-bs-theme` pada elemen `<html>` (dipertahankan namanya agar kompatibel dengan `localStorage.theme` dan endpoint `api/settings/save`).

### 3.1 Warna Brand & Semantik (Default / Light)
| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--mb-brand` | `#dc2626` | Aksen utama, tombol primer, indikator aktif sidebar |
| `--mb-brand-hover` | `#b91c1c` | State hover tombol primer |
| `--mb-brand-active` | `#991b1b` | State active/pressed tombol primer |
| `--mb-brand-subtle` | `rgba(220, 38, 38, 0.08)` | Latar halus badge aktif & highlight |
| `--mb-brand-border` | `rgba(220, 38, 38, 0.20)` | Border aksen halus |
| `--mb-success` | `#10b981` | Stok aman, mutasi masuk, status LIVE/online |
| `--mb-warning` | `#f59e0b` | Stok menipis, stock opname, peringatan |
| `--mb-danger` | `#ef4444` | Stok habis, mutasi keluar, aksi destruktif |
| `--mb-info` | `#3b82f6` | Informasi, pemindai QR, aksi edit |

### 3.2 Matriks 6 Palet Tema
| Palet | Atribut | Background (`--mb-bg`) | Surface (`--mb-card`) | Raised (`--mb-card-raised`) | Border (`--mb-border`) | Teks Utama (`--mb-text-primary`) | Catatan Khusus |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **Clean Slate (Light)** | `light` | `#f8fafc` | `#ffffff` | `#f1f5f9` | `#e2e8f0` | `#0f172a` | Default, shadow halus |
| **Deep Slate (Dark)** | `dark` | `#090d16` | `#111827` | `#1f2937` | `rgba(255,255,255,0.08)` | `#f8fafc` | Flat card, border tipis |
| **Warm Paper (Sepia)** | `sepia` | `#f6f1e8` | `#fffdf9` | `#ede5d8` | `#ded4c5` | `#2d261e` | Aksen brand berubah ke **Amber `#d97706`** |
| **Midnight Navy** | `navy` | `#0b1329` | `#131f3d` | `#1c2b52` | `rgba(56,189,248,0.14)` | `#f0f6fc` | Nuansa biru enterprise |
| **OLED Pure Black** | `oled` | `#000000` | `#0c0c0e` | `#16161a` | `#27272a` | `#ffffff` | Kontras maksimal 100% hitam |
| **Forest Emerald** | `forest` | `#071712` | `#0d251d` | `#14352a` | `rgba(52,211,153,0.14)` | `#ecfdf5` | Nuansa hijau sage gelap |

---

## 4. Tipografi

- **Primary UI Font (`--mb-font-sans`):** `'Plus Jakarta Sans', system-ui, -apple-system, sans-serif` (weights: `400`, `500`, `600`, `700`)
- **Monospace / Data Font (`--mb-font-mono`):** `'JetBrains Mono', monospace` (weights: `400`, `500`, `600`)
- **Numeric Alignment:** Kelas `.tabular-nums` menerapkan `font-family: var(--mb-font-mono)` dan `font-variant-numeric: tabular-nums`.

### Skala Tipografi
| Peran | Ukuran | Weight | Tracking / Catatan |
| :--- | :--- | :--- | :--- |
| Hero / Showcase Title (Login) | `2.15rem` (34.4px) | `800` | `-0.03em`, line-height `1.25` |
| KPI Stat Value | `1.85rem` (`1.32rem` `< 576px`) | `700` | Monospace, `-0.02em` |
| Page Title | `1.35rem`–`1.5rem` (`1.2rem` mobile) | `700` | `-0.02em` |
| Section / Card Title | `0.95rem`–`1.05rem` | `700` | `-0.01em` |
| Body & Table Cell | `0.84rem` (`0.78rem` mobile) | `400`–`500` | `--mb-text-primary` |
| Subtitle & Metadata | `0.78rem`–`0.82rem` | `400`–`500` | `--mb-text-secondary` / `--mb-text-muted` |
| Table Header / Section Label | `0.66rem`–`0.72rem` | `600`–`700` | Uppercase, `0.05em`–`0.08em` |
| Micro Badge / Pill | `0.65rem`–`0.74rem` | `600` | Pill (`9999px`) |

---

## 5. Radius, Elevation & Breakpoints

### Border Radius
| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `--mb-radius-sm` | `6px` | Badge SKU, icon box kecil, tab kecil |
| `--mb-radius-md` | `10px` | Input, tombol, stat icon, quick action |
| `--mb-radius-lg` | `14px` | Kartu utama (`.mb-card`, `.table-card`, modal) |
| `--mb-radius-xl` | `18px` | Kontainer besar / hero |
| Full Pill | `9999px` | Badge status, filter pill, live indicator, switch |

### Breakpoints Responsif (Diselaraskan dengan Layout Eksisting)
| Breakpoint | Lebar | Perilaku Layout |
| :--- | :--- | :--- |
| `sm` | `576px` | Transisi mobile kompak (2×2 KPI card, header `54px`) → standar |
| `md` | `768px` | Transisi Mobile Card List (`< 768px`) → Desktop Table (`>= 768px`); Settings row horizontal |
| `lg` | `992px` | Transisi Off-Canvas Drawer + Bottom Nav (`< 992px`) → Fixed Sidebar `260px` (`>= 992px`); Login split-screen aktif |
| `xl` | `1200px` | Grid 4-kolom KPI, jam WIB di header, chart layout `8 + 4` |

---

## 6. Arsitektur Layout (App Shell)

1. **Desktop Sidebar (`.app-sidebar`):** Lebar tetap `260px`, fixed left, header `64px`, daftar navigasi terkelompok (*Ringkasan*, *Master Data*, *Inventaris & Logistik*, *Sistem & Akun*), indikator aktif `3px` di kiri, dan micro-widget *Gudang Aktif*.
2. **Sticky Top Header (`.app-header`):** Tinggi `64px` (`58px` tablet, `54px` mobile) dengan `backdrop-filter: blur(12px)`. Kiri: tombol drawer mobile + pill status `LIVE` + tombol refresh manual. Kanan: jam real-time WIB, dropdown pemilih 6 tema, dan dropdown profil pengguna.
3. **Main Content (`.app-content`):** `max-width: 1600px`, padding `28px` desktop (`18px 14px` tablet, `14px 10px` mobile).
4. **Mobile Bottom Navigation (`.mobile-bottom-nav`):** Tampil di `< 992px`, tinggi `62px` + `env(safe-area-inset-bottom)`, 5 slot (*Ringkasan*, *Produk*, FAB melayang **Scan QR**, *Mutasi*, *Menu* pemicu drawer).

---

## 7. Katalog Komponen Utama

- **Kartu & Metrik:** `.mb-card`, `.stat-card` (`.stat-icon.{primary,success,warning,danger}`), `.quick-action-btn`, `.report-stat-card`, `.export-format-card`, `.profile-hero-card`, `.settings-section-card`.
- **Tabel & Kartu Mobile:** `.table-card`, `.table-toolbar`, `.table-search-input`, `.table-modern` (dan `.table-compact`), `.table-scroll-container` (sticky `thead`), `.table-action-btn` (`.btn-edit`, `.btn-delete`, `.btn-qr`), `.table-qr-thumb`, `.stock-meter-bar`, `.mobile-data-card`, `.mobile-mutation-card`.
- **Badge & Filter:** `.badge-soft` (`.badge-soft-{success,warning,danger,primary,secondary}`), `.badge-dot`, `.sku-badge`, `.period-tabs`, `.dashboard-filter-pills`, `.report-date-presets`, `.table-toolbar-action`.
- **Kontrol Form & Tombol:** `.mb-btn` (`.mb-btn-brand`, `.mb-btn-outline`, `.mb-btn-secondary`, `.mb-btn-success`, `.mb-btn-danger`, `.mb-btn-warning`, `.mb-btn-sm`), `.mb-input`, `.mb-select`, `.mb-textarea`, `.mb-label`, `.ios-switch`.
- **Overlay & Interaksi (Vanilla JS — `assets/js/ui-kit.js`):**
  - **Modal (`.mb-modal`):** Dipicu lewat `data-mb-modal-open="#id"` / `data-mb-modal-close`, mendukung backdrop blur, Escape key, body scroll lock, dan API `window.MBModal.open(id)` / `close(id)`.
  - **Dropdown (`.mb-dropdown`):** Dipicu lewat `data-mb-dropdown-toggle`, auto-close saat klik di luar atau Escape.
  - **Tabs (`.mb-tab-btn` / `.mb-tab-pane`):** Dipicu lewat `data-mb-tab-target="#paneId"`, mendukung URL hash sinkronisasi dan mobile `<select>` sync.
  - **Alert & Toast:** SweetAlert2 terintegrasi penuh dengan 6 palet warna lewat `assets/js/crud-alerts.js`.

---

## 8. Aturan Konsistensi Pengembangan

1. **Gunakan CSS Variables `--mb-*`** untuk warna latar, teks, dan border agar seluruh 6 tema tetap konsisten — hindari class warna statis seperti `bg-white` atau `text-black` kecuali untuk elemen khusus (misal latar putih gambar QR Code).
2. **Gunakan `.tabular-nums`** pada setiap angka stok, jumlah mutasi, kapasitas, kode SKU/Batch, dan timestamp.
3. **Selalu sediakan dual-layout** untuk tabel data utama (`.table-modern` pada `md:block hidden`, `.mobile-card-list` pada `md:hidden`).
4. **Jalankan `npm run build:css`** setiap kali menambah atau mengubah utility class Tailwind di file view PHP atau JS.
