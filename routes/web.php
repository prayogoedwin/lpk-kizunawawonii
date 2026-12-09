<?php

use App\Http\Controllers\Admin\AlurStepController;
use App\Http\Controllers\Admin\ContactSettingController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerCampusController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\SeoSettingController;
use App\Http\Controllers\Admin\TranslateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Settings;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RecordSiteVisit;
use Illuminate\Support\Facades\Route;

Route::middleware(RecordSiteVisit::class)->group(function () {
    Route::get('/', [SiteController::class, 'home'])->name('home');
    Route::view('/maintenance', 'site.maintenance')->name('maintenance');
    Route::view('/coming-soon', 'site.coming-soon')->name('coming-soon');
});

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('settings/profile', [Settings\ProfileController::class, 'edit'])->name('settings.profile.edit');
    Route::put('settings/profile', [Settings\ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [Settings\ProfileController::class, 'destroy'])->name('settings.profile.destroy');
    Route::get('settings/password', [Settings\PasswordController::class, 'edit'])->name('settings.password.edit');
    Route::put('settings/password', [Settings\PasswordController::class, 'update'])->name('settings.password.update');
    Route::get('settings/appearance', [Settings\AppearanceController::class, 'edit'])->name('settings.appearance.edit');
    Route::put('settings/appearance', [Settings\AppearanceController::class, 'update'])->name('settings.appearance.update');

    // Roles Management - dengan permission check
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index')->middleware('permission:view-roles');
    Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export')->middleware('permission:download-roles');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create')->middleware('permission:create-roles');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store')->middleware('permission:create-roles');
    Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show')->middleware('permission:show-roles');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->middleware('permission:edit-roles');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update')->middleware('permission:edit-roles');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->middleware('permission:delete-roles');

    // Permissions Management - dengan permission check
    Route::get('permissions', [PermissionController::class, 'index'])->name('permissions.index')->middleware('permission:view-permissions');
    Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export')->middleware('permission:download-permissions');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create')->middleware('permission:create-permissions');
    Route::post('permissions', [PermissionController::class, 'store'])->name('permissions.store')->middleware('permission:create-permissions');
    Route::get('permissions/{permission}', [PermissionController::class, 'show'])->name('permissions.show')->middleware('permission:show-permissions');
    Route::get('permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit')->middleware('permission:edit-permissions');
    Route::put('permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update')->middleware('permission:edit-permissions');
    Route::delete('permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy')->middleware('permission:delete-permissions');

    // Users Management - dengan permission check
    Route::get('users', [UserController::class, 'index'])->name('users.index')->middleware('permission:view-users');
    Route::get('users/export', [UserController::class, 'export'])->name('users.export')->middleware('permission:download-users');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create')->middleware('permission:create-users');
    Route::post('users', [UserController::class, 'store'])->name('users.store')->middleware('permission:create-users');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show')->middleware('permission:show-users');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->middleware('permission:edit-users');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update')->middleware('permission:edit-users');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->middleware('permission:delete-users');

    Route::post('admin/translate', TranslateController::class)->name('admin.translate')->middleware('permission:edit-pages');
    Route::get('admin/pages', [PageController::class, 'index'])->name('admin.pages.index')->middleware('permission:view-pages');
    Route::get('admin/pages/create', [PageController::class, 'create'])->name('admin.pages.create')->middleware('permission:create-pages');
    Route::post('admin/pages', [PageController::class, 'store'])->name('admin.pages.store')->middleware('permission:create-pages');
    Route::get('admin/pages/{page}/edit', [PageController::class, 'edit'])->name('admin.pages.edit')->middleware('permission:edit-pages');
    Route::put('admin/pages/{page}', [PageController::class, 'update'])->name('admin.pages.update')->middleware('permission:edit-pages');
    Route::delete('admin/pages/{page}', [PageController::class, 'destroy'])->name('admin.pages.destroy')->middleware('permission:delete-pages');

    Route::get('admin/slides', [HeroSlideController::class, 'index'])->name('admin.slides.index')->middleware('permission:view-pages');
    Route::get('admin/slides/create', [HeroSlideController::class, 'create'])->name('admin.slides.create')->middleware('permission:create-pages');
    Route::post('admin/slides', [HeroSlideController::class, 'store'])->name('admin.slides.store')->middleware('permission:create-pages');
    Route::get('admin/slides/{slide}/edit', [HeroSlideController::class, 'edit'])->name('admin.slides.edit')->middleware('permission:edit-pages');
    Route::put('admin/slides/{slide}', [HeroSlideController::class, 'update'])->name('admin.slides.update')->middleware('permission:edit-pages');
    Route::delete('admin/slides/{slide}', [HeroSlideController::class, 'destroy'])->name('admin.slides.destroy')->middleware('permission:delete-pages');
    Route::post('admin/slides/{slide}/move/{direction}', [HeroSlideController::class, 'move'])->name('admin.slides.move')->middleware('permission:edit-pages');

    Route::get('admin/partners', [PartnerCampusController::class, 'index'])->name('admin.partners.index')->middleware('permission:view-pages');
    Route::get('admin/partners/create', [PartnerCampusController::class, 'create'])->name('admin.partners.create')->middleware('permission:create-pages');
    Route::post('admin/partners', [PartnerCampusController::class, 'store'])->name('admin.partners.store')->middleware('permission:create-pages');
    Route::get('admin/partners/{partner}/edit', [PartnerCampusController::class, 'edit'])->name('admin.partners.edit')->middleware('permission:edit-pages');
    Route::put('admin/partners/{partner}', [PartnerCampusController::class, 'update'])->name('admin.partners.update')->middleware('permission:edit-pages');
    Route::delete('admin/partners/{partner}', [PartnerCampusController::class, 'destroy'])->name('admin.partners.destroy')->middleware('permission:delete-pages');
    Route::post('admin/partners/{partner}/move/{direction}', [PartnerCampusController::class, 'move'])->name('admin.partners.move')->middleware('permission:edit-pages');

    Route::get('admin/contact', [ContactSettingController::class, 'edit'])->name('admin.contact.edit')->middleware('permission:view-pages');
    Route::put('admin/contact', [ContactSettingController::class, 'update'])->name('admin.contact.update')->middleware('permission:edit-pages');

    Route::get('admin/seo', [SeoSettingController::class, 'edit'])->name('admin.seo.edit')->middleware('permission:view-pages');
    Route::put('admin/seo', [SeoSettingController::class, 'update'])->name('admin.seo.update')->middleware('permission:edit-pages');
    Route::post('admin/seo/cache', [SeoSettingController::class, 'clearCache'])->name('admin.seo.cache.clear')->middleware('permission:edit-pages');

    Route::get('admin/programs', [ProgramController::class, 'index'])->name('admin.programs.index')->middleware('permission:view-pages');
    Route::get('admin/programs/create', [ProgramController::class, 'create'])->name('admin.programs.create')->middleware('permission:create-pages');
    Route::post('admin/programs', [ProgramController::class, 'store'])->name('admin.programs.store')->middleware('permission:create-pages');
    Route::get('admin/programs/{program}/edit', [ProgramController::class, 'edit'])->name('admin.programs.edit')->middleware('permission:edit-pages');
    Route::put('admin/programs/{program}', [ProgramController::class, 'update'])->name('admin.programs.update')->middleware('permission:edit-pages');
    Route::delete('admin/programs/{program}', [ProgramController::class, 'destroy'])->name('admin.programs.destroy')->middleware('permission:delete-pages');
    Route::post('admin/programs/{program}/move/{direction}', [ProgramController::class, 'move'])->name('admin.programs.move')->middleware('permission:edit-pages');

    Route::get('admin/alur', [AlurStepController::class, 'index'])->name('admin.alur.index')->middleware('permission:view-pages');
    Route::get('admin/alur/create', [AlurStepController::class, 'create'])->name('admin.alur.create')->middleware('permission:create-pages');
    Route::post('admin/alur', [AlurStepController::class, 'store'])->name('admin.alur.store')->middleware('permission:create-pages');
    Route::get('admin/alur/{alur}/edit', [AlurStepController::class, 'edit'])->name('admin.alur.edit')->middleware('permission:edit-pages');
    Route::put('admin/alur/{alur}', [AlurStepController::class, 'update'])->name('admin.alur.update')->middleware('permission:edit-pages');
    Route::delete('admin/alur/{alur}', [AlurStepController::class, 'destroy'])->name('admin.alur.destroy')->middleware('permission:delete-pages');
    Route::post('admin/alur/{alur}/move/{direction}', [AlurStepController::class, 'move'])->name('admin.alur.move')->middleware('permission:edit-pages');

    Route::get('admin/galleries', [GalleryController::class, 'index'])->name('admin.galleries.index')->middleware('permission:view-pages');
    Route::get('admin/galleries/create', [GalleryController::class, 'create'])->name('admin.galleries.create')->middleware('permission:create-pages');
    Route::post('admin/galleries', [GalleryController::class, 'store'])->name('admin.galleries.store')->middleware('permission:create-pages');
    Route::get('admin/galleries/{gallery}/edit', [GalleryController::class, 'edit'])->name('admin.galleries.edit')->middleware('permission:edit-pages');
    Route::put('admin/galleries/{gallery}', [GalleryController::class, 'update'])->name('admin.galleries.update')->middleware('permission:edit-pages');
    Route::delete('admin/galleries/{gallery}', [GalleryController::class, 'destroy'])->name('admin.galleries.destroy')->middleware('permission:delete-pages');
    Route::post('admin/galleries/{gallery}/move/{direction}', [GalleryController::class, 'move'])->name('admin.galleries.move')->middleware('permission:edit-pages');

    Route::get('admin/posts', [PostController::class, 'index'])->name('admin.posts.index')->middleware('permission:view-pages');
    Route::get('admin/posts/create', [PostController::class, 'create'])->name('admin.posts.create')->middleware('permission:create-pages');
    Route::post('admin/posts', [PostController::class, 'store'])->name('admin.posts.store')->middleware('permission:create-pages');
    Route::get('admin/posts/{post}/edit', [PostController::class, 'edit'])->name('admin.posts.edit')->middleware('permission:edit-pages');
    Route::put('admin/posts/{post}', [PostController::class, 'update'])->name('admin.posts.update')->middleware('permission:edit-pages');
    Route::delete('admin/posts/{post}', [PostController::class, 'destroy'])->name('admin.posts.destroy')->middleware('permission:delete-pages');

    Route::get('admin/menus', [MenuController::class, 'index'])->name('admin.menus.index')->middleware('permission:view-menus');
    Route::get('admin/menus/create', [MenuController::class, 'create'])->name('admin.menus.create')->middleware('permission:edit-menus');
    Route::post('admin/menus', [MenuController::class, 'store'])->name('admin.menus.store')->middleware('permission:edit-menus');
    Route::get('admin/menus/{menu}/edit', [MenuController::class, 'edit'])->name('admin.menus.edit')->middleware('permission:edit-menus');
    Route::put('admin/menus/{menu}', [MenuController::class, 'update'])->name('admin.menus.update')->middleware('permission:edit-menus');
    Route::delete('admin/menus/{menu}', [MenuController::class, 'destroy'])->name('admin.menus.destroy')->middleware('permission:edit-menus');
    Route::post('admin/menus/{menu}/move/{direction}', [MenuController::class, 'move'])->name('admin.menus.move')->middleware('permission:edit-menus');
});

require __DIR__.'/auth.php';

Route::get('/{page:slug}', [SiteController::class, 'show'])->middleware(RecordSiteVisit::class)->name('site.page');
