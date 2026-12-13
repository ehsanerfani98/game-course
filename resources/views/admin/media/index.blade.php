@extends('layouts.panel')

@section('title', 'رسانه')
@section('panel_title', 'رسانه (مدیریت فایل‌ها و تصاویر)')

@section('content')
    <!-- آپلود -->
    <div class="card mb-6 p-6">
        <h3 class="mb-1 font-bold">بارگذاری در رسانه</h3>
        <p class="mb-4 text-xs leading-6 text-slate-400">فایل‌ها در public/uploads/media ذخیره می‌شوند و با حذف از این بخش، فایل فیزیکی هم از هاست پاک می‌شود تا فضا اشغال نماند. تصاویر آپلودشده از داخل ادیتور متن هم اینجا قابل مدیریت هستند.</p>
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.media.store') }}">
            @csrf
            <div class="flex flex-wrap items-end gap-3">
                <div class="min-w-64 flex-1">
                    <label class="label-base">انتخاب فایل یا تصویر (می‌توانید چند فایل همزمان انتخاب کنید)</label>
                    <input type="file" name="file[]" multiple required class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                    @error('file')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-400">حجم هر فایل حداکثر ۱۰ مگابایت</p>
                </div>
                <button type="submit" class="btn-primary">بارگذاری</button>
            </div>
        </form>
    </div>

    <!-- فیلترها -->
    <div class="card mb-6 flex flex-wrap items-center gap-3 p-4">
        <a href="{{ route('admin.media.index', ['type' => 'all']) }}" class="btn-ghost !py-2 text-xs {{ $type === 'all' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">همه</a>
        <a href="{{ route('admin.media.index', ['type' => 'image']) }}" class="btn-ghost !py-2 text-xs {{ $type === 'image' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">تصاویر</a>
        <a href="{{ route('admin.media.index', ['type' => 'file']) }}" class="btn-ghost !py-2 text-xs {{ $type === 'file' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">فایل‌ها</a>
        <form method="GET" action="{{ route('admin.media.index') }}" class="mr-auto flex items-center gap-2">
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="text" name="q" value="{{ $q }}" class="input-base !w-56 !py-2 text-xs" placeholder="جستجو بر اساس نام فایل...">
            <button type="submit" class="btn-ghost !py-2 text-xs">جستجو</button>
        </form>
    </div>

    <!-- شبکه رسانه -->
    <div class="card p-5">
        @if($media->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">هنوز فایلی در رسانه بارگذاری نشده است.</div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
                @foreach($media as $item)
                    @php($url = asset('uploads/'.$item->path))
                    <div class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 dark:border-white/10 dark:bg-white/5">
                        <div class="flex h-28 items-center justify-center overflow-hidden">
                            @if($item->isImage())
                                <img src="{{ $url }}" alt="{{ $item->original_name }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <div class="text-center text-slate-400">
                                    <svg class="mx-auto h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/></svg>
                                    <div class="mt-1 px-2 text-[10px]" dir="ltr">{{ $item->mime ?: 'file' }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="p-2.5">
                            <div class="truncate text-[11px] font-semibold" title="{{ $item->original_name }}">{{ $item->original_name }}</div>
                            <div class="mt-0.5 text-[10px] text-slate-400">{{ human_size($item->size_bytes) }}</div>
                            <div class="mt-2 flex gap-1.5">
                                <button type="button" data-copy="{{ $url }}" class="btn-ghost flex-1 !px-2 !py-1 text-[10px]">کپی لینک</button>
                                @if($item->isImage())
                                    <a href="{{ $url }}" target="_blank" rel="noopener" class="btn-ghost !px-2 !py-1 text-[10px]">مشاهده</a>
                                @endif
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.media.destroy') }}" class="absolute left-2 top-2" data-confirm="فایل «{{ $item->original_name }}» از رسانه و هاست حذف شود؟">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="media_id" value="{{ $item->id }}">
                            <button type="submit" class="flex h-7 w-7 items-center justify-center rounded-lg border border-rose-500/40 bg-white/90 text-rose-500 shadow-sm transition hover:bg-rose-500 hover:text-white dark:bg-night-soft/90" title="حذف فایل">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
            <div class="mt-5">
                @include('partials.pager', ['paginator' => $media])
            </div>
        @endif
    </div>
@endsection
