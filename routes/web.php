<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public Guest Routes
Route::get('/', function () {
    return Inertia::render('Home');
})->name('home');

Route::get('/news', function () {
    return Inertia::render('Competition');
})->name('competition');

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('/contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('/bookings', function () {
    return Inertia::render('Bookings');
})->name('Bookings');

// Authenticated User Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', function () {
        return Inertia::render('Home');
    })->name('landing');

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard', [
            'stats' => [
                'users' => \App\Models\User::count(),
                'bookings' => 0  ,
                'images' => 0,
                'messages' => 0,
            ],
            'recentBookings' => [
                ['id' => 1, 'client_name' => 'John Doe', 'description' => 'Dragon tattoo on arm', 'preferred_date' => '2024-01-15', 'phone' => '+1234567890'],
                ['id' => 2, 'client_name' => 'Jane Smith', 'description' => 'Rose design on shoulder', 'preferred_date' => '2024-01-18', 'phone' => '+0987654321'],
            ],
            'recentMessages' => [
                ['id' => 1, 'name' => 'Mike Johnson', 'email' => 'mike@example.com', 'subject' => 'Pricing inquiry', 'message' => 'Hi, I would like to know about your pricing...', 'created_at' => '2 hours ago'],
                ['id' => 2, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com', 'subject' => 'Appointment request', 'message' => 'Can I schedule a consultation for next week?', 'created_at' => '5 hours ago'],
            ]
        ]);
    })->name('dashboard');



    // Admin Routes
    Route::prefix('admin')->group(function () {
        Route::get('/users', function () {
            return Inertia::render('Admin/Users');
        })->name('admin.users');

        Route::get('/gallery', function () {
            return Inertia::render('Admin/Gallery');
        })->name('admin.gallery');

        Route::get('/bookings', function () {
            return Inertia::render('Admin/Bookings');
        })->name('admin.bookings');

        //Add users in the system
        Route::post('/users', [RegisteredUserController::class, 'adminStore'])->name('admin.users.store');

    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
