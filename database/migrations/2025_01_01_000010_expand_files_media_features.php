<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * فصل‌بندی فایل‌ها، شمارش دانلود برای هر لینک، رسانه، رسید عکس، پیوست تیکت و درصد تخفیف
 */
return new class extends Migration
{
    public function up(): void
    {
        // فصل‌های دوره (سرفصل‌ها)
        Schema::create('course_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
            $table->string('title', 200);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'sort']);
        });

        // اتصال فایل‌ها به فصل + درصد تخفیف دوره
        Schema::table('course_files', function (Blueprint $table) {
            $table->foreignId('chapter_id')
                ->nullable()
                ->after('course_id')
                ->constrained('course_chapters')
                ->nullOnDelete();
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_percent')->default(0)->after('price');
        });

        // شمارش مصرف دانلود برای هر «لینک/فایل» به تفکیک مجوز (سهمیه هر فایل جدا محاسبه می‌شود)
        Schema::create('permission_file_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained('download_permissions')->cascadeOnDelete();
            $table->foreignId('file_id')->constrained('course_files')->cascadeOnDelete();
            $table->unsignedBigInteger('used_downloads')->default(0);
            $table->timestamps();

            $table->unique(['permission_id', 'file_id']);
        });

        // رسید عکس کارت به کارت
        Schema::table('access_requests', function (Blueprint $table) {
            $table->string('receipt_path')->nullable()->after('user_note');
        });

        // پیوست تصویری تیکت‌ها
        Schema::table('ticket_messages', function (Blueprint $table) {
            $table->string('attachment_path')->nullable()->after('body');
        });

        // رسانه (مدیریت تصاویر و فایل‌های عمومی مثل وردپرس)
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('path')->unique();
            $table->string('original_name')->nullable();
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');

        Schema::table('ticket_messages', fn (Blueprint $table) => $table->dropColumn('attachment_path'));
        Schema::table('access_requests', fn (Blueprint $table) => $table->dropColumn('receipt_path'));
        Schema::dropIfExists('permission_file_usages');

        Schema::table('courses', fn (Blueprint $table) => $table->dropColumn('discount_percent'));
        Schema::table('course_files', function (Blueprint $table) {
            $table->dropConstrainedForeignId('chapter_id');
        });
        Schema::dropIfExists('course_chapters');
    }
};
