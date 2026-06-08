📋 Prasyarat
Pastikan tools berikut sudah terinstal di komputer:

Docker Desktop (versi terbaru) – untuk menjalankan MySQL, Redis, MinIO, Keycloak, Nginx

Go (minimal versi 1.21) – untuk backend services

PHP 8.2+ & Composer – untuk Laravel

Git – untuk version control

Postman atau cURL – untuk testing API

HeidiSQL / MySQL Workbench – untuk akses database (opsional)

📁 Struktur Proyek
sdi/
├── backend/
│   ├── service_pegawai/       # Go service - pegawai, master data, user, jadwal
│   ├── service_absensi/       # Go service - absensi, shift
│   ├── service_cuti/          # Go service - cuti, approval, kategori cuti
│   └── service_penggajian/    # Go service - slip gaji, kompensasi
├── admin-panel/               # Laravel - frontend admin & karyawan
├── docker/
│   ├── mysql/
│   │   └── init/              # SQL inisialisasi (opsional)
│   └── nginx/
│       └── nginx.conf         # Konfigurasi API Gateway
├── docker-compose.yml         # Orkestrasi container
└── .gitignore

🐳 1. Menjalankan Infrastruktur dengan Docker
        1.1. Clone Repository
            git clone https://github.com/DaffaPark/SDI.git
            cd sdi-app
        1.2. Jalankan Docker Compose
            docker-compose up -d

Perintah ini akan menjalankan:

MySQL (port 3306) – username root, password rootpassword

Redis (port 6379)

MinIO (port 9000, console 9001) – login minioadmin/minioadmin

Keycloak (port 8080) – login admin/admin

Nginx (port 80) – API Gateway

1.3. Cek Status Container
docker-compose ps
Semua container harus berstatus Up.

🔑 2. Konfigurasi Keycloak
2.1. Akses Konsol Admin
Buka http://localhost:8080/admin, login dengan admin/admin.

2.2. Buat Realm sdi
Arahkan kursor ke dropdown "master" di kiri atas, klik Create Realm.

Realm name: sdi, klik Create.

2.3. Buat Client sdi-backend
Clients → Create client.

Client ID: sdi-backend

Client authentication: On

Service accounts roles: On

Klik Next → Next → Save.

Buka tab Credentials, salin Client Secret (akan digunakan di Laravel .env).

2.4. Buat Realm Roles
Realm roles → Create role → admin

Ulangi untuk membuat user

2.5. Buat User Admin Pertama
Users → Create new user.

Username: 912sdi

Email: admin@rsib.com

First Name: Admin

Klik Create.

Tab Credentials → Set password:

Password: rsib2023

Temporary: Off

Tab Role mapping → Assign role → centang admin dan user.

⚙️ 3. Menjalankan Backend Services (Go)
Setiap service adalah aplikasi Go yang berjalan secara independen. Buka empat terminal terpisah, satu untuk setiap service.

3.1. Service Pegawai (Port 3000)
cd backend/service_pegawai
cp .env.example .env   # jika .env belum ada
go run cmd/utama.go

Pastikan log menunjukkan:

Berhasil terhubung ke basis data
Berhasil memuat JWKS...
Service berjalan di port 3000

3.2. Service Absensi (Port 3001)
cd backend/service_absensi
go run cmd/utama.go

3.3. Service Cuti (Port 3002)
cd backend/service_cuti
go run cmd/utama.go

3.4. Service Penggajian (Port 3003)
cd backend/service_penggajian
go run cmd/utama.go

Catatan: Setiap service membutuhkan file .env dengan isi seperti:
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=rootpassword
DB_NAME=sdi_old_import
SERVER_PORT=300X

KEYCLOAK_URL=http://localhost:8080
KEYCLOAK_REALM=sdi
KEYCLOAK_CLIENT_ID=sdi-backend

🌐 4. Konfigurasi Nginx (API Gateway)
File docker/nginx/nginx.conf sudah dikonfigurasi untuk mengarahkan request ke service yang sesuai. Jika ada perubahan port, sesuaikan file tersebut, lalu:
docker-compose restart nginx

🖥️ 5. Menjalankan Frontend Laravel
5.1. Setup Proyek Laravel
cd admin-panel
composer install
cp .env.example .env
php artisan key:generate

5.2. Konfigurasi .env Laravel
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite   # atau mysql, sesuaikan

KEYCLOAK_BASE_URL=http://localhost:8080
KEYCLOAK_REALM=sdi
KEYCLOAK_CLIENT_ID=sdi-backend
KEYCLOAK_CLIENT_SECRET=<client_secret_dari_keycloak>

API_BASE_URL=http://localhost/api/v1

5.3. Migrasi Database
php artisan migrate

5.4. Jalankan Development Server
php artisan serve

Buka http://localhost:8000/login untuk mengakses halaman login.

🔄 6. Sinkronisasi Data Pegawai ke Keycloak
6.1. Tambah Pegawai (Admin Panel)
Login sebagai admin (912sdi / rsib2023).

Buka menu Pegawai → Tambah Pegawai.

Isi form, pastikan NIK diisi dengan username Keycloak yang diinginkan.

Simpan. Pegawai akan otomatis terdaftar di Keycloak.

🧪 7. Alur Testing
Login
Admin: http://localhost:8000/login → username 912sdi, password 194211

Karyawan: http://localhost:8000/login → sdi, password default 909809

# Pertama kali / setelah ubah kode Go
cd /mnt/c/SDI
docker compose -f docker-compose.dev.yml up --build -d

# Kalau hanya ubah env di docker-compose (tidak ada perubahan kode)
docker compose -f docker-compose.dev.yml up -d

# Restart satu service tertentu
docker compose -f docker-compose.dev.yml restart service-cuti

# Lihat log service tertentu
docker logs sdi-service-cuti -f

# Matikan semua
docker compose -f docker-compose.dev.yml down