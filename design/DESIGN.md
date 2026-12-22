---
name: "ITAS 3 — Sistem Desain Akademik"
description: "Sistem desain modern, bersih, dan akademik untuk Portal Institut Teknologi Alam Semesta 3 dengan palet navy, aksen cyan elektrik, dan tipografi Plus Jakarta Sans."
---

## Overview

Sistem desain **Portal Institut Teknologi Alam Semesta 3 (ITAS 3)** dirancang untuk menghadirkan citra institusi pendidikan tinggi teknologi yang kredibel, modern, terbuka, dan berorientasi riset. Antarmuka mengutamakan keterbacaan tinggi, hierarki informasi akademik yang jelas, serta ruang napas yang lega bagi konten riset, berita kampus, dan panel administrasi.

Gaya visual memadukan pendekatan **Corporate / Modern** yang terstruktur dengan **Minimalism** yang bersih—menghindari dekorasi berlebihan agar fokus pengguna tetap tertuju pada publikasi ilmiah, profil peneliti, dan layanan akademik.

## Colors

Palet warna berakar pada identitas akademik biru tua/navy (`#0F2942`) yang berwibawa dan biru elektrik/cyan (`#0284C7`) sebagai aksen teknologi yang dinamis, di atas kanvas putih bersih (`#FFFFFF`) dan abu-abu sangat muda (`#F8FAFC`).

- **Primary (`#0F2942`):** Warna utama institusi untuk header, tombol aksi primer, dan penekanan struktural.
- **Accent (`#0284C7`):** Aksen cyan elektrik untuk tautan aktif, ikon sorotan, indikator tab, dan elemen interaktif teknologi.
- **Surface (`#FFFFFF` & `#F8FAFC`):** Latar belakang putih bersih dan permukaan sekunder abu-abu sangat muda untuk memisahkan bagian tanpa bergantung pada garis batas berat.

```yaml
colors:
  accent: "#0284C7"
  accent-tint: "#E7F2FF"
  navy-brand: "#0F2942"
  success: "#15803D"
  success-tint: "#DCFCE7"
  warning: "#B45309"
  warning-tint: "#FEF3C7"
  light:
    primary: "#0F2942"
    on-primary: "#FFFFFF"
    primary-container: "#E9F1FF"
    on-primary-container: "#0F2942"
    secondary: "#006398"
    on-secondary: "#FFFFFF"
    secondary-container: "#CCE5FF"
    on-secondary-container: "#003351"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#1B1C1E"
    surface: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F8FAFC"
    surface-container: "#F1F5F9"
    surface-container-high: "#E2E8F0"
    on-surface: "#0F172A"
    on-surface-variant: "#475569"
    outline: "#64748B"
    outline-variant: "#CBD5E1"
    inverse-surface: "#0F2942"
    inverse-on-surface: "#F8FAFC"
  dark:
    primary: "#B0C9E8"
    on-primary: "#0F2942"
    primary-container: "#19324B"
    on-primary-container: "#D1E4FF"
    secondary: "#93CCFF"
    on-secondary: "#003351"
    secondary-container: "#004B73"
    on-secondary-container: "#CCE5FF"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#0B1623"
    on-background: "#F1F5F9"
    surface: "#0F1D2E"
    surface-container-lowest: "#09121D"
    surface-container-low: "#132438"
    surface-container: "#192D45"
    surface-container-high: "#233A56"
    on-surface: "#F1F5F9"
    on-surface-variant: "#CBD5E1"
    outline: "#94A3B8"
    outline-variant: "#334155"
    inverse-surface: "#F8FAFC"
    inverse-on-surface: "#0F2942"
```

## Typography

Tipografi menggunakan **Plus Jakarta Sans** untuk judul yang tegas dan modern, **Instrument Sans** untuk teks isi yang netral dan nyaman dibaca pada artikel panjang maupun tabel data, serta **Spline Sans Mono** untuk kode identifikasi akademik seperti NIDN, DOI, dan tahun terbit.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.5px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.5px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.25px
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: -0.1px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 17px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.4px
  mono-sm:
    fontFamily: "Spline Sans Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (maksimal `1280px` di dalam viewport desktop `1366px`) dengan 12 kolom dan **Fluid Grid** 1–2 kolom pada mobile (`360px`). Skala spasi berbasis kelipatan `4px` menjaga keselarasan antar-komponen dan ritme antar-seksi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 24px
```

## Elevation & Depth

Hierarki kedalaman mengandalkan **Tonal Layers** (peralihan permukaan putih `#FFFFFF` ke `#F8FAFC` dan `#F1F5F9`) dipadukan dengan **Low-Contrast Outlines** (`outline-variant` `#CBD5E1`) berketebalan `1px`. Bayangan hanya digunakan secara halus pada kartu interaktif saat *hover* atau kartu fokus (seperti kartu login dan dropdown) tanpa efek kaca buram (*glassmorphism*) berlebihan.

## Shapes

Bahasa bentuk memadukan ketegasan profesional dengan keterbukaan modern melalui sudut membulat sedang (`8px` hingga `12px`) pada kartu dan input, serta bentuk pil penuh (`9999px`) untuk lencana kategori (*badge*) dan tag keahlian.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan bersifat cepat, presisi, dan fungsional. Transisi status tombol, tautan navigasi, dan kartu berlangsung singkat tanpa animasi dekoratif berulang.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 160ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Akademik modern, lugas, tepercaya, dan informatif dalam Bahasa Indonesia baku yang hangat. Hindari kata klise pemasaran yang berlebihan.
- **Kapitalisasi:** *Title Case* untuk judul halaman, nama program studi, dan item menu navigasi; *Sentence Case* untuk deskripsi, ringkasan abstrak, dan pesan status.
- **Label Tombol:** Gunakan frasa kata kerja yang jelas tujuannya (misalnya: "Jelajahi Riset & Publikasi", "Baca Detail", "Tambah Publikasi", "Masuk Admin").
- **Format Data:** Gunakan format tanggal Indonesia (`18 Desember 2026`), tahun 4 digit (`2026`), dan format NIDN/DOI dengan huruf `tabular-nums` atau `mono-sm`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
