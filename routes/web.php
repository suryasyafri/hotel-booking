<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FrontDeskController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\RoomTypePackageController;
use App\Http\Controllers\Admin\RoomTypeAllotmentController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\HotelSettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\PromoSubscriberController as AdminPromoSubscriberController;

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PromoController;

use App\Http\Middleware\AdminMiddleware;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


//use App\Models\User;
//use Illuminate\Support\Facades\Hash;
Route::get('/', [RoomController::class, 'home'])->name('home');

Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::get('/booking/confirm', [BookingController::class, 'showBookingForm'])->name('booking.form');
Route::get('/booking/search', [BookingController::class, 'search'])->name('booking.search');
Route::post('/booking/submit', [BookingController::class, 'submit'])->name('booking.submit');

// NEW:
Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking/checkout', [BookingController::class, 'processCheckout'])->name('booking.processCheckout');

Route::get('/booking/success', function (Request $request) {
    $code = $request->query('code');
    return view('booking.success', ['code' => $code]);
})->name('booking.success');

// Halaman detail reservasi berdasarkan kode
Route::get('/reservation/{code}', [BookingController::class, 'showReservation'])->name('reservation.show');
Route::get('/reservation/{code}/pdf', [BookingController::class, 'downloadReservationPdf'])->name('reservation.pdf');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.show');

// Daftar kamar & detail kamar (frontend tamu)
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{id}', [RoomController::class, 'show'])->name('rooms.show');

// Halaman statis frontend
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/facilities', [PageController::class, 'facilities'])->name('facilities');
Route::get('/nearby', [PageController::class, 'nearby'])->name('nearby');

// Form daftar promo tamu
Route::get('/promo/register', [PromoController::class, 'showForm'])->name('promo.register');
Route::post('/promo/register', [PromoController::class, 'submit'])->name('promo.register.submit');


