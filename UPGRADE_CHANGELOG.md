# Albaari Project - Upgrade Changelog

## Versi 2.0 (April 26, 2026)

### Fitur Baru

#### 1. **Filament Admin Resources**
Menambahkan 4 resource admin panel baru untuk manajemen lengkap:

- **Jenis Donasi Resource** (`JenisDonasiesResource`)
  - CRUD lengkap untuk kategori donasi
  - Soft delete support
  - Search dan filter

- **Kegiatan Resource** (`KegiatansResource`)
  - CRUD lengkap untuk kegiatan sosial
  - Upload gambar kegiatan
  - Tanggal kegiatan dengan date picker
  - Soft delete support

- **Donasi Keluar Resource** (`DonasiKeluarsResource`)
  - Tracking distribusi donasi ke kegiatan
  - Relasi ke Donasi Masuk dan Kegiatan
  - Soft delete support

- **User Management Resource** (`UsersResource`)
  - CRUD user dengan role-based access
  - Role: Admin, Donatur
  - Password hashing otomatis
  - Email validation dan uniqueness

#### 2. **Enhanced Dashboard Widgets**
Upgrade widget DonasiStats dengan metrik tambahan:
- Total Donasi (semua status)
- Donasi Valid (terverifikasi)
- Donasi Pending (menunggu verifikasi)
- Total Kegiatan Aktif
- Total Nominal Donasi (Rp format)
- Color-coded stats untuk UX lebih baik

#### 3. **Public API Endpoints**
Menambahkan REST API untuk frontend:

```
GET /api/v1/donasi              - List donasi terverifikasi (paginated)
GET /api/v1/kegiatan            - List kegiatan (paginated)
GET /api/v1/kegiatan/{id}       - Detail kegiatan dengan donasi keluar
GET /api/v1/jenis-donasi        - List kategori donasi
GET /api/v1/statistik           - Statistik donasi & kegiatan
```

#### 4. **Model Improvements**

**DonasiMasuk**
- Added SoftDeletes trait untuk audit trail
- Maintained existing relationships

**Kegiatan**
- Fixed column mismatch (nama → nama_kegiatan)
- Added gambar column support
- Added SoftDeletes trait
- Added date casting

**DonasiKeluar**
- Added SoftDeletes trait
- Added table name explicit declaration

**JenisDonasi**
- Added SoftDeletes trait
- Added deskripsi field to fillable

**User**
- Role-based access (admin/donatur)
- Maintained existing relationships

### Database Changes

#### New Migration
`2026_04_26_000000_add_soft_deletes.php`
- Adds soft delete columns to: donasi_masuk, donasi_keluar, kegiatan, jenis_donasi

### File Structure

```
app/
├── Filament/
│   ├── Resources/
│   │   ├── JenisDonasiesResource.php
│   │   ├── JenisDonasiesResource/Pages/
│   │   ├── KegiatansResource.php
│   │   ├── KegiatansResource/Pages/
│   │   ├── DonasiKeluarsResource.php
│   │   ├── DonasiKeluarsResource/Pages/
│   │   ├── UsersResource.php
│   │   └── UsersResource/Pages/
│   └── Widgets/
│       └── DonasiStats.php (enhanced)
├── Http/
│   └── Controllers/
│       ├── Api/
│       │   └── DonasiApiController.php
│       └── DonasiController.php (existing)
└── Models/
    ├── DonasiMasuk.php (updated)
    ├── DonasiKeluar.php (updated)
    ├── Kegiatan.php (fixed)
    ├── JenisDonasi.php (updated)
    └── User.php (existing)

database/
└── migrations/
    └── 2026_04_26_000000_add_soft_deletes.php (new)

routes/
├── api.php (new)
└── web.php (existing)
```

### Kompatibilitas

- **Laravel**: 13.0
- **Filament**: 5.5+
- **PHP**: 8.3+
- **Database**: MySQL/MariaDB (tested)

### Setup Instructions

1. **Extract project ke Laragon**
   ```bash
   cd C:\laragon\www\albaari
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Build assets**
   ```bash
   npm run build
   ```

6. **Access admin panel**
   - URL: `http://albaari.test/admin`
   - Login dengan user admin yang sudah dibuat

### DBeaver Integration

Untuk monitoring database di DBeaver:

1. **Connection Settings**
   - Host: localhost
   - Port: 3306
   - Database: albaari
   - Username: root
   - Password: (sesuai Laragon config)

2. **Tables to Monitor**
   - donasi_masuk
   - donasi_keluar
   - kegiatan
   - jenis_donasi
   - users

3. **Soft Delete Queries**
   - Lihat deleted records: `WHERE deleted_at IS NOT NULL`
   - Exclude deleted: `WHERE deleted_at IS NULL`

### API Usage Examples

```bash
# Get all valid donations
curl http://albaari.test/api/v1/donasi

# Get activities
curl http://albaari.test/api/v1/kegiatan

# Get activity detail
curl http://albaari.test/api/v1/kegiatan/1

# Get statistics
curl http://albaari.test/api/v1/statistik
```

### Backward Compatibility

✅ Semua fitur lama tetap berfungsi:
- Frontend routes (/, /about, /causes, /donate, dll)
- Existing Filament DonasiMasuk resource
- DonasiController untuk form submission
- Database structure preserved

### Next Steps (Optional)

1. **Export Reports**
   - Tambah export PDF/Excel untuk donasi
   - Gunakan: `maatwebsite/excel`, `barryvdh/laravel-dompdf`

2. **Notifications**
   - Email notifikasi untuk status donasi
   - SMS untuk donasi besar

3. **Advanced Analytics**
   - Chart donasi per kategori
   - Chart donasi per bulan
   - Heatmap kegiatan

4. **Mobile App**
   - API sudah siap untuk mobile app
   - Tambah authentication dengan Sanctum

### Support & Issues

Untuk pertanyaan atau issues:
1. Check migration status: `php artisan migrate:status`
2. Clear cache: `php artisan cache:clear`
3. Regenerate autoload: `composer dump-autoload`

---

**Last Updated**: April 26, 2026
**Upgraded By**: Manus AI
