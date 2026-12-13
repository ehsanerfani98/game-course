@extends('layouts.public')

@section('title', 'ورود / ثبت‌نام')

@section('content')
    <section class="relative flex min-h-[80vh] items-center justify-center overflow-hidden px-4 py-16">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-10 right-1/3 h-64 w-64 rounded-full bg-primary-500/25 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/4 h-64 w-64 rounded-full bg-accent-500/20 blur-3xl"></div>

        <div class="card relative w-full max-w-md p-8 neon-glow">
            <div class="mb-8 text-center">
                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-bl from-primary-600 to-accent-500 text-white neon-glow-sm">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-8.7 13a8 8 0 0 1 15.4 0"/></svg>
                </span>
                <h1 class="text-xl font-bold">ورود یا ثبت‌نام</h1>
                <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
                    با شماره موبایل وارد شوید؛ کد تایید پیامکی برای شما ارسال می‌شود و حساب در اولین ورود به‌صورت خودکار ساخته می‌شود.
                </p>
            </div>

            <form method="POST" action="{{ route('auth.otp.request') }}">
                @csrf
                <div class="mb-4">
                    <label class="label-base" for="mobile">شماره موبایل</label>
                    <input id="mobile" type="tel" name="mobile" dir="ltr" required autofocus
                           value="{{ old('mobile') }}"
                           class="input-base text-center font-semibold tracking-widest"
                           placeholder="09xxxxxxxxx">
                    @error('mobile')<p class="mt-1.5 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    دریافت کد تایید
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                </button>
            </form>

            <p class="mt-6 text-center text-xs leading-6 text-slate-400">
                با ورود، <span class="font-semibold text-slate-500 dark:text-slate-300">قوانین سایت</span> را می‌پذیرید.
            </p>
        </div>
    </section>
@endsection
