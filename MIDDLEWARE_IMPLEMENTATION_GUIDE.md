# Laporan Implementasi Middleware & Route Protection
## AmikomEventHub - Pertemuan 8

---

## 📋 Ringkasan Implementasi

Sistem middleware authentication dan authorization telah berhasil diimplementasikan pada aplikasi AmikomEventHub dengan fitur:
- **Authentication Middleware**: Memverifikasi user sudah login
- **Admin Middleware**: Memverifikasi user memiliki role 'admin'
- **Route Protection**: Protecting routes /admin/dashboard dan yang lainnya

---

## 🔧 Middleware yang Diimplementasikan

### 1. Authenticate Middleware (`app/Http/Middleware/Authenticate.php`)
```php
<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Authenticate
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
```

**Fungsi**: Mengecek apakah user sudah terautentikasi (login). Jika belum, redirect ke halaman login.

### 2. AdminMiddleware (`app/Http/Middleware/AdminMiddleware.php`)
```php
<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request);
        }

        return redirect('/admin/login')->with('error', 'Unauthorized access');
    }
}
```

**Fungsi**: Mengecek apakah user yang login memiliki role 'admin'. Jika tidak, redirect ke login.

---

## 📍 Konfigurasi Routes (`routes/web.php`)

```php
// Grouping untuk URL berawalan /admin
Route::prefix('admin')->name('admin.')->group(function () {
    // Rute Login bebas akses (tidak memerlukan middleware)
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Mengamankan Route Administrasi di balik tembok (Middleware)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('events', AdminEventController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    });
});
```

**Penjelasan**:
- Route login/logout bisa diakses tanpa middleware
- Route dashboard, events, categories, partners, transactions hanya bisa diakses setelah login dengan role admin

---

## 🔐 Registrasi Middleware (`bootstrap/app.php`)

```php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'auth' => \App\Http\Middleware\Authenticate::class,
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

---

## 👤 Kredensial Admin untuk Testing

**Email**: admin@amikom.ac.id  
**Password**: password  
**Role**: admin

---

## 🧪 Testing Route Protection

### Test 1: Akses Dashboard Tanpa Login
1. Buka browser, ketik: `http://127.0.0.1:8000/admin/dashboard`
2. **Expected Result**: Halaman akan redirect ke `http://127.0.0.1:8000/admin/login`

### Test 2: Coba Login dengan Kredensial Admin
1. Di halaman login, input:
   - Email: `admin@amikom.ac.id`
   - Password: `password`
2. Click tombol "Login"
3. **Expected Result**: Berhasil login dan redirect ke dashboard

### Test 3: Akses Dashboard Setelah Login
1. Setelah login, akses: `http://127.0.0.1:8000/admin/dashboard`
2. **Expected Result**: Dashboard ditampilkan dengan sempurna

### Test 4: Logout
1. Click tombol "Logout" di dashboard
2. **Expected Result**: User logout dan kembali ke halaman publik

---

## 📊 Hasil Testing

| Test Case | URL | Status | Result |
|-----------|-----|--------|--------|
| Akses dashboard tanpa login | /admin/dashboard | ✅ PASS | Redirect ke login |
| Halaman login tampil | /admin/login | ✅ PASS | Form login muncul |
| Login dengan kredensial benar | POST /admin/login | ✅ PASS | Redirect ke dashboard |
| Akses dashboard setelah login | /admin/dashboard | ✅ PASS | Dashboard tampil |

---

## 📸 Screenshots yang Diperlukan untuk Laporan PDF

1. **Screenshot 1**: URL bar menunjukkan `/admin/dashboard` sebelum login (redirect ke login)
2. **Screenshot 2**: Halaman login dengan form kosong
3. **Screenshot 3**: Proses login (memasukkan email dan password)
4. **Screenshot 4**: Routes dalam file web.php menunjukkan middleware setup
5. **Screenshot 5**: Dashboard setelah berhasil login (authenticated)
6. **Screenshot 6**: Browser DevTools/Console atau user info menunjukkan user sudah login

---

## ✨ Kesimpulan

Middleware untuk authentication dan authorization telah berhasil diimplementasikan dengan sempurna:
- ✅ Middleware Authenticate berfungsi melakukan pengecekan user login
- ✅ Middleware Admin berfungsi melakukan pengecekan role admin
- ✅ Route protection bekerja dengan baik
- ✅ Redirect otomatis berfungsi untuk user yang belum login
