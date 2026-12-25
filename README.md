# Rann Coffee Roasters — Website

Landing page resmi **Rann Coffee Roasters** (Parepare, Sulawesi Selatan),
dibangun dengan Laravel & Tailwind CSS. Isi website disesuaikan dengan
aktivitas Instagram [@rann.coffeeroasters](https://www.instagram.com/rann.coffeeroasters):

- **Espresso Bar** — signature espresso, iced americano, iced coffee
- **Roasted Beans** — Arabika single origin, Robusta, dan signature blend Arabika × Robusta
- **Buka setiap hari 11.00–23.00 WITA**
- Pemesanan & konsultasi wholesale via WhatsApp: [+62 878-5611-2999](https://wa.me/6287856112999)

## Teknologi

- PHP ^8.1, Laravel 10
- Tailwind CSS 3 + Vite 5
- MySQL (pengaturan di `.env`, lihat `.env.example`) — halaman utama saat ini
  statis sehingga tidak meng-query database, tetapi `.env` dan `APP_KEY` tetap wajib dibuat.

## Menjalankan di lokal

Folder `vendor/`, `node_modules/`, dan `public/build/` tidak ikut di repo
(diabaikan `.gitignore`), jadi setelah clone wajib menjalankan langkah berikut:

```bash
git clone https://github.com/zkydroid/ranncoffeeroaster-web.git
cd ranncoffeeroaster-web

composer install

cp .env.example .env          # Windows (PowerShell): copy .env.example .env
php artisan key:generate

npm install
npm run build                 # build aset production; saat pengembangan pakai: npm run dev

php artisan serve
```

Lalu buka <http://localhost:8000>.

## Test

```bash
php artisan test
```

## Online sementara (Cloudflare Tunnel)

Quick tunnel hanya untuk demo sementara: URL `*.trycloudflare.com` berubah
setiap kali dijalankan dan mati saat proses dihentikan. Untuk online permanen
gunakan domain sendiri + named tunnel, atau hosting.

```powershell
# Terminal 1 — server Laravel
php artisan serve --host=127.0.0.1 --port=8000

# Terminal 2 — tunnel (install sekali: winget install --id Cloudflare.cloudflared)
cloudflared tunnel --url http://127.0.0.1:8000
```

Catatan: URL aset (CSS/JS) dibuat ber-skema https di balik tunnel oleh
`AppServiceProvider` (`URL::forceScheme('https')` untuk request
`trycloudflare.com`/header `X-Forwarded-Proto: https`). Jangan dihapus —
tanpanya browser memblokir CSS/JS sebagai *mixed content*.

## Struktur penting

| File | Isi |
| --- | --- |
| `resources/views/landing.blade.php` | Semua seksi halaman utama, termasuk data produk (`$products`), menu espresso bar (`$drinks`), testimoni (`$reviews`), dan FAQ |
| `resources/views/layouts/app.blade.php` | Meta SEO, Open Graph/Twitter Card, favicon, structured data `CafeOrCoffeeShop` |
| `resources/views/components/navbar.blade.php` | Navigasi atas + menu mobile |
| `resources/views/components/footer.blade.php` | Footer + tautan Instagram/WhatsApp |
| `public/images/espresso-bar/` | Foto menu dari postingan Instagram |
| `public/favicon.svg` | Logo sementara (huruf “R”) — ganti dengan logo asli bila ada |

## Data yang masih perlu dilengkapi pemilik

Diubah langsung pada array terkait di `landing.blade.php`:

- Alamat lengkap roastery di Parepare (saat ini baru kota & provinsi)
- Harga dan origin Robusta (saat ini tampil “harga via WhatsApp”)
- Daftar ukuran kemasan yang tersedia
- Harga menu Espresso Bar
- Testimoni asli pelanggan (saat ini masih dummy untuk pengembangan)

## Lisensi

© Rann Coffee Roasters. Project ini dibuat untuk kebutuhan bisnis
Rann Coffee Roasters.
