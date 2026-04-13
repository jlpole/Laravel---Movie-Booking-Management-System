<?php

use Illuminate\Support\Facades\Route;



use App\Http\Controllers\AdminController;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CustomerController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('auth.login')
    ->middleware('auth.redirect');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'admindashboard'])->name('admin.dashboard');
    Route::get('/admin/staffPage', [AdminController::class, 'staff'])->name('admin.staff');
    Route::get('/admin/movies', [AdminController::class, 'movies'])->name('admin.movies');
    Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/stafflist', [AdminController::class, 'stafflist'])->name('admin.stafflist');
    Route::post('/admin/staff/store', [AdminController::class, 'storeCreateStaff'])->name('admin.storeCreateStaff');
    Route::post('/admin/staff/update', [AdminController::class, 'updateStaff'])->name('admin.staff.update');
    Route::get('/admin/movies/create', [AdminController::class, 'create'])->name('admin.movies.create');
    Route::post('/admin/movies', [AdminController::class, 'store'])->name('admin.movies.store');
 
    Route::get('/movies/edit/{id}', [AdminController::class, 'edit'])->name('admin.movies.edit'); // Edit movie (optional)
    Route::post('/movies/update/{id}', [AdminController::class, 'update'])->name('admin.movies.update'); // Update movie
    Route::delete('/movies/{id}', [AdminController::class, 'destroy'])->name('admin.movies.destroy'); // Delete movie




   


});


// Staff Routes




Route::middleware(['auth:staff'])->group(function () {

    Route::get('/staff/dashboard', [StaffController::class, 'staffdashboard'])->name('staff.dashboard');
    Route::get('/staff/Book', [StaffController::class, 'staffbook'])->name('staff.Book');
    Route::get('/staff/History', [StaffController::class, 'staffHistory'])->name('staff.History');
    Route::get('/staff/Profile', [StaffController::class, 'staffProfile'])->name('staff.Profile');
    Route::get('/staff/movies', [StaffController::class, 'staffmovies'])->name('staff.movies');


});

// Customer Routes
// Show Register & Login Form (both in the same view)


// Handle Registration Form Submission
Route::get('/register', [CustomerController::class, 'showRegistrationForm'])->name('show.register');
Route::post('/register', [CustomerController::class, 'register'])->name('customer.register');
Route::get('/landingpage', [CustomerController::class, 'landingpage'])->name('landingpage');



Route::middleware(['auth:customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerController::class, 'customerdashboard'])->name('customer.dashboard');
    Route::get('/customer/book', [CustomerController::class, 'customerbooked'])->name('customer.book');
    Route::get('/customer/history', [CustomerController::class, 'customerhistory'])->name('customer.history');
    Route::get('/customer/profile', [CustomerController::class, 'customerprofile'])->name('customer.profile');
    Route::get('/customer/bookedlist', [CustomerController::class, 'bookedlist'])->name('customer.bookedlist');
    Route::post('/customer/book', [CustomerController::class, 'bookcustomer'])->name('customer.bookstore');
    Route::get('/booked-seats', [CustomerController::class, 'getBookedSeats'])->name('booked.seats');
    Route::post('/customer/book', [CustomerController::class, 'bookcustomer'])->name('customer.bookstore');

});
