<?php

use App\Http\Controllers\Admin\Web\AcademicProfileController;
use App\Http\Controllers\Admin\Web\ApplicationController;
use App\Http\Controllers\Admin\Web\AuthController;
use App\Http\Controllers\Admin\Web\BookingController;
use App\Http\Controllers\Admin\Web\ContentController;
use App\Http\Controllers\Admin\Web\DashboardController;
use App\Http\Controllers\Admin\Web\DocumentController;
use App\Http\Controllers\Admin\Web\EnquiryController;
use App\Http\Controllers\Admin\Web\SiteSettingController;
use App\Http\Controllers\Admin\Web\TestPrepController;
use App\Http\Requests\AdminInputProcessor;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Administrator sign-in
|--------------------------------------------------------------------------
| The sign-in form lives on its own public URL so it can be exposed through
| the frontend at /site-management. The dashboard itself stays under /admin.
*/

Route::prefix('site-management')->name('site-management.')->middleware('guest:web')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('admin.web')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
        Route::patch('bookings/{booking}/notes', [BookingController::class, 'updateNotes'])->name('bookings.notes');
        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');

        Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::patch('enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
        Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
        Route::get('documents/{document}/file', [DocumentController::class, 'file'])->name('documents.file');
        Route::patch('documents/{document}/status', [DocumentController::class, 'updateStatus'])->name('documents.status');
        Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::patch('applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::delete('applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');

        Route::get('academic-profiles', [AcademicProfileController::class, 'index'])->name('academic-profiles.index');
        Route::get('academic-profiles/{academicProfile}', [AcademicProfileController::class, 'show'])->name('academic-profiles.show');
        Route::patch('academic-profiles/{academicProfile}/status', [AcademicProfileController::class, 'updateStatus'])->name('academic-profiles.status');
        Route::patch('academic-profiles/{academicProfile}/notes', [AcademicProfileController::class, 'updateNotes'])->name('academic-profiles.notes');

        Route::get('site-settings/edit', [SiteSettingController::class, 'edit'])->name('site-settings.edit');
        Route::put('site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');

        Route::get('test-preparation', [TestPrepController::class, 'edit'])->name('test-preparation.edit');
        Route::put('test-preparation', [TestPrepController::class, 'update'])->name('test-preparation.update');

        Route::get('{resource}', [ContentController::class, 'index'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->name('content.index');
        Route::get('{resource}/create', [ContentController::class, 'create'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->name('content.create');
        Route::post('{resource}', [ContentController::class, 'store'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->name('content.store');
        Route::get('{resource}/{record}/edit', [ContentController::class, 'edit'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->whereNumber('record')
            ->name('content.edit');
        Route::put('{resource}/{record}', [ContentController::class, 'update'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->whereNumber('record')
            ->name('content.update');
        Route::delete('{resource}/{record}', [ContentController::class, 'destroy'])
            ->whereIn('resource', AdminInputProcessor::resources())
            ->whereNumber('record')
            ->name('content.destroy');
    });
});
