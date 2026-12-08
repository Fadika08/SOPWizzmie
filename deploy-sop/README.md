# Deploy dashboard admin SOP Wizzmie

Paket ini diperiksa terhadap arsip Laravel 12 SOP Wizzmie. Gunakan checkout atau folder Laravel terbaru yang sudah berisi perubahan Anda. File deploy ditambahkan dalam folder `deploy-sop` di samping `artisan`, `composer.lock`, dan `package-lock.json`.

Targetnya Ubuntu dengan Docker Compose v2, Nginx di host, dan MySQL yang berada di jaringan Docker yang sama seperti Inventory. Docker membangun PHP 8.4 FPM, Poppler untuk konversi PDF, dan aset Vite melalui Node 22. Konfigurasi mempublikasikan Nginx container ke `127.0.0.1:8081`. Nginx host meneruskan domain `sop.wizzmie.com` ke port tersebut.

## 1. Periksa server dan siapkan database

Di terminal SSH server, jalankan perintah berikut.

```bash
docker compose version
docker ps --format 'table {{.Names}}\t{{.Ports}}'
docker network ls --format 'table {{.Name}}\t{{.Driver}}'
sudo ss -lntp '( sport = :80 or sport = :443 or sport = :8081 )'
```

Jika jaringan MySQL yang tersedia bernama `mysql-docker_default`, periksa container yang terhubung.

```bash
docker network inspect mysql-docker_default --format '{{range .Containers}}{{println .Name}}{{end}}'
```

Gunakan nama atau alias container MySQL di `DB_HOST`. Jika jaringan berbeda, gunakan nama yang ditemukan saat pemeriksaan dan isi `SOP_MYSQL_NETWORK` di file `deploy-sop/.env` milik Compose. Jika port 8081 sudah dipakai, isi `SOP_HTTP_PORT` di file Compose tersebut dan sesuaikan `proxy_pass` pada vhost host.

Buat database MySQL `sopwizzmie` dan akun database khusus `sopwizzmie_app` dari DBeaver atau sesi administrasi MySQL yang sudah Anda gunakan. Berikan akun tersebut izin pada database `sopwizzmie` untuk menjalankan migrasi dan operasi Laravel. Jalankan query berikut satu kali untuk database dan akun baru, setelah mengganti placeholder password.

```sql
CREATE DATABASE sopwizzmie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'sopwizzmie_app'@'%' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON sopwizzmie.* TO 'sopwizzmie_app'@'%';
```

Jika Anda membawa data Laragon, impor dump ke database produksi yang Anda siapkan. Salin juga isi `storage/app` apabila database berisi referensi PDF, gambar, atau video yang tersimpan lokal. Pertahankan `APP_KEY` dari instalasi yang menyimpan data terenkripsi. Untuk database produksi yang sudah aktif, ambil backup database dan file sebelum migrasi.

## 2. Siapkan Laravel dan mulai container

Contoh lokasi proyek di server adalah `/var/www/sopwizzmie`. Unggah folder `deploy-sop` atau tambahkan ke repo privat bersama source Laravel. Jalankan berikut dari folder deploy.

```bash
cd /var/www/sopwizzmie/deploy-sop
cp -n .env.production.example .env.production
chmod 600 .env.production
nano .env.production
```

Isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. File `.env.production` dipakai oleh container dan dapat dikecualikan dari Git dengan menambahkan `/deploy-sop/.env.production` dan `/deploy-sop/.env` ke `.gitignore` di root repo. Jika direktori sudah berada dalam repo, lakukan ini sebelum menambahkan file ke commit.

```bash
docker compose config --quiet
docker compose build
```

Untuk instalasi baru dengan `APP_KEY` masih kosong, buat key di terminal SSH lalu salin hasilnya ke entri `APP_KEY` pada `.env.production`.

```bash
docker compose run --rm --no-deps app php artisan key:generate --show
nano .env.production
```

Jika ada berkas dari instalasi lama, salin isi `storage/app` ke volume sebelum membuka dashboard. Contoh berikut memakai arsip lokal yang Anda buat dari **isi** direktori `storage/app`, sehingga entri atas arsip adalah `private/` dan `public/`. Gunakan arsip milik Anda sendiri.

```bash
docker compose run --rm --no-deps -T app sh -c 'tar -xf - -C storage/app && chown -R www-data:www-data storage/app' < /path/ke/sop-storage.tar
```

Jalankan migrasi dan periksa nama route admin.

```bash
docker compose run --rm --no-deps --user www-data app php artisan migrate --force
docker compose run --rm --no-deps --user www-data app php artisan route:list --path=admin/dashboard
docker compose up -d
docker compose ps
curl -fsS -o /dev/null -w 'Local health HTTP %{http_code}\n' http://127.0.0.1:8081/up
```

Untuk database baru, buat admin melalui prompt berikut di sesi SSH dengan terminal interaktif. Untuk database yang diimpor, gunakan akun admin yang sudah ada. Seeder bawaan pada arsip membuat akun contoh, jadi jalankan hanya seeder referensi yang proyek Anda butuhkan setelah memeriksa isinya.

```bash
docker compose exec --user www-data app php deploy-sop/create-admin.php
```

## 3. Sambungkan domain dan HTTPS

Arahkan DNS `sop.wizzmie.com` ke origin server melalui pengelola DNS yang dipakai Wizzmie. Untuk Nginx Ubuntu di host, cek apakah vhost domain ini sudah ada. Bila ada, edit vhost tersebut dan salin isi `location /` dari template. Jika belum ada, pasang template ini.

```bash
sudo install -m 644 nginx-host.conf /etc/nginx/sites-available/sop.wizzmie.com
sudo ln -s /etc/nginx/sites-available/sop.wizzmie.com /etc/nginx/sites-enabled/sop.wizzmie.com
sudo nginx -t && sudo systemctl reload nginx
```

Template menyediakan HTTP untuk pemeriksaan dan penerbitan sertifikat. Jika host memakai Certbot dengan plugin Nginx dan DNS sudah mengarah ke server, terbitkan sertifikat lalu uji domain. Jika tim memakai konfigurasi TLS origin sendiri, pakai konfigurasi tersebut dan tempatkan blok proxy dalam vhost HTTPS.

```bash
sudo certbot --nginx -d sop.wizzmie.com
curl -fsS -o /dev/null -w 'Public health HTTP %{http_code}\n' https://sop.wizzmie.com/up
```

Buka `https://sop.wizzmie.com`, login sebagai admin, lalu cek `/admin/dashboard`, aset CSS, dan satu SOP yang menggunakan gambar atau file. Bila deployment juga akan melayani APK, cek route API pada checkout Laravel terbaru dengan `docker compose exec app php artisan route:list --path=api/crew` dan uji login dari HP setelah HTTPS aktif.

## Log dan pembaruan

```bash
docker compose logs --tail=100 app web
docker compose exec --user www-data app php artisan migrate:status
docker compose exec app pdftoppm -v
```

Untuk rilis berikutnya, siapkan backup database dan volume, perbarui source Laravel sampai commit yang akan dirilis, lalu jalankan `docker compose build`, migrasi seperti di atas, dan `docker compose up -d`. Volume `sop-wizzmie_sop_files` menyimpan file SOP antarrilis.
