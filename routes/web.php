<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AccessRequestController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DownloadLogController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\OtpLoginController;
use App\Http\Controllers\BlogPublicController;
use App\Http\Controllers\CoursePublicController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Panel\CommentController as PanelCommentController;
use App\Http\Controllers\Panel\DashboardController as PanelDashboardController;
use App\Http\Controllers\Panel\MyCourseController;
use App\Http\Controllers\Panel\ProfileController;
use App\Http\Controllers\Panel\TicketController as PanelTicketController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| سئو: نقشه سایت، ربات‌ها و فیدهای Atom
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::feeds();

/*
|--------------------------------------------------------------------------
| صفحات عمومی
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/courses', [CoursePublicController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CoursePublicController::class, 'show'])->name('courses.show');
Route::post('/courses/{course:slug}/comments', [CoursePublicController::class, 'storeComment'])
    ->middleware(['auth', 'throttle:comments'])
    ->name('courses.comments.store');

/*
|--------------------------------------------------------------------------
| بلاگ
|--------------------------------------------------------------------------
*/

Route::get('/blog', [BlogPublicController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogPublicController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| احراز هویت با OTP پیامکی
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:otp-request')->group(function () {
    Route::post('/auth/otp/request', [OtpLoginController::class, 'requestOtp'])->name('auth.otp.request');
    Route::post('/auth/otp/resend', [OtpLoginController::class, 'resend'])->name('auth.otp.resend');
});

Route::middleware('throttle:otp-verify')->group(function () {
    Route::post('/auth/otp/verify', [OtpLoginController::class, 'verify'])->name('auth.otp.verify');
});

Route::get('/auth/login', [OtpLoginController::class, 'showLogin'])->name('auth.login');
Route::get('/auth/otp', [OtpLoginController::class, 'showOtp'])->name('auth.otp.show');
Route::post('/auth/logout', [OtpLoginController::class, 'logout'])->name('auth.logout');

/*
|--------------------------------------------------------------------------
| دانلود با لینک امضاشده
|--------------------------------------------------------------------------
*/

Route::get('/download/{file}', [DownloadController::class, 'show'])
    ->middleware(['auth', 'signed'])
    ->name('download.file');

/*
|--------------------------------------------------------------------------
| تصاویر خصوصی (پیوست تیکت / رسید واریز)
|--------------------------------------------------------------------------
*/

Route::get('/attachments/tickets/{message}', [AttachmentController::class, 'ticketAttachment'])
    ->middleware('auth')
    ->name('tickets.attachment');

