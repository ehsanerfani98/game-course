@extends('layouts.public')

@section('title', 'کد تایید')

@section('content')
    <section class="relative flex min-h-[80vh] items-center justify-center overflow-hidden px-4 py-16">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-10 left-1/3 h-64 w-64 rounded-full bg-primary-500/25 blur-3xl"></div>

        <div class="card relative w-full max-w-md p-8 neon-glow">
            <div class="mb-6 text-center">
                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-accent-500/15 text-accent-500 dark:text-accent-300">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>
                </span>
                <h1 class="text-xl font-bold">کد تایید را وارد کنید</h1>
                <p class="mt-2 text-sm leading-7 text-slate-500 dark:text-slate-400">
                    کد ۶ رقمی به شماره <span class="font-bold text-slate-700 dark:text-slate-200">{{ pretty_mobile($mobile) }}</span> پیامک شد.
                </p>
                <a href="{{ route('auth.login') }}" class="mt-2 inline-block text-xs text-primary-500 hover:underline">تغییر شماره</a>
            </div>

            @if(session('dev_code'))
                <div class="mb-5 rounded-xl border border-amber-500/40 bg-amber-500/10 p-3 text-center text-sm">
                    <span class="font-semibold text-amber-600 dark:text-amber-300">حالت دمو (پیامک غیرفعال):</span>
                    <span dir="ltr" class="mr-2 font-bold tracking-widest text-slate-700 dark:text-slate-200">{{ session('dev_code') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('auth.otp.verify') }}">
                @csrf
                <input type="hidden" name="code" id="otp-code-input">
                <div dir="ltr" class="mb-4 flex justify-center gap-2">
                    @for($i = 0; $i < 6; $i++)
                        <input type="tel" maxlength="1" inputmode="numeric" autocomplete="one-time-code"
                               class="otp-box h-13 w-11 rounded-xl border border-slate-300/80 bg-white text-center text-xl font-bold text-slate-800 transition focus:border-primary-400 focus:outline-none focus:ring-2 focus:ring-primary-400/30 dark:border-white/15 dark:bg-white/5 dark:text-slate-100"
                               @if($i === 0) autofocus @endif>
                    @endfor
                </div>
                @error('code')<p class="mb-3 text-center text-xs text-rose-500">{{ $message }}</p>@enderror

                <button type="submit" class="btn-primary w-full py-3">ورود به حساب</button>
            </form>

            <div class="mt-5 text-center">
                @if(!session('dev_code'))
                    <div data-countdown-wrap class="text-xs text-slate-400">
                        ارسال مجدد کد تا <span data-countdown="{{ $resendSeconds }}" class="font-bold text-slate-600 dark:text-slate-300" dir="ltr"></span>
                    </div>
                @endif
                <form method="POST" action="{{ route('auth.otp.resend') }}" class="mt-3">
                    @csrf
                    <button type="submit" data-resend-btn class="text-xs font-semibold text-primary-500 hover:underline">
                        ارسال مجدد کد
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
