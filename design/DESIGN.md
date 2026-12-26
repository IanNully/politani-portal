---
name: "Politani Lembah Banua"
description: "Sistem desain modern, kredibel, dan ramah pengguna bernuansa agrikultur untuk Portal Institusi Politeknik Pertanian Negeri Lembah Banua."
---

## Overview

Sistem desain **Politani Lembah Banua** memadukan karakter institusi pendidikan vokasi pertanian yang kredibel dengan kesegaran agrikultur modern. Ditujukan bagi calon mahasiswa, mitra industri, masyarakat umum, dan pengelola Teaching Factory (TEFA), antarmuka ini mengedepankan keterbacaan tinggi, hierarki informasi yang rapi, serta navigasi yang mudah dijangkau baik pada layar mobile (`360 px`) maupun desktop (`1366 px`).

Gaya visualnya mengikuti pendekatan **Corporate / Modern** yang bersih dengan sentuhan organik: latar putih kehijauan lembut (`#F8FAF8`), kartu putih bersih (`#FFFFFF`) bersudut membulat (`rounded-xl`), bayangan halus, serta ruang napas yang lega.

## Brand Logo & Assets

Identitas visual resmi **Politeknik Pertanian Negeri Lembah Banua** menggunakan lima varian logo vektor (`.svg`) di direktori `uploads/` sesuai konteks penempatan:

- **Logo Mark Berwarna** (`uploads/logo-mark-d62063.svg`, `512 × 512`) — Emblem lingkaran penuh warna untuk **navbar header** (desktop `w-10 h-10`, mobile `w-9 h-9`), favicon, dan avatar aplikasi.
- **Logo Horizontal Putih** (`uploads/logo-horizontal-putih-eb60d2.svg`, `916 × 256`) — Logo memanjang bertipografi putih untuk **latar gelap** (`bg-primary` pada footer atau banner hijau tua).
- **Logo Horizontal Berwarna** (`uploads/logo-horizontal-e029e4.svg`, `916 × 256`) — Logo memanjang bertipografi gelap untuk **latar terang** (`bg-surface` / `#FFFFFF`), header dokumen, atau halaman login.
- **Logo Stacked / Vertikal** (`uploads/logo-stacked-5a418e.svg`) — Susunan vertikal emblem dan teks untuk kartu login terpusat, sampul laporan, atau media promosi.
- **Logo Mark Monokrom** (`uploads/logo-mark-mono-57ea78.svg`) — Emblem satu warna hijau gelap untuk cap dokumen, watermark, atau cetakan monokrom.

## Colors

Palet warna berakar pada identitas agrikultur Lembah Banua: **Hijau Hutan** (`#1B4332`) sebagai warna primer institusi, **Hijau Daun Segar** (`#2D6A4F`) untuk aksi sekunder dan status hover, serta **Kuning Panen / Emas Hangat** (`#D97706`) sebagai aksen penanda produk unggulan dan sorotan penting.

- **Primary & Secondary:** Menjadi jangkar header, tombol utama, dan elemen navigasi aktif.
- **Accent:** Digunakan secara terukur pada badge unggulan dan sorotan sekunder dengan teks gelap (`#111827`) agar memenuhi rasio kontras WCAG AA.
- **Status Badges:** Warna semantik khusus untuk status ketersediaan produk TEFA (*Tersedia*, *Habis*, dan *Draft*).