/*
|--------------------------------------------------------------------------
| پنل کاربری
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('panel')->group(function () {
    Route::get('/', [PanelDashboardController::class, 'index'])->name('panel.dashboard');

    Route::get('/courses', [MyCourseController::class, 'index'])->name('panel.courses.index');
    Route::get('/courses/{course:slug}', [MyCourseController::class, 'show'])->name('panel.courses.show');
    Route::post('/courses/{course:slug}/request', [MyCourseController::class, 'requestAccess'])
        ->middleware('throttle:access-requests')
        ->name('panel.courses.request');
    Route::post('/files/{file}/link', [MyCourseController::class, 'fileLink'])
        ->middleware('throttle:download-links')
        ->name('panel.files.link');

    // نظرات من (دوره‌ها)
    Route::get('/comments', [PanelCommentController::class, 'index'])->name('panel.comments.index');
    Route::delete('/comments', [PanelCommentController::class, 'destroy'])->name('panel.comments.destroy');

    Route::get('/tickets', [PanelTicketController::class, 'index'])->name('panel.tickets.index');
    Route::post('/tickets', [PanelTicketController::class, 'store'])
        ->middleware('throttle:tickets')
        ->name('panel.tickets.store');
    Route::get('/tickets/{ticket}', [PanelTicketController::class, 'show'])->name('panel.tickets.show');
    Route::post('/tickets/{ticket}/reply', [PanelTicketController::class, 'reply'])
        ->middleware('throttle:tickets')
        ->name('panel.tickets.reply');
    Route::post('/tickets/{ticket}/close', [PanelTicketController::class, 'close'])->name('panel.tickets.close');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('panel.profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('panel.profile.update');
});

/*
|--------------------------------------------------------------------------
| پنل مدیریت
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // کاربران
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{user}/permissions', [UserController::class, 'storePermission'])->name('admin.users.permissions.store');

    // دوره‌ها
    Route::get('/courses', [CourseController::class, 'index'])->name('admin.courses.index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('admin.courses.store');
    Route::get('/courses/{course:slug}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
    Route::put('/courses/{course:slug}', [CourseController::class, 'update'])->name('admin.courses.update');
    Route::delete('/courses/{course:slug}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

    // فصل‌های دوره (سرفصل‌ها)
    Route::post('/courses/{course:slug}/chapters', [CourseController::class, 'storeChapter'])->name('admin.courses.chapters.store');
    Route::put('/courses/{course:slug}/chapters', [CourseController::class, 'updateChapter'])->name('admin.courses.chapters.update');
    Route::delete('/courses/{course:slug}/chapters', [CourseController::class, 'destroyChapter'])->name('admin.courses.chapters.destroy');
    Route::post('/courses/{course:slug}/chapters/reorder', [CourseController::class, 'reorderChapters'])->name('admin.courses.chapters.reorder');

    // فایل‌های دوره
    Route::get('/courses/{course:slug}/files', [CourseController::class, 'files'])->name('admin.courses.files');
    Route::post('/courses/{course:slug}/files', [CourseController::class, 'storeFile'])->name('admin.courses.files.store');
    Route::post('/courses/{course:slug}/files/reorder', [CourseController::class, 'reorderFiles'])->name('admin.courses.files.reorder');
    Route::put('/courses/{course:slug}/files', [CourseController::class, 'updateFile'])->name('admin.courses.files.update');
    Route::delete('/courses/{course:slug}/files', [CourseController::class, 'destroyFile'])->name('admin.courses.files.destroy');

    // درخواست‌های دسترسی
    Route::get('/requests', [AccessRequestController::class, 'index'])->name('admin.requests.index');
    Route::get('/requests/{accessRequest}/receipt', [AttachmentController::class, 'receipt'])->name('admin.requests.receipt');
    Route::post('/requests/{accessRequest}/approve', [AccessRequestController::class, 'approve'])->name('admin.requests.approve');
    Route::post('/requests/{accessRequest}/reject', [AccessRequestController::class, 'reject'])->name('admin.requests.reject');

    // مجوزهای دانلود
    Route::get('/permissions', [PermissionController::class, 'index'])->name('admin.permissions.index');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('admin.permissions.store');
    Route::post('/permissions/{permission}/extend', [PermissionController::class, 'extend'])->name('admin.permissions.extend');
    Route::post('/permissions/{permission}/reset', [PermissionController::class, 'reset'])->name('admin.permissions.reset');
    Route::post('/permissions/{permission}/revoke', [PermissionController::class, 'revoke'])->name('admin.permissions.revoke');
    Route::post('/permissions/{permission}/activate', [PermissionController::class, 'activate'])->name('admin.permissions.activate');

    // تیکت‌ها
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('admin.tickets.index');
    Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('admin.tickets.show');
    Route::post('/tickets/{ticket}/reply', [AdminTicketController::class, 'reply'])->name('admin.tickets.reply');
    Route::post('/tickets/{ticket}/status', [AdminTicketController::class, 'status'])->name('admin.tickets.status');

    // بلاگ
    Route::get('/blog', [BlogPostController::class, 'index'])->name('admin.blog.index');
    Route::get('/blog/create', [BlogPostController::class, 'create'])->name('admin.blog.create');
    Route::post('/blog', [BlogPostController::class, 'store'])->name('admin.blog.store');
    Route::get('/blog/{post:slug}/edit', [BlogPostController::class, 'edit'])->name('admin.blog.edit');
    Route::put('/blog/{post:slug}', [BlogPostController::class, 'update'])->name('admin.blog.update');
    Route::post('/blog/{post:slug}/toggle', [BlogPostController::class, 'toggleStatus'])->name('admin.blog.toggle');
    Route::delete('/blog/{post:slug}', [BlogPostController::class, 'destroy'])->name('admin.blog.destroy');

    // نظرات دوره‌ها
    Route::get('/comments', [CommentController::class, 'index'])->name('admin.comments.index');
    Route::post('/comments/approve', [CommentController::class, 'approve'])->name('admin.comments.approve');
    Route::post('/comments/reject', [CommentController::class, 'reject'])->name('admin.comments.reject');
    Route::post('/comments/reply', [CommentController::class, 'reply'])->name('admin.comments.reply');
    Route::delete('/comments', [CommentController::class, 'destroy'])->name('admin.comments.destroy');

    // رسانه (مدیریت فایل‌ها و تصاویر)
    Route::get('/media', [MediaController::class, 'index'])->name('admin.media.index');
    Route::post('/media', [MediaController::class, 'store'])->name('admin.media.store');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('admin.media.upload');
    Route::get('/media/list', [MediaController::class, 'list'])->name('admin.media.list');
    Route::delete('/media', [MediaController::class, 'destroy'])->name('admin.media.destroy');

    // تنظیمات
    Route::get('/settings', [SettingsController::class, 'edit'])->name('admin.settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('admin.settings.update');

    // لاگ دانلودها
    Route::get('/downloads', [DownloadLogController::class, 'index'])->name('admin.downloads.index');
});
