# Setup Fitur Baru DN Auto Admin

## 1. Laporan Penjualan dengan Export Excel ✅

### Fitur:
- Statistik penjualan (total penjualan, total order, pending order)
- Grafik penjualan harian menggunakan Chart.js
- Top 5 produk terlaris
- Filter berdasarkan tanggal
- Export ke Excel/CSV

### Cara Akses:
Buka menu **Laporan** di sidebar atau kunjungi `/admin/reports`

### Export Data:
Klik tombol **Export Excel** untuk download laporan dalam format CSV yang kompatibel dengan Excel.

---

## 2. Manajemen Customer ✅

### Fitur:
- Daftar semua customer
- Search customer berdasarkan nama, email, telepon
- Detail customer dengan statistik:
  - Total pesanan
  - Pesanan selesai
  - Total belanja
- Riwayat pesanan customer

### Cara Akses:
Buka menu **Customer** di sidebar atau kunjungi `/admin/customers`

---

## 3. Upload Bukti Pembayaran ke Supabase Storage ✅

### Setup Supabase:

1. **Buat Project di Supabase:**
   - Kunjungi https://supabase.com
   - Buat project baru
   - Copy URL dan Anon Key

2. **Buat Storage Bucket:**
   - Di Supabase Dashboard, buka **Storage**
   - Buat bucket baru dengan nama `payment-proofs`
   - Set bucket menjadi **Public** atau **Private** sesuai kebutuhan

3. **Konfigurasi .env:**
   ```env
   SUPABASE_URL=https://your-project.supabase.co
   SUPABASE_KEY=your-supabase-anon-key
   SUPABASE_BUCKET=payment-proofs
   ```

### Cara Kerja:
- Service `SupabaseStorageService` akan upload file ke Supabase
- Jika Supabase tidak dikonfigurasi, otomatis fallback ke local storage
- File tersimpan di `storage/app/public/payments/`

### Controller:
- `UserPaymentController@uploadProof` - untuk user upload bukti bayar
- Upload via form dengan field `proof` (image, max 5MB)

---

## 4. Real-time Notifications dengan Pusher/WebSocket ✅

### Setup Laravel Broadcasting:

#### Option A: Menggunakan Pusher (Recommended untuk Production)

1. **Daftar di Pusher:**
   - Kunjungi https://pusher.com
   - Buat aplikasi baru
   - Copy credentials

2. **Install Pusher PHP SDK:**
   ```bash
   composer require pusher/pusher-php-server
   ```

3. **Konfigurasi .env:**
   ```env
   BROADCAST_CONNECTION=pusher

   PUSHER_APP_ID=your_app_id
   PUSHER_APP_KEY=your_app_key
   PUSHER_APP_SECRET=your_app_secret
   PUSHER_APP_CLUSTER=ap1
   ```

4. **Update config/broadcasting.php:**
   Pastikan konfigurasi pusher sudah benar (default Laravel sudah OK)

5. **Aktifkan Broadcasting di JavaScript:**
   - Buka `resources/views/admin/layouts/app.blade.php`
   - Uncomment section Pusher/Laravel Echo (baris ~453-518)
   - Ganti `{{ env("PUSHER_APP_KEY") }}` dan `{{ env("PUSHER_APP_CLUSTER") }}`

#### Option B: Menggunakan Laravel Reverb (Laravel 11+)

1. **Install Reverb:**
   ```bash
   php artisan install:broadcasting
   ```

2. **Konfigurasi .env:**
   ```env
   BROADCAST_CONNECTION=reverb

   REVERB_APP_ID=your_reverb_app_id
   REVERB_APP_KEY=your_reverb_key
   REVERB_APP_SECRET=your_reverb_secret
   REVERB_HOST=localhost
   REVERB_PORT=8080
   REVERB_SCHEME=http
   ```

3. **Jalankan Reverb Server:**
   ```bash
   php artisan reverb:start
   ```

### Events yang Tersedia:

1. **NewOrderNotification** - Notifikasi pesanan baru
   - Channel: `admin-notifications`
   - Event: `new-order`
   - Trigger: Ketika ada pesanan baru dibuat

2. **PaymentUploadedNotification** - Notifikasi bukti pembayaran baru
   - Channel: `admin-notifications`
   - Event: `payment-uploaded`
   - Trigger: Ketika customer upload bukti bayar

### Cara Trigger Event:

Di controller atau service, gunakan:
```php
use App\Events\NewOrderNotification;

// Ketika ada order baru
event(new NewOrderNotification($order));

// Ketika ada bukti bayar baru
use App\Events\PaymentUploadedNotification;
event(new PaymentUploadedNotification($payment));
```

### Testing Notifications:

1. Buka browser console di halaman admin
2. Event akan masuk real-time ke notification bell
3. Browser notification akan muncul jika permission diberikan

---

## Routes Baru:

```php
// Reports
GET  /admin/reports         - Halaman laporan
GET  /admin/reports/export  - Export Excel

// Customers
GET  /admin/customers       - Daftar customer
GET  /admin/customers/{id}  - Detail customer

// User Payment Upload (untuk implementasi nanti)
POST /orders/{id}/payment   - Upload bukti bayar
```

---

## Files yang Dibuat:

### Controllers:
- `app/Http/Controllers/Admin/ReportController.php`
- `app/Http/Controllers/Admin/CustomerController.php`
- `app/Http/Controllers/UserPaymentController.php`

### Views:
- `resources/views/admin/reports/index.blade.php`
- `resources/views/admin/customers/index.blade.php`
- `resources/views/admin/customers/show.blade.php`

### Services:
- `app/Services/SupabaseStorageService.php`

### Events:
- `app/Events/NewOrderNotification.php`
- `app/Events/PaymentUploadedNotification.php`

### Config Examples:
- `.env.example.supabase`
- `.env.example.broadcasting`

---

## Testing:

1. **Test Laporan:**
   ```
   - Buka /admin/reports
   - Filter berdasarkan tanggal
   - Export Excel
   ```

2. **Test Customer:**
   ```
   - Buka /admin/customers
   - Search customer
   - Klik detail untuk lihat riwayat
   ```

3. **Test Supabase Upload:**
   ```
   - Konfigurasi .env dengan Supabase credentials
   - Upload file via form
   - Cek di Supabase Storage dashboard
   ```

4. **Test Real-time Notifications:**
   ```
   - Setup Pusher/Reverb
   - Uncomment JavaScript di layout
   - Trigger event dari tinker:
     php artisan tinker
     >>> event(new \App\Events\NewOrderNotification(\App\Models\Order::first()));
   - Lihat notification muncul di bell icon
   ```

---

## Notes:

- Chart.js sudah included di halaman laporan
- Export menggunakan native PHP CSV (UTF-8 BOM untuk Excel)
- Supabase storage otomatis fallback ke local jika tidak dikonfigurasi
- Real-time notifications optional, sistem tetap jalan tanpa broadcasting
- Notification bell sudah ada di layout, tinggal aktifkan JavaScript

---

## Next Steps:

1. Konfigurasi Supabase Storage
2. Setup Pusher atau Laravel Reverb
3. Implement trigger events di OrderController
4. Customize notification styling
5. Add user-side payment upload form
