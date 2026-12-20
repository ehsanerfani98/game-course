@extends('layouts.panel')

@section('title', 'پروفایل')
@section('panel_title', 'پروفایل')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h3 class="mb-5 font-bold">اطلاعات حساب</h3>
            <form method="POST" action="{{ route('panel.profile.update') }}">
                @csrf
                @method('PUT')
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label-base">شماره موبایل</label>
                        <input type="text" value="{{ pretty_mobile(auth()->user()->mobile) }}" disabled class="input-base bg-slate-100 text-slate-400 dark:bg-white/5">
                        <p class="mt-1 text-xs text-slate-400">شماره موبایل قابل تغییر نیست.</p>
                    </div>
                    <div>
                        <label class="label-base">نام و نام خانوادگی</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="input-base" placeholder="نام شما (اختیاری)">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label-base">ایمیل</label>
                        <input type="email" name="email" dir="ltr" value="{{ old('email', auth()->user()->email) }}" class="input-base" placeholder="example@mail.com">
                        @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-5">
                    <button type="submit" class="btn-primary">ذخیره تغییرات</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h3 class="mb-5 font-bold">مشخصات حساب</h3>
            <div class="space-y-4 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 dark:text-slate-400">نقش</span>
                    @if(auth()->user()->isAdmin())
                        @include('components.badge', ['color' => 'violet', 'slot' => 'مدیر'])
                    @else
                        @include('components.badge', ['color' => 'slate', 'slot' => 'کاربر'])
                    @endif
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 dark:text-slate-400">تاریخ عضویت</span>
                    <span class="font-semibold">{{ fa_date(auth()->user()->created_at) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 dark:text-slate-400">آخرین ورود</span>
                    <span class="font-semibold">{{ auth()->user()->last_login_at ? fa_datetime(auth()->user()->last_login_at) : '—' }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
