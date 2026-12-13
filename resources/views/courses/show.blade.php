@extends('layouts.public')

@section('title', $course->title)

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-16 right-1/3 h-56 w-56 rounded-full bg-primary-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 py-12">
            <div class="mb-6 flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="transition hover:text-primary-500">خانه</a>
                <span>/</span>
                <a href="{{ route('courses.index') }}" class="transition hover:text-primary-500">دوره‌ها</a>
                <span>/</span>
                <span class="text-slate-600 dark:text-slate-300">{{ $course->title }}</span>
            </div>

            <div class="flex flex-col gap-8 lg:flex-row">
                <div class="min-w-0 flex-1">
                    <div class="mb-4 flex flex-wrap items-center gap-2">
                        @include('components.badge', ['color' => 'violet', 'slot' => $course->level->label()])
                        <span class="text-xs text-slate-400">{{ fa($course->files_count) }} فایل آموزشی</span>
                    </div>
                    <h1 class="text-3xl font-bold leading-snug md:text-4xl">{{ $course->title }}</h1>
                    @if($course->subtitle)
                        <p class="mt-3 max-w-2xl text-base leading-8 text-slate-500 dark:text-slate-400">{{ $course->subtitle }}</p>
                    @endif
                </div>

                @if($course->cover_path)
                    <div class="w-full max-w-xs lg:w-72">
                        <img src="{{ asset('storage/'.$course->cover_path) }}" alt="{{ $course->title }}" class="w-full rounded-2xl border border-slate-200 object-cover shadow-lg dark:border-white/10">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-10">
        <div class="grid gap-8 lg:grid-cols-3">
            <!-- توضیحات و فایل‌ها -->
            <div class="min-w-0 space-y-6 lg:col-span-2">
                <div class="card p-6">
                    <h2 class="mb-4 text-lg font-bold">درباره این دوره</h2>
                    <div class="whitespace-pre-line text-sm leading-8 text-slate-600 dark:text-slate-300">{{ $course->description ?: 'توضیحاتی برای این دوره ثبت نشده است.' }}</div>
                </div>

                <div class="card p-6">
                    <h2 class="mb-4 text-lg font-bold">فایل‌های دوره</h2>
                    @if($course->files->isEmpty())
                        <p class="text-sm text-slate-400">فایلی برای این دوره ثبت نشده است.</p>
                    @else
                        <ul class="divide-y divide-slate-100 dark:divide-white/5">
                            @foreach($course->files as $file)
                                <li class="flex items-center gap-3 py-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $file->type->value === 'video' ? 'bg-accent-500/10 text-accent-500 dark:text-accent-300' : ($file->type->value === 'source' ? 'bg-primary-500/10 text-primary-500 dark:text-primary-300' : 'bg-slate-500/10 text-slate-500 dark:text-slate-300') }}">
                                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                            @if($file->type->value === 'video')
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.6V8.4L15.5 12 12 15.6Z"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/>
                                            @endif
                                        </svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-sm font-semibold">{{ $file->title }}</div>
                                        <div class="mt-0.5 text-xs text-slate-400">{{ $file->type->label() }} @if($file->size_bytes) • {{ human_size($file->size_bytes) }} @endif</div>
                                    </div>
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-500/10 text-slate-400" title="نیازمند دسترسی">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-7-9h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm3 1V5a4 4 0 1 1 8 0v2"/></svg>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <!-- کارت خرید -->
            <div>
                <div class="card sticky top-24 p-6">
                    <div class="text-center">
                        <div class="text-sm text-slate-500 dark:text-slate-400">قیمت دوره</div>
                        <div class="mt-1 text-3xl font-bold text-primary-600 dark:text-primary-300">{{ money($course->price) }}</div>
                    </div>

                    <div class="my-5 border-t border-dashed border-slate-200 dark:border-white/10"></div>

                    @if($permission && $permission->isUsable())
                        <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-3 text-center text-xs font-semibold text-emerald-600 dark:text-emerald-300">
                            شما به این دوره دسترسی دارید
                        </div>
                        <a href="{{ route('panel.courses.show', $course) }}" class="btn-primary w-full">مشاهده فایل‌ها و دانلود</a>
                    @elseif($latestRequest && $latestRequest->status->value === 'pending')
                        <div class="mb-4 rounded-xl border border-amber-500/30 bg-amber-500/10 p-3 text-center text-xs font-semibold text-amber-600 dark:text-amber-300">
                            درخواست شما در انتظار بررسی است
                        </div>
                        <a href="{{ route('panel.courses.show', $course) }}" class="btn-ghost w-full">مشاهده وضعیت درخواست</a>
                    @else
                        <button data-modal-open="buy-modal" class="btn-primary w-full">
                            @guest
                                ثبت درخواست خرید
                            @endguest
                            @auth
                                خرید دوره (کارت به کارت)
                            @endauth
                        </button>
                        <p class="mt-3 text-center text-xs leading-6 text-slate-400">
                            پرداخت به‌صورت کارت به کارت است؛ پس از تأیید واریز، دسترسی دانلود فعال می‌شود.
                        </p>
                    @endif

                    <ul class="mt-5 space-y-2 text-xs text-slate-500 dark:text-slate-400">
                        <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-primary-400"></span>دسترسی دانلود همه فایل‌ها</li>
                        <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-primary-400"></span>پشتیبانی تیکتی داخل پنل</li>
                        <li class="flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-primary-400"></span>لینک دانلود امن و موقت</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('modals')
    <!-- مودال خرید کارت به کارت -->
    <div id="buy-modal" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
        <div class="card relative w-full max-w-md p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-bold">خرید دوره: {{ $course->title }}</h3>
                <button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            @guest
                <div class="rounded-xl border border-primary-500/30 bg-primary-500/10 p-4 text-center text-sm leading-7">
                    برای ثبت درخواست خرید، ابتدا با شماره موبایل وارد شوید.
                    <div class="mt-3">
                        <a href="{{ route('auth.login') }}" class="btn-primary w-full">ورود / ثبت‌نام</a>
                    </div>
                </div>
            @else
                @if($settings->card_number)
                    <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                        <div class="text-xs text-slate-500 dark:text-slate-400">شماره کارت</div>
                        <div class="mt-1 flex items-center justify-between gap-2">
                            <span dir="ltr" class="text-lg font-bold tracking-widest text-slate-800 dark:text-slate-100">{{ fa(preg_replace('/\D/', '', $settings->card_number)) }}</span>
                            <button data-copy="{{ $settings->card_number }}" class="btn-ghost !px-2.5 !py-1.5 text-xs">کپی</button>
                        </div>
                        @if($settings->card_holder)
                            <div class="mt-2 text-xs text-slate-500 dark:text-slate-400">به نام: <span class="font-semibold">{{ $settings->card_holder }}</span></div>
                        @endif
                    </div>
                    @if($settings->payment_instructions)
                        <div class="mb-4 rounded-xl bg-accent-500/10 p-3 text-xs leading-6 text-accent-700 dark:text-accent-300">{{ $settings->payment_instructions }}</div>
                    @endif

                    <form method="POST" action="{{ route('panel.courses.request', $course) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="label-base">شماره پیگیری واریز (اختیاری)</label>
                            <input type="text" name="tracking_code" dir="ltr" class="input-base" placeholder="مثلاً 123456789">
                        </div>
                        <div class="mb-4">
                            <label class="label-base">توضیح برای ادمین (اختیاری)</label>
                            <textarea name="user_note" rows="2" class="input-base" placeholder="مثلاً نام صاحب حساب واریزکننده..."></textarea>
                        </div>
                        <button type="submit" class="btn-primary w-full">ثبت درخواست فعال‌سازی</button>
                    </form>
                @else
                    <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-center text-sm text-amber-600 dark:text-amber-300">
                        اطلاعات پرداخت هنوز توسط مدیر ثبت نشده است. لطفاً از طریق تیکت با پشتیبانی در تماس باشید.
                    </div>
                @endif
            @endguest
        </div>
    </div>
@endsection