```yaml
colors:
  primary: "#1B4332"
  on-primary: "#FFFFFF"
  primary-container: "#CFFBE2"
  on-primary-container: "#002114"
  secondary: "#2D6A4F"
  on-secondary: "#FFFFFF"
  secondary-container: "#B1F0CE"
  on-secondary-container: "#002114"
  accent: "#D97706"
  on-accent: "#111827"
  accent-container: "#FFEDE3"
  on-accent-container: "#2F1500"
  background: "#F8FAF8"
  on-background: "#111827"
  surface: "#FFFFFF"
  on-surface: "#111827"
  surface-variant: "#EBF3EC"
  on-surface-variant: "#4B5563"
  outline: "#8B938D"
  outline-variant: "#DDE4DE"
  status-available: "#DCFCE7"
  on-status-available: "#166534"
  status-soldout: "#FEE2E2"
  on-status-soldout: "#991B1B"
  status-draft: "#F3F4F6"
  on-status-draft: "#374151"
  whatsapp: "#15803D"
  on-whatsapp: "#FFFFFF"
  danger: "#DC2626"
  on-danger: "#FFFFFF"
```

## Typography

Sistem tipografi menggunakan pasangan font sans-serif modern yang sangat terbaca: **Ubuntu** untuk judul dan kepala bagian yang tegas, **Plus Jakarta Sans** untuk teks isi, label antarmuka, dan data produk yang jernih pada layar kecil, serta **Ubuntu Sans Mono** untuk angka tabular atau kode referensi.

Setiap level judul di atas `32px` memiliki varian `-mobile` agar proporsional pada viewport `360 px`.

```yaml
typography:
  display-lg:
    fontFamily: "Ubuntu"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Ubuntu"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Ubuntu"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Ubuntu"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-md:
    fontFamily: "Ubuntu"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.1px
  headline-sm:
    fontFamily: "Ubuntu"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  mono-md:
    fontFamily: "Ubuntu Sans Mono"
    fontSize: 14px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak mengikuti **Fluid Grid** pada perangkat mobile (`360 px`, margin halaman `16px`, tanpa *horizontal scroll*) dan **Fixed-Max-Width Grid** pada desktop (`1366 px`, kontainer maksimal `1280px` dengan margin `32px`). Seluruh komponen interaktif wajib memiliki area sentuh minimal `44 × 44 px` pada tampilan mobile. Skala spasi berbasis kelipatan `4px` dan `8px`.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 56px
  page-margin: 24px
```

## Elevation & Depth

Hierarki visual dibangun melalui kontras permukaan (`#F8FAF8` sebagai latar dan `#FFFFFF` sebagai permukaan kartu) yang dipadukan dengan border tipis lembut (`outline-variant`) dan bayangan ambient halus (`shadow-sm` saat diam, `shadow-md` saat hover) untuk menjaga kesan ringan dan bersih tanpa efek *glassmorphism* atau *backdrop-blur*.

## Shapes

Bahasa bentuk mengutamakan sudut membulat yang ramah dan terstruktur: `rounded-xl` (`12px`) untuk kartu produk, program studi, dan panel konten; `rounded-lg` (`8px`) untuk tombol dan input form; serta `rounded-full` untuk badge status ketersediaan dan jenjang pendidikan.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 10px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, fungsional, dan tidak berlebihan. Umpan balik tombol dan perubahan state warna berlangsung dalam `150ms`, sedangkan transisi pembukaan menu atau panel berlangsung `250ms` dengan kurva perlambatan yang halus.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Bahasa & Nada:** Seluruh antarmuka menggunakan **Bahasa Indonesia** yang formal-ramah, informatif, dan lugas sesuai karakter perguruan tinggi vokasi negeri.
- **Kapitalisasi:** Gunakan *Title Case* untuk judul halaman, nama program studi, dan label tombol utama; gunakan *Sentence case* untuk paragraf sambutan, deskripsi produk, dan pesan status.
- **Label Aksi:** Gunakan frasa kata kerja yang jelas tujuannya (contoh: *"Lihat Produk TEFA"*, *"Lihat Semua Produk"*, *"Pesan via WhatsApp"*).
- **Format Angka & Harga:** Gunakan format mata uang Rupiah tanpa spasi setelah `Rp` dan pemisah ribuan titik (contoh: `Rp12.000/pack`, `Rp38.000 / pack`). Tanggal menggunakan format Indonesia (`24 Desember 2026`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
