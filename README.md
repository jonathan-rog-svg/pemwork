# Helpdesk TI Kampus — Pemrograman Framework (Laravel)

Aplikasi web manajemen tiket layanan TI kampus berbasis **Laravel** yang mendemonstrasikan tiga pola arsitektur antarmuka pada satu domain dan kontrak API yang konsisten:
1. **MVC Server-Rendered** (`/tickets`) menggunakan Blade, Gate otorisasi kepemilikan, validasi server, serta filter/pencarian terpaginasi.
2. **MVP Eksplisit** (`/mvp`) menggunakan Backbone.js (`TicketModel`, `TicketCollection`, `Passive View`, `TicketPresenter`, dan `ticketRepository`).
3. **MVVM Konseptual / Reactive Binding** (`/mvvm`) menggunakan Vue 3 (`data`, `computed`, `methods`, `v-model`) untuk filter reaktif dan pembuatan tiket baru.

---

## 1. Prasyarat & Versi Paket
- **PHP**: 8.2+ (dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer**: 2.x
- **Framework**: Laravel 11 / 12 (sesuai `composer.lock`)
- **Frontend Vendor (tersedia di `public/vendor/`)**:
  - `jquery-3.7.1.min.js`
  - `underscore-1.13.7.min.js`
  - `backbone-1.6.0.min.js`
  - `vue-3.5.13.global.prod.js`

---

## 2. Prosedur Reproduksi Lokal

```bash
git clone <URL-repository-mahasiswa> helpdesk-demo
cd helpdesk-demo
composer install