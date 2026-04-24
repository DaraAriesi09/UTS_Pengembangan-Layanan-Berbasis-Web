# 🍣 Sushi Fresh Market – PHP 8 MVC

Proyek penjualan sushi yang telah direfaktor menggunakan arsitektur **MVC (Model-View-Controller)** dan **PHP 8**.

---

## Struktur Folder

```
penjualan_mvc/
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── MenuController.php
│   │   ├── CartController.php
│   │   ├── AuthController.php
│   │   └── CheckoutController.php
│   ├── Models/
│   │   ├── MenuModel.php
│   │   ├── CartModel.php
│   │   └── AuthModel.php
│   └── Views/
│       ├── layouts/
│       │   └── main.php          ← Layout utama (header, navbar, footer)
│       ├── home/index.php
│       ├── menu/index.php
│       ├── cart/index.php
│       ├── auth/login.php
│       └── checkout/
│           ├── index.php
│           └── selesai.php
├── core/
│   ├── Router.php                ← URL Router sederhana
│   ├── Controller.php            ← Base Controller
│   └── Model.php                 ← Base Model
└── public/                       ← Document Root web server
    ├── index.php                 ← Front Controller
    ├── .htaccess                 ← URL Rewriting
    ├── css/style.css
    └── img/
```

---

## Cara Install

### Persyaratan
- PHP 8.0 atau lebih baru
- Apache dengan `mod_rewrite` aktif (atau Nginx)

### Langkah

1. **Copy folder `penjualan_mvc/` ke direktori web** (misal: `htdocs/` atau `/var/www/html/`)

2. **Set Document Root** ke folder `public/`:
   - Di XAMPP: pindahkan isi `public/` ke `htdocs/penjualan/` lalu akses `/penjualan/`
   - Di production: arahkan VirtualHost ke `/path/to/penjualan_mvc/public`

3. **Pastikan `mod_rewrite` aktif** di Apache:
   ```
   a2enmod rewrite
   ```

4. **Buka browser** → `http://localhost/` atau sesuai konfigurasi

### Akun Demo
| Username | Password |
|----------|----------|
| admin    | 123      |

---

## Fitur PHP 8 yang Digunakan

| Fitur | Lokasi |
|-------|--------|
| `declare(strict_types=1)` | Semua file PHP |
| Named arguments & typed properties | Controller & Model |
| Nullsafe operator `??` | AuthController |
| Arrow functions `fn()` | CartModel |
| `match` expression (siap digunakan) | – |

---

## Alur MVC

```
Browser → public/index.php (Front Controller)
          └─ Router → Controller → Model → View → Response
```

1. **Router** mencocokkan URL dan HTTP method
2. **Controller** menerima request, memanggil Model
3. **Model** memproses data (session/database)
4. **View** merender HTML dan dikembalikan ke browser
