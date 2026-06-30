# SDI - Sistem Manajemen Sumber Daya Manusia

Sistem SDI adalah aplikasi manajemen sumber daya manusia (HRIS) berbasis arsitektur microservices dengan frontend Laravel dan backend Go.

---

### 4. Infrastruktur & DevOps

- **Docker** - Orkestrasi container
- **Nginx** - API Gateway
- **MySQL** - Database utama (port 3306)
- **Redis** - Caching (port 6379)

---

## Teknologi yang Digunakan

| Komponen    | Teknologi               |
| ----------- | ----------------------- |
| Backend     | Go (Golang)             |
| Frontend    | Laravel (PHP 8.2+)      |
| Database    | MySQL                   |
| Cache       | Redis                   |
| Auth        | JWT (Go)                |
| API Gateway | Nginx                   |
| Container   | Docker & Docker Compose |

---

## 📋 Prasyarat

Pastikan tools berikut sudah terinstal di komputer:

- Docker Desktop (versi terbaru) – untuk menjalankan MySQL, Redis, Nginx
- Go (minimal versi 1.21) – untuk backend services
- PHP 8.2+ & Composer – untuk Laravel
- Git – untuk version control
- Postman atau cURL – untuk testing API
- HeidiSQL / MySQL Workbench – untuk akses database (opsional)

---

## 📁 Struktur Proyek

```
sdi/
├── backend/
│   ├── service_pegawai/       # Go service - karyawan, master data, user, jadwal
│   ├── service_absensi/       # Go service - absensi, shift
│   ├── service_cuti/          # Go service - cuti, approval, kategori cuti
│   └── service_penggajian/    # Go service - slip gaji, kompensasi
│   └── service_auth/          # Go service - authentifikasi (JWT)
├── admin-panel/               # Laravel - frontend admin & karyawan
├── docker/
│   ├── mysql/
│   │   └── init/              # SQL inisialisasi (opsional)
│   └── nginx/
│       └── nginx.conf         # Konfigurasi API Gateway
├── docker-compose.yml         # Orkestrasi container
└── .gitignore
```

---

## 🔷 Fitur Sistem

### 1. Backend Services (Microservices - Go)

| Service              | Port | Fitur                                      |
| -------------------- | ---- | ------------------------------------------ |
| `service_pegawai`    | 3000 | Master data, user management, jadwal kerja |
| `service_absensi`    | 3001 | Recording absensi, shift management        |
| `service_cuti`       | 3002 | Pengajuan cuti, approval, kategori cuti    |
| `service_penggajian` | 3003 | Slip gaji, kompensasi                      |

---

### 2. Frontend (Admin Panel - Laravel)

- **Dashboard** - Halaman utama setelah login
- **Manajemen Pegawai** - Tambah, edit, lihat data karyawan
- **Manajemen Absensi** - Recording kehadiran, riwayat presensi
- **Manajemen Jadwal** - Pengaturan jadwal/shift kerja
- **Manajemen Cuti** - Pengajuan dan approval cuti
- **Manajemen Kompensasi** - Tracking kompensasi karyawan
- **Manajemen Akun** - Pengaturan akun user
- **Manajemen Bidang/Unit** - Struktur organisasi

---

### 3. Fitur Autentikasi & Otorisasi

- Login dengan jwt golang
- Role-based access: `staf SDI(admin)` dan `karyawan`
- Manual auth controller untuk akses langsung

---

### 4. Infrastruktur & DevOps

- **Docker** - Orkestrasi container
- **Nginx** - API Gateway
- **MySQL** - Database utama (port 3308)
- **Redis** - Caching (port 6379)
- **MinIO** - Object storage (port 9000)
- **Keycloak** - Identity & Access Management (port 8080)

---

## Teknologi yang Digunakan

| Komponen    | Teknologi               |
| ----------- | ----------------------- |
| Backend     | Go (Golang)             |
| Frontend    | Laravel (PHP 8.2+)      |
| Database    | MySQL                   |
| Cache       | Redis                   |
| Auth        | Keycloak                |
| API Gateway | Nginx                   |
| Container   | Docker & Docker Compose |

---

## 5. Desain UI/UX

### 5.1 Tema & Palet Warna

| Elemen             | Warna                 |
| ------------------ | --------------------- |
| Primary            | `#2563eb` (Blue)      |
| Sidebar Background | `#0f172a` (Dark Navy) |
| Background Main    | `#f0f2f7`             |
| Card Background    | `#ffffff`             |
| Text Primary       | `#0f172a`             |
| Text Secondary     | `#64748b`             |

### 5.2 Tipografi

- **Font Utama**: Plus Jakarta Sans
- **Font Coding**: JetBrains Mono

### 5.3 Komponen UI

- **Cards**: Modern card dengan border, shadow-sm, dan radius 12px
- **Sidebar**: Fixed sidebar dengan toggle collapse (260px width)
- **Topbar**: Fixed header dengan tinggi 64px
- **Buttons**:
  - Primary: Blue background dengan hover effect
  - Success: Green (`#16a34a`)
  - Danger: Red (`#dc2626`)
  - Outline: Transparent dengan border
- **Tables**: Modern table dengan hover effect pada row
- **Badges**: Rounded pills (border-radius 50px)
  - Success: Green
  - Warning: Yellow
  - Danger: Red
  - Info: Blue
  - Purple: Purple
- **Forms**: Input dengan border radius 10px, focus effects
- **Modal**: Modern modal dengan gradient header (blue)
- **Alerts**: Alert dengan colored left border
- **Responsive**: Mobile-friendly dengan breakpoint di 992px, 768px, 576px

### 5.4 Navigasi

- **Sidebar Menu**: Fixed dengan nav-label sections
- **Dashboard Links**: Icons menggunakan Bootstrap Icons
- **User Menu**: Avatar dengan initial letter

---
