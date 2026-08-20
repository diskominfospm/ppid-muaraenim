# PPID Kabupaten Muara Enim

Website Pejabat Pengelola Informasi dan Dokumentasi (PPID) Kabupaten Muara Enim, dikelola oleh Dinas Komunikasi, Informatika, Statistik dan Persandian (Diskominfo SP).

## Tech Stack

- **PHP 8.3+** / **Laravel 13**
- **PostgreSQL 16**
- **Blade SSR** + **Alpine.js 3** + **Tailwind CSS 3** (via Vite)
- **Spatie Laravel Permission** (RBAC)
- **barryvdh/laravel-dompdf** (PDF export)
- **maatwebsite/excel** (Excel export)
- **mews/purifier** (XSS sanitization)

## Compliance

- UU No. 14/2008 tentang Keterbukaan Informasi Publik
- Perki KI No. 1/2021 tentang Standar Layanan Informasi Publik
- WCAG AA minimum accessibility

## Roles

| Role             | Akses                                                      |
| ---------------- | ---------------------------------------------------------- |
| `pemohon`        | Register, ajukan permohonan, tracking, keberatan           |
| `ppid_pelaksana` | Terima disposisi, jawab permohonan unit                    |
| `ppid_utama`     | Terima permohonan, disposisi, uji konsekuensi, jawab final |
| `atasan_ppid`    | Tangani keberatan                                          |
| `admin`          | Full access: user, DIP, konten, OPD, libur, laporan, audit |

## Deployment

### Prerequisites

- PHP 8.3+ with extensions: pgsql, mbstring, xml, curl, zip, gd, finfo
- PostgreSQL 16
- Composer 2
- Node.js 20+ & NPM
- Nginx/Apache

### Setup

```bash
# Clone & install
git clone <repo-url> ppid
cd ppid
composer install --no-dev --optimize-autoloader
npm install && npm run build

# Environment
cp .env.example .env
php artisan key:generate

# Edit .env — configure:
# DB_CONNECTION=pgsql
# DB_DATABASE=ppid_muara_enim
# DB_USERNAME=postgres
# DB_PASSWORD=<password>
# MAIL_MAILER=smtp (configure SMTP)
# ADMIN_DEFAULT_PASSWORD=<strong-password>

# Database
php artisan migrate --force
php artisan db:seed --force

# Storage
php artisan storage:link

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Default Admin Login

- **Email:** `admin@ppid.muaraenimkab.go.id`
- **Password:** Sesuai `ADMIN_DEFAULT_PASSWORD` di `.env`
- ⚠️ Password harus diganti saat login pertama (`force_password_change`)

### Scheduled Tasks (Crontab)

```cron
* * * * * cd /path-to-ppid && php artisan schedule:run >> /dev/null 2>&1
```

Jadwal otomatis:

- `ppid:sla-reminder` — Setiap hari kerja jam 08:00, kirim reminder untuk permohonan yang mendekati jatuh tempo (H-2)

### Nginx Config (contoh)

```nginx
server {
    listen 80;
    server_name ppid.muaraenimkab.go.id;
    root /var/www/ppid/public;

    index index.php;
    autoindex off;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Environment Variables

| Variable                 | Deskripsi                 |
| ------------------------ | ------------------------- |
| `DB_CONNECTION`          | `pgsql`                   |
| `DB_DATABASE`            | Nama database             |
| `DB_USERNAME`            | Username PostgreSQL       |
| `DB_PASSWORD`            | Password PostgreSQL       |
| `CACHE_STORE`            | `file`                    |
| `SESSION_DRIVER`         | `file`                    |
| `QUEUE_CONNECTION`       | `database`                |
| `MAIL_MAILER`            | `smtp` / `log`            |
| `MAIL_FROM_ADDRESS`      | `ppid@muaraenimkab.go.id` |
| `ADMIN_DEFAULT_PASSWORD` | Password admin default    |

## File Upload Limits

| Jenis             | Max Size | Format          |
| ----------------- | -------- | --------------- |
| KTP               | 2MB      | JPG, PNG, PDF   |
| Dokumen Legalitas | 5MB      | PDF             |
| File Jawaban      | 10MB     | PDF, DOCX, ZIP  |
| File DIP          | 20MB     | PDF, DOCX, XLSX |

Semua file disimpan di `storage/app/private/` — tidak pernah di public directory.

## Security Hardening

- Security headers via middleware (X-Content-Type-Options, X-Frame-Options, CSP, dll)
- Rate limiting pada endpoint sensitif (login, register, forgot-password, permohonan, tracking)
- Login lockout setelah 10 failed attempts (15 menit)
- Session regeneration on login, invalidation on logout
- File upload validation via finfo (real MIME check)
- HTML sanitization via mews/purifier
- Audit trail otomatis via Auditable trait
- Failed login logging ke tabel dedicated
- CSRF protection pada semua form
- Policy-based authorization

## License

Proprietary — Pemerintah Kabupaten Muara Enim
