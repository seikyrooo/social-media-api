# Social Media API

REST API untuk post, komentar, like, dan pesan langsung. Laravel 13, PostgreSQL, login pakai JWT.

```sh
docker compose up -d
docker compose exec app php artisan db:seed --force
```

Daftar endpoint-nya bisa dibuka di http://localhost:8089. Perintah kedua mengisi data contoh dengan tiga akun: `andi@example.com`, `budi@example.com`, dan `citra@example.com`. Password ketiganya `password`.

```sh
curl http://localhost:8089/api/v1/login -d email=andi@example.com -d password=password
curl http://localhost:8089/api/v1/posts -H "Authorization: Bearer <token>"
```

## Endpoint

Semuanya di bawah `/api/v1` dan butuh token, kecuali `register` dan `login`.

| Method | Alamat | Keterangan |
|---|---|---|
| POST | `/register` | `name`, `email`, `password` minimal 8 karakter |
| POST | `/login` | `email`, `password` |
| POST | `/logout` | Tokennya langsung tidak berlaku |
| GET | `/posts` | Terbaru dulu, 20 per halaman, lanjut dengan `?page=2` |
| POST | `/posts` | `content` maksimal 255 karakter, `image_url` opsional |
| GET | `/posts/{post}` | Satu post beserta komentarnya |
| PUT, DELETE | `/posts/{post}` | Hanya pemilik post |
| PUT, DELETE | `/posts/{post}/like` | Like dan batal like |
| POST | `/posts/{post}/comments` | `comment` maksimal 255 karakter |
| DELETE | `/comments/{comment}` | Penulis komentar atau pemilik post |
| GET | `/users/{user}/messages` | Percakapan dengan user itu, terbaru dulu, 50 per halaman |
| POST | `/users/{user}/messages` | `message` maksimal 255 karakter |
| GET | `/messages/{message}` | Hanya pengirim dan penerima |
| DELETE | `/messages/{message}` | Hanya pengirim |

Token berlaku 60 menit. Container membuat secret JWT baru setiap kali dinyalakan, jadi untuk dipakai di server isi `JWT_SECRET` dan `DB_PASSWORD` sendiri.

## Tanpa Docker

PHP 8.4 dan Composer. Datanya masuk ke berkas SQLite.

```sh
composer install
cp .env.example .env
php artisan jwt:secret
php artisan migrate --seed --force
php artisan serve
```

Tesnya dijalankan dengan `vendor/bin/phpunit`, atau `docker build --target test .` kalau tidak ada PHP.
