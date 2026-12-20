@extends('layouts.public')

@section('title', $course->title)
@section('seo')
    {!! seo()->for($course) !!}
@endsection

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-16 right-1/3 h-56 w-56 rounded-full bg-primary-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12">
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
                        <img src="{{ asset('uploads/'.$course->cover_path) }}" alt="{{ $course->title }}" class="w-full rounded-2xl border border-slate-200 object-fill shadow-lg dark:border-white/10">
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid gap-8 lg:grid-cols-3">
            <!-- توضیحات و فایل‌ها -->
            <div class="min-w-0 space-y-6 lg:col-span-2">
                <div class="card p-6">
                    <h2 class="mb-4 text-lg font-bold">درباره این دوره</h2>
                    @if($course->description && str_contains($course->description, '<'))
                        {{-- خروجی ادیتور متن (HTML) --}}
                        <div class="rich-text">{!! \App\Support\HtmlSanitizer::clean($course->description) !!}</div>
                    @else
                        <div class="whitespace-pre-line text-sm leading-8 text-slate-600 dark:text-slate-300">{{ $course->description ?: 'توضیحاتی برای این دوره ثبت نشده است.' }}</div>
                    @endif
                </div>

                <div class="card p-6">
                    <h2 class="mb-4 text-lg font-bold">جلسـات</h2>
                    @if($course->files->isEmpty())
                        <p class="text-sm text-slate-400">فایلی برای این دوره ثبت نشده است.</p>
                    @else
                        @php($courseFiles = $course->files)
                        @php($chapters = $course->chapters)
                        @php($withoutChapter = $courseFiles->whereNull('chapter_id'))
                        @if($chapters->isNotEmpty())
                            {{-- آکاردئون فصل‌ها: به‌صورت پیش‌فرض فقط گروه اول باز است --}}
                            @php($openGroups = 0)
                            <div data-accordion class="space-y-3">
                                @foreach($chapters as $chapter)
                                    @php($chapterFiles = $courseFiles->where('chapter_id', $chapter->id))
                                    @if($chapterFiles->isNotEmpty())
                                        @php($openGroups++)
                                        <details class="group overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/60 transition-colors open:border-primary-400/60 dark:border-white/10 dark:bg-white/5 dark:open:border-primary-500/40" @if($openGroups === 1) open @endif>
                                            <summary class="flex cursor-pointer select-none list-none items-center gap-3 px-4 py-3.5 [&::-webkit-details-marker]:hidden">
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-primary-500/10 text-[11px] font-bold text-primary-600 dark:text-primary-300">{{ $loop->iteration }}</span>
                                                <span class="min-w-0 flex-1 truncate text-sm font-bold">{{ $chapter->title }}</span>
                                                <span class="shrink-0 rounded-full bg-slate-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500 dark:text-slate-400">{{ fa($chapterFiles->count()) }} جلسه</span>
                                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-transform duration-300 group-open:rotate-180">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                                </span>
                                            </summary>
                                            <div data-accordion-body>
                                                <ul class="mx-4 mb-4 divide-y divide-slate-100 rounded-xl border border-slate-200/80 bg-white dark:divide-white/5 dark:border-white/5 dark:bg-white/[0.03]">
                                                    @foreach($chapterFiles as $file)
                                                        @include('partials.course-file-row', ['file' => $file])
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </details>
                                    @endif
                                @endforeach
                                @if($withoutChapter->isNotEmpty())
                                    <details class="group overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/60 transition-colors open:border-primary-400/60 dark:border-white/10 dark:bg-white/5 dark:open:border-primary-500/40" @if($openGroups === 0) open @endif>
                                        <summary class="flex cursor-pointer select-none list-none items-center gap-3 px-4 py-3.5 [&::-webkit-details-marker]:hidden">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-slate-500/10 text-slate-500 dark:text-slate-300">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m4.5-6.75v6.75m-10.5-6.75v6.75m-3.375-14.25h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z"/></svg>
                                            </span>
                                            <span class="min-w-0 flex-1 truncate text-sm font-bold">سایر فایل‌ها</span>
                                            <span class="shrink-0 rounded-full bg-slate-500/10 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500 dark:text-slate-400">{{ fa($withoutChapter->count()) }} جلسه</span>
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-transform duration-300 group-open:rotate-180">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                            </span>
                                        </summary>
                                        <div data-accordion-body>
                                            <ul class="mx-4 mb-4 divide-y divide-slate-100 rounded-xl border border-slate-200/80 bg-white dark:divide-white/5 dark:border-white/5 dark:bg-white/[0.03]">
                                                @foreach($withoutChapter as $file)
                                                    @include('partials.course-file-row', ['file' => $file])
                                                @endforeach
                                            </ul>
                                        </div>
                                    </details>
                                @endif
                            </div>
                        @else
                            <ul class="divide-y divide-slate-100 dark:divide-white/5">
                                @foreach($courseFiles as $file)
                                    @include('partials.course-file-row', ['file' => $file])
                                @endforeach
                            </ul>
                        @endif
                    @endif
                </div>

                <!-- نظرات دوره -->
                <div class="card p-6" id="comments">
                    <h2 class="mb-5 flex items-center gap-2 text-lg font-bold">
                        نظرات
                        <span class="rounded-full bg-primary-500/10 px-2.5 py-0.5 text-xs font-bold text-primary-600 dark:text-primary-300">{{ fa($comments->total()) }}</span>
                    </h2>

                    {{-- فرم ثبت نظر --}}
                    @auth
                        <form method="POST" action="{{ route('courses.comments.store', $course) }}" class="mb-8" id="comment-form">
                            @csrf
                            <input type="hidden" name="parent_id" value="" data-comment-parent>
                            <div data-comment-reply-indicator class="mb-2 hidden items-center justify-between rounded-xl bg-primary-500/10 px-3 py-2 text-xs font-semibold text-primary-600 dark:text-primary-300">
                                <span>در حال پاسخ به <span data-comment-reply-name></span></span>
                                <button type="button" data-comment-reply-cancel class="text-xs font-bold text-rose-500 hover:underline">لغو</button>
                            </div>
                            <textarea name="body" rows="3" required class="input-base" placeholder="نظر یا پرسش خود را درباره این دوره بنویسید...">{{ old('body') }}</textarea>
                            @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                            <div class="mt-3 flex items-center justify-between gap-3">
                                <p class="text-xs text-slate-400">پس از تأیید مدیریت، نظر شما نمایش داده می‌شود.</p>
                                <button type="submit" class="btn-primary">ثبت نظر</button>
                            </div>
                        </form>
                    @else
                        <div class="mb-8 rounded-xl border border-primary-500/30 bg-primary-500/10 p-4 text-center text-sm">
                            برای ثبت نظر باید وارد حساب خود شوید.
                            <div class="mt-3">
                                <a href="{{ route('auth.login') }}" class="btn-primary !px-5 !py-2 text-xs">ورود / ثبت‌نام</a>
                            </div>
                        </div>
                    @endauth

                    {{-- فهرست نظرات --}}
                    @if($comments->isEmpty())
                        <p class="text-sm text-slate-400">هنوز نظری ثبت نشده است؛ اولین نفر باشید!</p>
                    @else
                        <ul class="space-y-5">
                            @foreach($comments as $comment)
                                <li>
                                    @include('partials.course-comment', ['comment' => $comment])
                                </li>
                            @endforeach
                        </ul>

                        @include('partials.pager', ['paginator' => $comments])
                    @endif
                </div>
            </div>

            <!-- کارت خرید -->
            <div>
                <div class="card sticky top-24 p-6">
                    <div class="text-center">
                        <div class="text-sm text-slate-500 dark:text-slate-400">قیمت دوره</div>
                        @if($course->hasDiscount())
                            <div class="mt-1 text-3xl font-bold text-primary-600 dark:text-primary-300">{{ money($course->finalPrice()) }}</div>
                            <div class="mt-1 flex items-center justify-center gap-2">
                                <span class="text-sm text-slate-400 line-through">{{ money($course->price) }}</span>
                                <span class="rounded-lg bg-danger-500/10 px-2 py-0.5 text-xs font-bold text-danger-600 dark:text-red-400">٪{{ fa($course->discount_percent) }} تخفیف</span>
                            </div>
                        @else
                            <div class="mt-1 text-3xl font-bold text-primary-600 dark:text-primary-300">{{ money($course->price) }}</div>
                        @endif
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

                    <form method="POST" action="{{ route('panel.courses.request', $course) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="label-base">شماره پیگیری واریز (اختیاری)</label>
                            <input type="text" name="tracking_code" dir="ltr" class="input-base" placeholder="مثلاً 123456789">
                        </div>
                        <div class="mb-3">
                            <label class="label-base">تصویر رسید واریز (JPG یا PNG)</label>
                            <input type="file" name="receipt" accept="image/png,image/jpeg,image/jpg" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                            @error('receipt')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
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
