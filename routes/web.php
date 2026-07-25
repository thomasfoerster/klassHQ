<?php

use App\Http\Controllers\GuardiansController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\TeachingAgreementsController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\WaitingListController;
use Illuminate\Support\Facades\Route;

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

Route::view('/', 'welcome');

Route::get('/language/{locale}', [App\Http\Controllers\LanguageController::class, 'switchLang'])
    ->name('language.switch');

Route::get('/wl/{slug}', [App\Http\Controllers\PublicWaitingListController::class, 'show'])
    ->name('waiting-list.public');
Route::post('/wl/{slug}', [App\Http\Controllers\PublicWaitingListController::class, 'store'])
    ->name('waiting-list.store');

Route::get('/imprint', [App\Http\Controllers\PageController::class, 'imprint'])->name('pages.imprint');
Route::get('/privacy', [App\Http\Controllers\PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [App\Http\Controllers\PageController::class, 'terms'])->name('pages.terms');
Route::get('/roadmap', [App\Http\Controllers\PageController::class, 'roadmap'])->name('pages.roadmap');

Route::middleware(['web','auth'])->group(function () {
    Route::get('dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    Route::get('timetable', [App\Http\Controllers\TimetableController::class, 'index'])->name('timetable');
    Route::put('student-teaching-appointments/{uuid}', [App\Http\Controllers\DashboardController::class, 'updateAppointment'])->name('student-teaching-appointments.update');

    Route::view('profile', 'profile')->name('profile');

    Route::get('company/settings', [App\Http\Controllers\CompanySettingsController::class, 'edit'])->name('company.settings');
    Route::patch('company/settings/company', [App\Http\Controllers\CompanySettingsController::class, 'updateCompany'])->name('company.settings.update.company');
    Route::patch('company/settings/waitinglist', [App\Http\Controllers\CompanySettingsController::class, 'updateWaitinglist'])->name('company.settings.update.waitinglist');

    Route::get('/students', [StudentsController::class, 'index'])->name('students');
    Route::post('/students', [StudentsController::class, 'store'])->name('students.store');
    Route::get('/students/{uuid}', [StudentsController::class, 'show'])->name('students.show');
    Route::put('/students/{uuid}', [StudentsController::class, 'update'])->name('students.update');
    Route::delete('/students/{uuid}', [StudentsController::class, 'destroy'])->name('students.destroy');
    Route::post('/students/{uuid}/attendance', [StudentsController::class, 'storeAttendance'])->name('students.attendance.store');
    Route::post('/students/{uuid}/guardians', [GuardiansController::class, 'store'])->name('guardians.store');
    Route::put('/students/{studentUuid}/guardians/{guardianUuid}', [GuardiansController::class, 'update'])->name('guardians.update');
    Route::delete('/students/{studentUuid}/guardians/{guardianUuid}', [GuardiansController::class, 'destroy'])->name('guardians.destroy');

    Route::get('/waiting-list', [WaitingListController::class, 'index'])->name('waiting-list');
    Route::get('/waiting-list/{waitingListEntry}', [WaitingListController::class, 'show'])->name('waiting-list.show');
    Route::delete('/waiting-list/{waitingListEntry}', [WaitingListController::class, 'destroy'])->name('waiting-list.destroy');
    Route::post('/waiting-list/{waitingListEntry}/create-student', [WaitingListController::class, 'createStudent'])->name('waiting-list.create-student');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{uuid}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::get('/inventory/{uuid}/image', [InventoryController::class, 'image'])->name('inventory.image');
    Route::put('/inventory/{uuid}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{uuid}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

    Route::post('/lendings', [InventoryController::class, 'storeLending'])->name('lendings.store');
    Route::post('/lendings/{uuid}/return', [InventoryController::class, 'returnLending'])->name('lendings.return');

    Route::post('/teaching-agreements', [TeachingAgreementsController::class, 'store'])->name('teaching-agreements.store');
    Route::put('/teaching-agreements/{uuid}', [TeachingAgreementsController::class, 'update'])->name('teaching-agreements.update');
    Route::delete('/teaching-agreements/{uuid}', [TeachingAgreementsController::class, 'destroy'])->name('teaching-agreements.destroy');
});

require __DIR__.'/auth.php';