// Halaman login admin
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
// Proses login admin
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
// Logout admin
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware([AdminMiddleware::class])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // FRONTDESK & RESERVATIONS (sudah ada)
        Route::get('/frontdesk', [FrontDeskController::class, 'index'])->name('frontdesk.index');
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/{id}', [AdminReservationController::class, 'show'])->name('reservations.show');
        Route::post('/reservations/{id}/status', [AdminReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
        Route::post('/reservations/{id}/payment-status', [AdminReservationController::class, 'updatePaymentStatus'])->name('reservations.updatePaymentStatus');

        // ================= ROOM TYPES =================
        Route::get('/room-types', [RoomTypeController::class, 'index'])->name('room_types.index');
        Route::get('/room-types/create', [RoomTypeController::class, 'create'])->name('room_types.create');
        Route::post('/room-types', [RoomTypeController::class, 'store'])->name('room_types.store');
        Route::get('/room-types/{id}/edit', [RoomTypeController::class, 'edit'])->name('room_types.edit');
        Route::post('/room-types/{id}', [RoomTypeController::class, 'update'])->name('room_types.update');
        Route::post('/room-types/{id}/delete', [RoomTypeController::class, 'destroy'])->name('room_types.destroy');

        // =============== PACKAGES (nested per room type) ===============
        Route::get('/room-types/{roomType}/packages', [RoomTypePackageController::class, 'index'])->name('room_types.packages.index');
        Route::get('/room-types/{roomType}/packages/create', [RoomTypePackageController::class, 'create'])->name('room_types.packages.create');
        Route::post('/room-types/{roomType}/packages', [RoomTypePackageController::class, 'store'])->name('room_types.packages.store');
        Route::get('/room-types/{roomType}/packages/{id}/edit', [RoomTypePackageController::class, 'edit'])->name('room_types.packages.edit');
        Route::post('/room-types/{roomType}/packages/{id}', [RoomTypePackageController::class, 'update'])->name('room_types.packages.update');
        Route::post('/room-types/{roomType}/packages/{id}/delete', [RoomTypePackageController::class, 'destroy'])->name('room_types.packages.destroy');
        
        // ===== GLOBAL PACKAGES (menu "Paket Kamar") =====
        //Route::get('/packages', [RoomTypePackageController::class, 'chooseRoomType'])->name('packages.index');  
        //Route::get('/packages', [RoomTypePackageController::class, 'overview'])->name('packages.index');      
        Route::get('/packages', [RoomTypePackageController::class, 'indexAll'])->name('packages.index');
        Route::get('/packages/create', [RoomTypePackageController::class, 'createGlobal'])->name('packages.create');
        Route::post('/packages', [RoomTypePackageController::class, 'storeGlobal'])->name('packages.store');

        // Tambahan quick action:
        Route::post('/room-types/{roomType}/packages/{id}/toggle-active', [RoomTypePackageController::class, 'toggleActive'])->name('room_types.packages.toggleActive');
        Route::post('/room-types/{roomType}/packages/{id}/duplicate', [RoomTypePackageController::class, 'duplicate'])->name('room_types.packages.duplicate');

        // =============== ALLOTMENTS (per room type) ===============
        Route::get('/room-types/{roomType}/allotments', [RoomTypeAllotmentController::class, 'index'])->name('room_types.allotments.index');
        Route::post('/room-types/{roomType}/allotments/generate', [RoomTypeAllotmentController::class, 'generate'])->name('room_types.allotments.generate');
        Route::post('/room-types/{roomType}/allotments/{id}', [RoomTypeAllotmentController::class, 'update'])->name('room_types.allotments.update');

        // =============== ALLOTMENTS (global menu - pilih tipe kamar dulu) ===============
        Route::get('/allotments', [RoomTypeAllotmentController::class, 'chooseRoomType'])->name('allotments.index');

         // ==== GALLERY CATEGORIES ====
        Route::get('/galleries', [GalleryCategoryController::class, 'index'])->name('galleries.index');
        Route::get('/galleries/create', [GalleryCategoryController::class, 'create'])->name('galleries.create');
        Route::post('/galleries', [GalleryCategoryController::class, 'store'])->name('galleries.store');
        Route::get('/galleries/{id}/edit', [GalleryCategoryController::class, 'edit'])->name('galleries.edit');
        Route::post('/galleries/{id}', [GalleryCategoryController::class, 'update'])->name('galleries.update');
        Route::post('/galleries/{id}/delete', [GalleryCategoryController::class, 'destroy'])->name('galleries.destroy');

        // ==== GALLERY ITEMS (nested per kategori) ====
        Route::get('/galleries/{category}/items', [GalleryItemController::class, 'index'])->name('galleries.items.index');
        Route::get('/galleries/{category}/items/create', [GalleryItemController::class, 'create'])->name('galleries.items.create');
        Route::post('/galleries/{category}/items', [GalleryItemController::class, 'store'])->name('galleries.items.store');
        Route::get('/galleries/{category}/items/{id}/edit', [GalleryItemController::class, 'edit'])->name('galleries.items.edit');
        Route::post('/galleries/{category}/items/{id}', [GalleryItemController::class, 'update'])->name('galleries.items.update');
        Route::post('/galleries/{category}/items/{id}/delete', [GalleryItemController::class, 'destroy'])->name('galleries.items.destroy');

        // ============ SETTINGS ============
        Route::get('/settings/hotel', [HotelSettingController::class, 'edit'])->name('settings.hotel.edit');
        Route::post('/settings/hotel', [HotelSettingController::class, 'update'])->name('settings.hotel.update');

        Route::get('/account', [AuthController::class, 'account'])->name('account');
        Route::post('/account', [AuthController::class, 'updateAccount'])->name('account.update');

        // ======= REPORTS =======
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/reservations', [ReportController::class, 'reservations'])->name('reservations');
            Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        });
        
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/reports', function () { return view('admin.reports.index');})->name('reports.index');

        // Daftar subscriber promo
        Route::get('/promo-subscribers', [AdminPromoSubscriberController::class, 'index'])->name('promo_subscribers.index');
        Route::get('/promo-subscribers/export', [AdminPromoSubscriberController::class, 'export'])->name('promo_subscribers.export');
        Route::post('/promo-subscribers/{subscriber}/toggle', [AdminPromoSubscriberController::class, 'toggle'])->name('promo_subscribers.toggle');
        
    });



