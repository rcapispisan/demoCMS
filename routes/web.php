<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SiteLayoutController;
use App\Http\Controllers\Auth\AcceptInvitationController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\PublicLawyerController;
use App\Http\Controllers\PublicPageController;

Route::get('/admin/login', [LoginController::class, 'show'])->name('login');
Route::post('/admin/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'update'])->name('password.update');

Route::get('/invite/{token}', [AcceptInvitationController::class, 'show'])->name('invite.accept.show');
Route::post('/invite/{token}', [AcceptInvitationController::class, 'store'])->name('invite.accept.store');

// Legacy WordPress author pages → redirect to Our Lawyers
Route::get('/author/{any?}', function () {
    return redirect()->route('public.page.slug', ['slug' => 'our-lawyers'], 301);
})->where('any', '.*');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.pages.index'))->name('admin.home');

    Route::get('/pages', [AdminPageController::class, 'index'])->name('admin.pages.index');
    Route::get('/pages/create', [AdminPageController::class, 'create'])->name('admin.pages.create');
    Route::post('/pages', [AdminPageController::class, 'store'])->name('admin.pages.store');
    Route::post('/pages/{page}/team', [AdminPageController::class, 'updateTeam'])->name('admin.pages.team.update');
    Route::post('/pages/{page}/template', [AdminPageController::class, 'updatePageTemplate'])->name('admin.pages.template.update');
    Route::get('/pages/{page}', [AdminPageController::class, 'edit'])->name('admin.pages.edit');
    Route::post('/pages/{page}/versions', [AdminPageController::class, 'storeVersion'])->name('admin.pages.versions.store');
    Route::post('/pages/{page}/versions/current', [AdminPageController::class, 'setCurrentVersion'])->name('admin.pages.versions.setCurrent');
    Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('admin.pages.destroy');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/media', [MediaController::class, 'index'])->name('admin.media.index');
    Route::post('/media', [MediaController::class, 'store'])->name('admin.media.store');
    Route::post('/media/delete', [MediaController::class, 'destroy'])->name('admin.media.destroy');

    Route::get('/site/header', [SiteLayoutController::class, 'editHeader'])->name('admin.site.header');
    Route::post('/site/header', [SiteLayoutController::class, 'updateHeader'])->name('admin.site.header.update');
    Route::get('/site/footer', [SiteLayoutController::class, 'editFooter'])->name('admin.site.footer');
    Route::post('/site/footer', [SiteLayoutController::class, 'updateFooter'])->name('admin.site.footer.update');
    Route::get('/site/lawyers', [SiteLayoutController::class, 'editLawyers'])->name('admin.site.lawyers');
    Route::post('/site/lawyers', [SiteLayoutController::class, 'updateLawyers'])->name('admin.site.lawyers.update');

    Route::get('/logs', [AuditLogController::class, 'index'])->name('admin.logs.index');
});

Route::get('/', [PublicPageController::class, 'home'])->name('public.root');
Route::get('/home', [PublicPageController::class, 'home'])->name('public.home');
Route::get('/{pageSlug}/{lawyerSlug}', [PublicLawyerController::class, 'show'])
    ->where('pageSlug', '[a-z0-9][a-z0-9-]*')
    ->where('lawyerSlug', '[a-z0-9][a-z0-9-]*')
    ->name('public.lawyer.show');
Route::get('/{slug}', [PublicPageController::class, 'show'])->name('public.page.slug');
