<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CvController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SocialLinkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin routes — all prefixed with /admin and named "admin.*"
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])
        ->middleware('throttle:admin-login')
        ->name('login.store');
});

Route::middleware(['auth', 'auth.session', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Projects & screenshots
    Route::resource('projects', ProjectController::class)->except('show');
    Route::patch('projects/{project}/toggle', [ProjectController::class, 'toggle'])->name('projects.toggle');
    Route::post('projects/{project}/images', [ProjectImageController::class, 'store'])->name('projects.images.store');
    Route::patch('projects/{project}/images/{image}', [ProjectImageController::class, 'update'])->name('projects.images.update');
    Route::delete('projects/{project}/images/{image}', [ProjectImageController::class, 'destroy'])->name('projects.images.destroy');

    // Skills & categories
    Route::resource('skills', SkillController::class)->except('show');
    Route::patch('skills/{skill}/toggle', [SkillController::class, 'toggle'])->name('skills.toggle');
    Route::resource('skill-categories', SkillCategoryController::class)->only(['store', 'update', 'destroy']);

    // Experience & education
    Route::resource('experiences', ExperienceController::class)->except('show');
    Route::resource('education', EducationController::class)->except('show')->parameters(['education' => 'education']);

    // About me
    Route::get('about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('about', [AboutController::class, 'update'])->name('about.update');

    // Messages
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::patch('messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // CV
    Route::get('cv', [CvController::class, 'index'])->name('cv.index');
    Route::post('cv', [CvController::class, 'store'])->name('cv.store');
    Route::get('cv/{cv}', [CvController::class, 'show'])->name('cv.show');
    Route::patch('cv/{cv}/activate', [CvController::class, 'activate'])->name('cv.activate');
    Route::delete('cv/{cv}', [CvController::class, 'destroy'])->name('cv.destroy');

    // Settings & social links
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::resource('social-links', SocialLinkController::class)->only(['store', 'update', 'destroy']);

    // Activity log & account
    Route::get('activity', [ActivityController::class, 'index'])->name('activity.index');
    Route::get('account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('account/password', [AccountController::class, 'updatePassword'])->name('account.password');
});
