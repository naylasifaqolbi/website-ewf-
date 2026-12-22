
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicantPageController;
use App\Http\Controllers\HrApplicationController;
use App\Http\Controllers\HR\JobVacancyController;
use App\Http\Controllers\HR\SelectionController;
use App\Http\Controllers\HR\RecruitmentReportController;
use App\Http\Controllers\Admin\ExecutiveDashboardController;
use App\Http\Controllers\GeneratedDocumentController;

/*
|--------------------------------------------------------------------------
| BERANDA
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


/*
|--------------------------------------------------------------------------
| INFORMASI PERUSAHAAN
|--------------------------------------------------------------------------
*/

Route::get('/tentang-kami', [PublicPageController::class, 'about'])
    ->name('about');

Route::get('/profil-perusahaan', [PublicPageController::class, 'profile'])
    ->name('profile');

Route::get('/produk-layanan', [PublicPageController::class, 'products'])
    ->name('products');

Route::get('/fasilitas-layanan', [PublicPageController::class, 'facilities'])
    ->name('facilities');

Route::get('/legalitas', [PublicPageController::class, 'legality'])
    ->name('legality');

Route::get('/wakil-pialang', [PublicPageController::class, 'brokers'])
    ->name('brokers');

Route::get('/badan-regulasi', [PublicPageController::class, 'regulators'])
    ->name('regulators');

Route::get('/data-historis', [PublicPageController::class, 'historicalData'])
    ->name('historical-data');

Route::get('/kontak', [PublicPageController::class, 'contact'])
    ->name('contact');


/*
|--------------------------------------------------------------------------
| BERITA
|--------------------------------------------------------------------------
*/

