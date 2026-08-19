<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\CustomerPasswordController;
use App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');

Route::get('/packages', [Frontend\PackageController::class, 'index'])->name('packages.index');
Route::get('/packages/{slug}', [Frontend\PackageController::class, 'show'])->name('packages.show');
Route::get('/destination/{slug}', [Frontend\PackageController::class, 'destination'])->name('destination.show');

Route::get('/cruises', [Frontend\CruiseController::class, 'index'])->name('cruises.index');
Route::get('/cruises/{slug}', [Frontend\CruiseController::class, 'show'])->name('cruises.show');

Route::get('/services/{slug}', [Frontend\ServiceController::class, 'show'])->name('services.show');

Route::get('/blogs', [Frontend\PageController::class, 'blogs'])->name('blogs.index');
Route::get('/blogs/{slug}', [Frontend\PageController::class, 'blog'])->name('blogs.show');

Route::get('/contact-us', [Frontend\EnquiryController::class, 'contact'])->name('contact');
Route::post('/enquiry', [Frontend\EnquiryController::class, 'store'])->name('enquiry.store')->middleware('throttle:10,1');
Route::post('/newsletter', [Frontend\EnquiryController::class, 'newsletter'])->name('newsletter.store')->middleware('throttle:10,1');

// Booking
Route::get('/book/{type}/{slug}', [Frontend\BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [Frontend\BookingController::class, 'store'])->name('booking.store')->middleware('throttle:10,1');
Route::get('/booking/{code}/success', [Frontend\BookingController::class, 'success'])->name('booking.success');
Route::post('/booking/{code}/pay', [Frontend\BookingController::class, 'pay'])->name('booking.pay');
Route::post('/booking/{code}/callback', [Frontend\BookingController::class, 'callback'])->name('booking.callback');
Route::get('/booking/{code}/invoice', [Frontend\BookingController::class, 'invoice'])->name('booking.invoice');

/*
|--------------------------------------------------------------------------
| Customer authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest:web')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);

    Route::get('/forgot-password', [CustomerPasswordController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [CustomerPasswordController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [CustomerPasswordController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [CustomerPasswordController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::middleware('auth:web')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [Frontend\AccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [Frontend\AccountController::class, 'profile'])->name('profile');
    Route::put('/profile', [Frontend\AccountController::class, 'updateProfile'])->name('profile.update');
    Route::get('/bookings', [Frontend\AccountController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{code}', [Frontend\AccountController::class, 'bookingShow'])->name('bookings.show');
    Route::get('/wishlist', [Frontend\AccountController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/toggle', [Frontend\AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('admin.guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1');
    });

    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [Admin\RoleController::class, 'profile'])->name('profile');
        Route::put('/profile', [Admin\RoleController::class, 'updateProfile'])->name('profile.update');

        // Generic schema-driven CRUD modules
        $crud = [
            'categories' => Admin\CategoryController::class,
            'destinations' => Admin\DestinationController::class,
            'sliders' => Admin\SliderController::class,
            'offer-banners' => Admin\OfferBannerController::class,
            'activities' => Admin\ActivityController::class,
            'testimonials' => Admin\TestimonialController::class,
            'home-cards' => Admin\HomeCardController::class,
            'menus' => Admin\MenuController::class,
            'blogs' => Admin\BlogController::class,
            'pages' => Admin\PageController::class,
        ];

        foreach ($crud as $uri => $controller) {
            Route::get($uri, [$controller, 'index'])->name($uri.'.index');
            Route::get($uri.'/create', [$controller, 'create'])->name($uri.'.create');
            Route::post($uri, [$controller, 'store'])->name($uri.'.store');
            Route::get($uri.'/{id}/edit', [$controller, 'edit'])->name($uri.'.edit');
            Route::put($uri.'/{id}', [$controller, 'update'])->name($uri.'.update');
            Route::delete($uri.'/{id}', [$controller, 'destroy'])->name($uri.'.destroy');
            Route::post($uri.'/{id}/toggle', [$controller, 'toggle'])->name($uri.'.toggle');
        }

        // Packages (nested repeaters)
        Route::get('packages', [Admin\PackageController::class, 'index'])->name('packages.index');
        Route::get('packages/create', [Admin\PackageController::class, 'create'])->name('packages.create');
        Route::post('packages', [Admin\PackageController::class, 'store'])->name('packages.store');
        Route::get('packages/{package:id}/edit', [Admin\PackageController::class, 'edit'])->name('packages.edit');
        Route::put('packages/{package:id}', [Admin\PackageController::class, 'update'])->name('packages.update');
        Route::delete('packages/{package:id}', [Admin\PackageController::class, 'destroy'])->name('packages.destroy');
        Route::post('packages/{package:id}/toggle', [Admin\PackageController::class, 'toggle'])->name('packages.toggle');
        Route::delete('package-gallery/{image}', [Admin\PackageController::class, 'destroyGalleryImage'])->name('packages.gallery.destroy');

        // Cruises & Services (content blocks)
        foreach (['cruises' => Admin\CruiseController::class, 'services' => Admin\ServiceController::class] as $uri => $controller) {
            Route::get($uri, [$controller, 'index'])->name($uri.'.index');
            Route::get($uri.'/create', [$controller, 'create'])->name($uri.'.create');
            Route::post($uri, [$controller, 'store'])->name($uri.'.store');
            Route::get($uri.'/{id}/edit', [$controller, 'edit'])->name($uri.'.edit');
            Route::put($uri.'/{id}', [$controller, 'update'])->name($uri.'.update');
            Route::delete($uri.'/{id}', [$controller, 'destroy'])->name($uri.'.destroy');
            Route::post($uri.'/{id}/toggle', [$controller, 'toggle'])->name($uri.'.toggle');
        }

        // Customers
        Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/{id}', [Admin\CustomerController::class, 'show'])->name('customers.show');
        Route::put('customers/{id}', [Admin\CustomerController::class, 'update'])->name('customers.update');
        Route::delete('customers/{id}', [Admin\CustomerController::class, 'destroy'])->name('customers.destroy');

        // Bookings & payments
        Route::get('bookings', [Admin\BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{id}', [Admin\BookingController::class, 'show'])->name('bookings.show');
        Route::put('bookings/{id}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::post('bookings/{id}/payment', [Admin\BookingController::class, 'recordPayment'])->name('bookings.payment');
        Route::get('bookings/{id}/invoice', [Admin\BookingController::class, 'invoice'])->name('bookings.invoice');
        Route::delete('bookings/{id}', [Admin\BookingController::class, 'destroy'])->name('bookings.destroy');
        Route::get('payments', [Admin\BookingController::class, 'payments'])->name('payments.index');

        // Enquiries & newsletter
        Route::get('enquiries', [Admin\EnquiryController::class, 'index'])->name('enquiries.index');
        Route::put('enquiries/{id}/status', [Admin\EnquiryController::class, 'updateStatus'])->name('enquiries.status');
        Route::delete('enquiries/{id}', [Admin\EnquiryController::class, 'destroy'])->name('enquiries.destroy');
        Route::get('newsletters', [Admin\EnquiryController::class, 'newsletters'])->name('newsletters.index');
        Route::get('newsletters/export', [Admin\EnquiryController::class, 'exportNewsletters'])->name('newsletters.export');
        Route::delete('newsletters/{id}', [Admin\EnquiryController::class, 'destroyNewsletter'])->name('newsletters.destroy');

        // Settings
        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [Admin\SettingController::class, 'update'])->name('settings.update');

        // Roles & permissions
        Route::get('roles', [Admin\RoleController::class, 'index'])->name('roles.index');
        Route::post('roles', [Admin\RoleController::class, 'store'])->name('roles.store');
        Route::get('roles/{id}/edit', [Admin\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('roles/{id}', [Admin\RoleController::class, 'update'])->name('roles.update');
        Route::delete('roles/{id}', [Admin\RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('admins', [Admin\RoleController::class, 'admins'])->name('admins.index');
        Route::post('admins', [Admin\RoleController::class, 'storeAdmin'])->name('admins.store');
        Route::put('admins/{id}', [Admin\RoleController::class, 'updateAdmin'])->name('admins.update');
        Route::delete('admins/{id}', [Admin\RoleController::class, 'destroyAdmin'])->name('admins.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Legacy .php URL redirects (preserve SEO from the old static site)
|--------------------------------------------------------------------------
*/

Route::get('/{file}.php', [Frontend\LegacyRedirectController::class, 'redirect'])
    ->where('file', '[A-Za-z0-9\-_]+');

/*
|--------------------------------------------------------------------------
| Dynamic CMS pages (keep last — catch-all slug)
|--------------------------------------------------------------------------
*/

Route::get('/{slug}', [Frontend\PageController::class, 'show'])->name('page.show')->where('slug', '[A-Za-z0-9\-_]+');
