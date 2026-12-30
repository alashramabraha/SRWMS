<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\FeedbackController;

Route::get('/', function () {
    return view('welcome');
});


//Middleware
Route::middleware('guest')->group(function () {


//Registration routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');


//Login routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

});


Route::middleware('auth')->group(function () {

//Logout route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});



// Customer Dashboard
Route::middleware(['auth', 'role:customer'])->group(function () {

    Route::get('/customer/dashboard', [
        DashboardController::class,
        'customerDashboard'
    ])->name('customer.dashboard');

    // Service Request routes for customers
    Route::get('/customer/requests', [ServiceRequestController::class, 'index'])
    ->name('customer.requests.index');

    Route::get('/customer/requests/create', [ServiceRequestController::class, 'create'])
    ->name('customer.requests.create');

    Route::post('/customer/requests', [ServiceRequestController::class, 'store'])
    ->name('customer.requests.store');

    Route::get('/customer/requests/{id}', [ServiceRequestController::class, 'show'])
    ->name('customer.requests.show');

    Route::get('/customer/feedback', [FeedbackController::class, 'index'])
    ->name('customer.feedback.index');

    Route::get('/customer/feedback/{id}', [FeedbackController::class, 'create'])
    ->name('customer.feedback.create');

    Route::post('/customer/feedback/{id}', [FeedbackController::class, 'store'])
    ->name('customer.feedback.store');

});


// Manager Dashboard
Route::middleware(['auth', 'role:manager'])->group(function () {

    Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])
        ->name('manager.dashboard');

    Route::get('/manager/requests', [ManagerController::class, 'requests'])
        ->name('manager.requests.index');

    Route::get('/manager/requests/{id}', [ManagerController::class, 'showRequest'])
        ->name('manager.requests.show');

    Route::post('/manager/requests/{id}/assign', [ManagerController::class, 'assignTechnician'])
    ->name('manager.requests.assign');
    
    // Customer Management
    Route::get('/manager/customers', [ManagerController::class, 'customers'])
    ->name('manager.customers.index');


    // Technician Management
    Route::get('/manager/technicians', [ManagerController::class, 'technicians'])
    ->name('manager.technicians.index');

    Route::get('/manager/technicians/create', [ManagerController::class, 'createTechnician'])
    ->name('manager.technicians.create');

    Route::post('/manager/technicians', [ManagerController::class, 'storeTechnician'])
    ->name('manager.technicians.store');

    Route::patch('/manager/technicians/{id}/toggle', [ManagerController::class, 'toggleTechnician'])
    ->name('manager.technicians.toggle');

    
    //Reports
    Route::get('/manager/reports', [ManagerController::class, 'reports'])
    ->name('manager.reports.index');

});


// Technician Dashboard
Route::middleware(['auth', 'role:technician'])->group(function () {

    Route::get('/technician/dashboard', [TechnicianController::class, 'dashboard'])
        ->name('technician.dashboard');

    Route::get('/technician/work-orders', [TechnicianController::class, 'index'])
        ->name('technician.work-orders.index');

    Route::get('/technician/work-orders/{id}', [TechnicianController::class, 'show'])
        ->name('technician.work-orders.show');    

    Route::post('/technician/work-orders/{id}/status', [TechnicianController::class, 'updateStatus'])
        ->name('technician.work-orders.status');

});


