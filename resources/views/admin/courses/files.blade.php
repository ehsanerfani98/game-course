@extends('layouts.panel')

@section('title', 'فایل‌های دوره')
@section('panel_title', 'فایل‌های: '.$course->title)

@section('content')
    <a href="{{ route('admin.courses.edit', $course) }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-primary-500 dark:text-slate-400">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
        بازگشت به دوره
    </a>

    <!-- افزودن فایل -->
    <div class="card mb-6 p-6">
        <h3 class="mb-5 font-bold">افزودن فایل جدید</h3>
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.courses.files.store', $course) }}">
            @csrf
            <div class="grid gap-4 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label class="label-base">عنوان فایل *</label>
                    <input type="text" name="title" required maxlength="200" class="input-base" placeholder="مثلاً قسمت ۱ - آشنایی با محیط Unity">
                </div>

                <div>
                    <label class="label-base">نوع فایل *</label>
                    <select name="type" class="input-base">
                        @foreach(\App\Enums\FileType::cases() as $type)
                            <option value="{{ $type->value }}">{{ $type->label() }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label-base">منبع فایل *</label>
                    <div class="flex gap-3 pt-1">
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="source" value="local" data-source-toggle checked class="h-4 w-4 text-primary-600 focus:ring-primary-400">
                            فایل روی سرور
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <input type="radio" name="source" value="external" data-source-toggle class="h-4 w-4 text-primary-600 focus:ring-primary-400">
                            لینک خارجی
                        </label>
                    </div>
                </div>

                <div data-source-pane="local">
                    <label class="label-base">فایل *</label>
                    <input type="file" name="file" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                    <p class="mt-1 text-xs text-slate-400">فایل در مسیر خصوصی ذخیره می‌شود و فقط با لینک امضاشده قابل دانلود است.</p>
                    @error('file')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div data-source-pane="external" class="hidden">
                    <label class="label-base">لینک خارجی *</label>
                    <input type="url" name="external_url" dir="ltr" class="input-base" placeholder="https://cdn.example.com/file.zip">
                    @error('external_url')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="label-base">ترتیب</label>
                    <input type="number" name="sort" min="0" class="input-base" value="{{ $course->files->max('sort') + 1 }}">
                </div>

                <div class="md:col-span-2">
                    <label class="label-base">توضیح</label>
                    <textarea name="description" rows="2" class="input-base" placeholder="توضیح کوتاه درباره فایل..."></textarea>
                </div>
            </div>
            <div class="mt-5">
                <button type="submit" class="btn-primary">افزودن فایل</button>
            </div>
        </form>
    </div>

    <!-- لیست فایل‌ها -->
    <div class="card overflow-hidden">
        <div class="p-5">
            <h3 class="font-bold">فایل‌های دوره ({{ fa($course->files->count()) }})</h3>
        </div>
        @if($course->files->isEmpty())
            <div class="border-t border-slate-100 p-8 text-center text-sm text-slate-400 dark:border-white/5">فایلی برای این دوره ثبت نشده است.</div>
        @else
            <ul class="divide-y divide-slate-100 dark:divide-white/5">
                @foreach($course->files as $file)
                    <li class="px-5 py-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500 dark:text-primary-300">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-semibold">{{ $file->title }}</div>
                                <div class="mt-0.5 flex flex-wrap gap-x-2 text-xs text-slate-400">
                                    <span>{{ $file->type->label() }}</span>
                                    <span>•</span>
                                    <span>{{ $file->source->label() }}</span>
                                    @if($file->size_bytes)<span>•</span><span>{{ human_size($file->size_bytes) }}</span>@endif
                                    <span>•</span><span>{{ fa($file->downloads_count) }} دانلود</span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="button" data-modal-open="edit-file-{{ $file->id }}" class="btn-ghost !px-3 !py-1.5 text-xs">ویرایش</button>
                                <form method="POST" action="{{ route('admin.courses.files.destroy', $course) }}" data-confirm="فایل «{{ $file->title }}» حذف شود؟">
                                    @csrf
                                    <input type="hidden" name="file_id" value="{{ $file->id }}">
                                    <button type="submit" class="btn-danger">حذف</button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    @if($course->files->isNotEmpty())
        @foreach($course->files as $file)
            <!-- مودال ویرایش فایل -->
            <div id="edit-file-{{ $file->id }}" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
                <div class="card relative w-full max-w-md p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="font-bold">ویرایش فایل</h3>
                        <button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('admin.courses.files.update', $course) }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="file_id" value="{{ $file->id }}">
                        <div class="space-y-3">
                            <div>
                                <label class="label-base">عنوان</label>
                                <input type="text" name="title" required class="input-base" value="{{ $file->title }}">
                            </div>
                            <div>
                                <label class="label-base">نوع</label>
                                <select name="type" class="input-base">
                                    @foreach(\App\Enums\FileType::cases() as $type)
                                        <option value="{{ $type->value }}" {{ $file->type->value === $type->value ? 'selected' : '' }}>{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label-base">ترتیب</label>
                                <input type="number" name="sort" min="0" class="input-base" value="{{ $file->sort }}">
                            </div>
                            <div>
                                <label class="label-base">توضیح</label>
                                <textarea name="description" rows="2" class="input-base">{{ $file->description }}</textarea>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn-primary w-full">ذخیره</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
