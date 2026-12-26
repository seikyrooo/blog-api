# Blog API

REST API untuk post blog dan komentarnya. Laravel 13, SQLite, login pakai token Sanctum.

```sh
docker compose up -d
docker compose exec app php artisan db:seed --force
```

Daftar endpoint-nya bisa dibuka di http://localhost:8095. Perintah kedua mengisi data contoh dengan tiga akun: `andi@example.com`, `budi@example.com`, dan `citra@example.com`. Password ketiganya `password`.

```sh
curl http://localhost:8095/api/login -d email=andi@example.com -d password=password
curl http://localhost:8095/api/posts -H "Authorization: Bearer <token>" -d title="Post pertama" -d body="Halo semua."
```

## Endpoint

Membaca post tidak butuh token. Yang lain butuh header `Authorization: Bearer <token>`, kecuali `register` dan `login`.

| Method | Alamat | Keterangan |
|---|---|---|
| POST | `/api/register` | `name`, `email`, `password` minimal 8 karakter |
| POST | `/api/login` | `email`, `password` |
| POST | `/api/logout` | Token yang dipakai langsung tidak berlaku |
| GET | `/api/user` | Akun pemilik token |
| GET | `/api/posts` | Terbaru dulu, 5 per halaman, lanjut dengan `?page=2` |
| GET | `/api/posts/{post}` | Satu post beserta komentarnya |
| POST | `/api/posts` | `title` 5 sampai 255 karakter, `body` |
| PUT | `/api/posts/{post}` | Hanya penulis; field yang tidak dikirim tidak berubah |
| DELETE | `/api/posts/{post}` | Hanya penulis; komentarnya ikut terhapus |
| POST | `/api/posts/{post}/comments` | `body` |
| DELETE | `/api/comments/{comment}` | Penulis komentar atau penulis post |

Token berlaku sampai logout. `register` dan `login` dibatasi 10 kali per menit. Datanya ada di satu berkas SQLite di volume `data`.

## Tanpa Docker

PHP 8.4 dan Composer. Datanya masuk ke `database/database.sqlite`.

```sh
composer install
cp .env.example .env
php artisan migrate --seed --force
php artisan serve
```

Tesnya dijalankan dengan `vendor/bin/phpunit`, atau `docker build --target test .` kalau tidak ada PHP.