Route::get('/berita', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/berita/{slug}', [NewsController::class, 'show'])
    ->name('news.show');


/*
|--------------------------------------------------------------------------
| KARIER DAN MAGANG
|--------------------------------------------------------------------------
*/

Route::get('/karier', [CareerController::class, 'index'])
    ->name('careers');

Route::get('/karier/lowongan-kerja', [CareerController::class, 'jobs'])
    ->name('careers.jobs');

Route::get('/karier/magang-mahasiswa', [CareerController::class, 'studentInternship'])
    ->name('careers.internship-student');

Route::get('/karier/magang-sma-smk', [CareerController::class, 'schoolInternship'])
    ->name('careers.internship-school');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::controller(AuthController::class)->group(function () {

    // Halaman Login.
    Route::get('/login', 'showLogin')
        ->name('login');

    // Proses Login dengan pembatasan percobaan.
    Route::post('/login', 'login')
        ->middleware('throttle:5,1')
        ->name('login.process');

    // Halaman Registrasi.
    Route::get('/register', 'showRegister')
        ->name('register');

    // Proses Registrasi.
    Route::post('/register', 'register')
        ->name('register.process');

    // Proses Logout.
    Route::post('/logout', 'logout')
        ->name('logout');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD USER
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/user', [DashboardController::class, 'user'])
    ->middleware('role:user')
    ->name('dashboard.user');


Route::get('/riwayat-pengajuan', [ApplicantPageController::class, 'riwayatPengajuan'])
    ->middleware(['auth', 'role:user'])
    ->name('riwayat.pengajuan');

/*
|--------------------------------------------------------------------------
| PROFILE USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/profil', [UserProfileController::class, 'edit'])
        ->name('user.profile.edit');

    Route::patch('/profil', [UserProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::patch('/profil/password', [UserProfileController::class, 'updatePassword'])
        ->name('user.profile.password');

});
    

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard.admin');

    Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/users', [
            \App\Http\Controllers\Admin\UserManagementController::class,
            'index'
        ])->name('users.index');

        Route::patch('/users/{user}/status', [
            \App\Http\Controllers\Admin\UserManagementController::class,
            'updateStatus'
        ])->name('users.status');

        Route::patch('/users/{user}/role', [
            \App\Http\Controllers\Admin\UserManagementController::class,
            'updateRole'
        ])->name('users.role');

        Route::get('/audit-logs', [
            \App\Http\Controllers\Admin\AuditLogController::class,
            'index'
        ])->name('audit-logs.index');

        Route::get('/executive-dashboard', [
            ExecutiveDashboardController::class,
            'index'
        ])->name('executive-dashboard');

        Route::get('/executive-dashboard/export', [
            \App\Http\Controllers\Admin\ExecutiveDashboardController::class,
            'export'
        ])->name('executive-dashboard.export');

        Route::get('/executive-dashboard/applications', [
            ExecutiveDashboardController::class,
            'applications'
        ])->name('executive-dashboard.applications');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD HR
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/hr', [DashboardController::class, 'hr'])
    ->middleware('role:hr')
    ->name('dashboard.hr');


Route::middleware(['auth', 'role:user'])->group(function () {

    // Halaman Formulir Pendaftaran Magang
    Route::get('/pendaftaran-magang', [ApplicantPageController::class, 'pendaftaranMagang'])
        ->name('pendaftaran.magang');

    // Proses Pengiriman Formulir Pendaftaran Magang
    Route::post('/pendaftaran-magang', [ApplicantPageController::class, 'storeInternship'])
        ->name('pendaftaran.magang.store');

    // Halaman Formulir Lamaran Kerja
    Route::get('/lamaran-kerja', [ApplicantPageController::class, 'lamaranKerja'])
        ->name('lamaran.kerja');

    // Proses Pengiriman Formulir Lamaran Kerja
    Route::post('/lamaran-kerja', [ApplicantPageController::class, 'storeJob'])
        ->name('lamaran.kerja.store');

});

/*
|--------------------------------------------------------------------------
| HR - Pengelolaan Pendaftar
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| HR - MANAJEMEN REKRUTMEN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:hr'])
    ->prefix('hr')
    ->name('hr.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN LOWONGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/vacancies', [
            JobVacancyController::class,
            'index'
        ])->name('vacancies.index');

        Route::get('/vacancies/create', [
            JobVacancyController::class,
            'create'
        ])->name('vacancies.create');

        Route::post('/vacancies', [
            JobVacancyController::class,
            'store'
        ])->name('vacancies.store');

        Route::get('/vacancies/{vacancy}/edit', [
            JobVacancyController::class,
            'edit'
        ])->name('vacancies.edit');

        Route::put('/vacancies/{vacancy}', [
            JobVacancyController::class,
            'update'
        ])->name('vacancies.update');

        Route::patch('/vacancies/{vacancy}/status', [
            JobVacancyController::class,
            'updateStatus'
        ])->name('vacancies.status');

        Route::delete('/vacancies/{vacancy}', [
            JobVacancyController::class,
            'destroy'
        ])->name('vacancies.destroy');


        /*
        |--------------------------------------------------------------------------
        | DATA PENGAJUAN
        |--------------------------------------------------------------------------
        */

        Route::get('/applications', [
            \App\Http\Controllers\HrApplicationController::class,
            'index'
        ])->name('applications.index');

        Route::get('/applications/{application}', [
            \App\Http\Controllers\HrApplicationController::class,
            'show'
        ])->name('applications.show');

        Route::patch('/documents/{document}/verify', [
            \App\Http\Controllers\HrApplicationController::class,
            'verifyDocument'
        ])->name('documents.verify');

        Route::get('/documents/{document}/download', [
            \App\Http\Controllers\HrApplicationController::class,
            'downloadDocument'
        ])->name('documents.download');

        Route::patch('/applications/{application}/status', [
            \App\Http\Controllers\HrApplicationController::class,
            'updateStatus'
        ])->name('applications.status');


        /*
        |--------------------------------------------------------------------------
        | PROSES SELEKSI
        |--------------------------------------------------------------------------
        */

        Route::get('/selections', [
            SelectionController::class,
            'index'
        ])->name('selections.index');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN REKRUTMEN
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [
            RecruitmentReportController::class,
            'index'
        ])->name('reports.index');

        Route::get('/reports/export', [
            RecruitmentReportController::class,
            'export'
        ])->name('reports.export');

        Route::get(
    '/generated-documents/{document}/download',
    [GeneratedDocumentController::class, 'downloadForHr']
)->name('generated-documents.download');


    });


Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get(
        '/my-generated-documents/{document}/download',
        [GeneratedDocumentController::class, 'downloadForApplicant']
    )->name('applicant.generated-documents.download');

});
