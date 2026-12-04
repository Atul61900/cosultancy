<?php

use App\Http\Controllers\Admin\AcademicProfilesController as AdminAcademicProfilesController;
use App\Http\Controllers\Admin\ApplicationsController as AdminApplicationsController;
use App\Http\Controllers\Admin\BookingsController;
use App\Http\Controllers\Admin\CoursesController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationsController;
use App\Http\Controllers\Admin\DocumentsController as AdminDocumentsController;
use App\Http\Controllers\Admin\EnquiriesController;
use App\Http\Controllers\Admin\FaqsController;
use App\Http\Controllers\Admin\ServicesController;
use App\Http\Controllers\Admin\TestimonialsController;
use App\Http\Controllers\Admin\UniversitiesController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Api\AcademicProfileController as ApiAcademicProfileController;
use App\Http\Controllers\Api\ApplicationsController as ApiApplicationsController;
use App\Http\Controllers\Api\BookingsController as ApiBookingsController;
use App\Http\Controllers\Api\ChatbotController;
use App\Http\Controllers\Api\ContactEnquiriesController as ApiContactEnquiriesController;
use App\Http\Controllers\Api\CoursesController as ApiCoursesController;
use App\Http\Controllers\Api\DestinationsController as ApiDestinationsController;
use App\Http\Controllers\Api\DocumentRequirementsController as ApiDocumentRequirementsController;
use App\Http\Controllers\Api\DocumentsController as ApiDocumentsController;
use App\Http\Controllers\Api\FaqsController as ApiFaqsController;
use App\Http\Controllers\Api\NotificationsController;
use App\Http\Controllers\Api\ScholarshipsController as ApiScholarshipsController;
use App\Http\Controllers\Api\ServicesController as ApiServicesController;
use App\Http\Controllers\Api\SiteController as ApiSiteController;
use App\Http\Controllers\Api\TestimonialsController as ApiTestimonialsController;
use App\Http\Controllers\Api\TestPrepController as ApiTestPrepController;
use App\Http\Controllers\Api\UniversitiesController as ApiUniversitiesController;
use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public content API
|--------------------------------------------------------------------------
*/

Route::get('destinations', [ApiDestinationsController::class, 'index']);
Route::get('destinations/{destination:slug}', [ApiDestinationsController::class, 'show']);
Route::get('universities', [ApiUniversitiesController::class, 'index']);
Route::get('universities/{university:slug}', [ApiUniversitiesController::class, 'show']);
Route::get('courses', [ApiCoursesController::class, 'index']);
Route::get('courses/{course:slug}', [ApiCoursesController::class, 'show']);
Route::get('services', [ApiServicesController::class, 'index']);
Route::get('test-prep', [ApiTestPrepController::class, 'index']);
Route::get('site', [ApiSiteController::class, 'index']);
Route::get('scholarships', [ApiScholarshipsController::class, 'index']);
Route::get('testimonials', [ApiTestimonialsController::class, 'index']);
Route::get('faqs', [ApiFaqsController::class, 'index']);
Route::get('document-requirements', [ApiDocumentRequirementsController::class, 'index']);
Route::get('meta', [ApiDestinationsController::class, 'meta']);

/*
|--------------------------------------------------------------------------
| Chatbot
|--------------------------------------------------------------------------
*/

Route::post('chatbot', [ChatbotController::class, 'chat'])->middleware('throttle:chatbot');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
| Sanctum's SPA flow requires a GET /sanctum/csrf-cookie request before
| any POST/PATCH/DELETE request from the Vite frontend.
*/

Route::middleware('throttle:auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('user', [AuthController::class, 'me']);
    Route::get('me/bookings', [ApiBookingsController::class, 'index']);
    Route::get('me/booking-eligibility', [ApiBookingsController::class, 'eligibility']);
    Route::get('me/documents', [ApiDocumentsController::class, 'index']);
    Route::get('me/applications', [ApiApplicationsController::class, 'index']);
    Route::get('me/academic-profile', [ApiAcademicProfileController::class, 'show']);
    Route::match(['put', 'patch'], 'me/academic-profile', [ApiAcademicProfileController::class, 'update']);
    Route::get('me/notifications', [NotificationsController::class, 'index']);
    Route::post('documents', [ApiDocumentsController::class, 'store'])->middleware('throttle:uploads');
    Route::get('documents/{document}/file', [ApiDocumentsController::class, 'file'])->name('documents.file');
    Route::delete('documents/{document}', [ApiDocumentsController::class, 'destroy']);
    Route::post('applications', [ApiApplicationsController::class, 'store']);
    Route::delete('applications/{application}', [ApiApplicationsController::class, 'destroy']);
    // Booking requires a signed-in student whose academic requirement form is
    // complete (enforced in StoreBookingRequest).
    Route::post('bookings', [ApiBookingsController::class, 'store'])->middleware('throttle:bookings');
    Route::post('logout', [AuthController::class, 'logout']);
});

/*
|--------------------------------------------------------------------------
| Public form submissions
|--------------------------------------------------------------------------
*/

Route::get('bookings/slots', [ApiBookingsController::class, 'slots']);
Route::post('contact', [ApiContactEnquiriesController::class, 'store'])->middleware('throttle:contact');

/*
|--------------------------------------------------------------------------
| Admin API — session authenticated, admin role only
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('stats', [DashboardController::class, 'index']);

    Route::get('academic-profiles', [AdminAcademicProfilesController::class, 'index']);
    Route::get('academic-profiles/{academicProfile}', [AdminAcademicProfilesController::class, 'show']);
    Route::patch('academic-profiles/{academicProfile}/status', [AdminAcademicProfilesController::class, 'updateStatus']);
    Route::patch('academic-profiles/{academicProfile}/notes', [AdminAcademicProfilesController::class, 'updateNotes']);

    Route::get('bookings', [BookingsController::class, 'index']);
    Route::get('bookings/{booking}', [BookingsController::class, 'show']);
    Route::patch('bookings/{booking}/status', [BookingsController::class, 'updateStatus']);
    Route::patch('bookings/{booking}/notes', [BookingsController::class, 'updateNotes']);
    Route::delete('bookings/{booking}', [BookingsController::class, 'destroy']);

    Route::get('enquiries', [EnquiriesController::class, 'index']);
    Route::get('enquiries/{enquiry}', [EnquiriesController::class, 'show']);
    Route::patch('enquiries/{enquiry}/status', [EnquiriesController::class, 'updateStatus']);
    Route::delete('enquiries/{enquiry}', [EnquiriesController::class, 'destroy']);

    Route::get('documents', [AdminDocumentsController::class, 'index']);
    Route::get('documents/{document}', [AdminDocumentsController::class, 'show']);
    Route::patch('documents/{document}/status', [AdminDocumentsController::class, 'updateStatus']);
    Route::delete('documents/{document}', [AdminDocumentsController::class, 'destroy']);

    Route::get('applications', [AdminApplicationsController::class, 'index']);
    Route::get('applications/{application}', [AdminApplicationsController::class, 'show']);
    Route::patch('applications/{application}/status', [AdminApplicationsController::class, 'updateStatus']);
    Route::delete('applications/{application}', [AdminApplicationsController::class, 'destroy']);

    Route::get('destinations', [DestinationsController::class, 'index']);
    Route::post('destinations', [DestinationsController::class, 'store']);
    Route::get('destinations/{destination}', [DestinationsController::class, 'show']);
    Route::put('destinations/{destination}', [DestinationsController::class, 'update']);
    Route::delete('destinations/{destination}', [DestinationsController::class, 'destroy']);

    Route::get('universities', [UniversitiesController::class, 'index']);
    Route::post('universities', [UniversitiesController::class, 'store']);
    Route::get('universities/{university}', [UniversitiesController::class, 'show']);
    Route::put('universities/{university}', [UniversitiesController::class, 'update']);
    Route::delete('universities/{university}', [UniversitiesController::class, 'destroy']);

    Route::get('courses', [CoursesController::class, 'index']);
    Route::post('courses', [CoursesController::class, 'store']);
    Route::get('courses/{course}', [CoursesController::class, 'show']);
    Route::put('courses/{course}', [CoursesController::class, 'update']);
    Route::delete('courses/{course}', [CoursesController::class, 'destroy']);

    Route::get('services', [ServicesController::class, 'index']);
    Route::post('services', [ServicesController::class, 'store']);
    Route::get('services/{service}', [ServicesController::class, 'show']);
    Route::put('services/{service}', [ServicesController::class, 'update']);
    Route::delete('services/{service}', [ServicesController::class, 'destroy']);

    Route::get('testimonials', [TestimonialsController::class, 'index']);
    Route::post('testimonials', [TestimonialsController::class, 'store']);
    Route::get('testimonials/{testimonial}', [TestimonialsController::class, 'show']);
    Route::put('testimonials/{testimonial}', [TestimonialsController::class, 'update']);
    Route::delete('testimonials/{testimonial}', [TestimonialsController::class, 'destroy']);

    Route::get('faqs', [FaqsController::class, 'index']);
    Route::post('faqs', [FaqsController::class, 'store']);
    Route::get('faqs/{faq}', [FaqsController::class, 'show']);
    Route::put('faqs/{faq}', [FaqsController::class, 'update']);
    Route::delete('faqs/{faq}', [FaqsController::class, 'destroy']);

    Route::get('users', [UsersController::class, 'index']);
    Route::post('users', [UsersController::class, 'store']);
    Route::get('users/{user}', [UsersController::class, 'show']);
    Route::put('users/{user}', [UsersController::class, 'update']);
    Route::delete('users/{user}', [UsersController::class, 'destroy']);
});
