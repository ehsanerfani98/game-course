<div class="card p-6">
    <h3 class="mb-5 font-bold">{{ isset($course) && $course->exists ? 'ویرایش دوره' : 'دوره جدید' }}</h3>
    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($course) && $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
        @csrf
        @if(isset($course) && $course->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="label-base">عنوان دوره *</label>
                <input type="text" name="title" required maxlength="200" class="input-base" value="{{ old('title', $course->title ?? '') }}">
                @error('title')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="label-base">اسلاگ (آدرس - انگلیسی)</label>
                <input type="text" name="slug" dir="ltr" class="input-base" value="{{ old('slug', $course->slug ?? '') }}" placeholder="unity-2d-course">
                <p class="mt-1 text-xs text-slate-400">خالی بگذارید تا خودکار ساخته شود.</p>
                @error('slug')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="label-base">قیمت (تومان) *</label>
                <input type="number" name="price" required min="0" max="999999999" class="input-base" value="{{ old('price', $course->price ?? 0) }}">
                <p class="mt-1 text-xs text-slate-400">صفر = رایگان</p>
            </div>

            <div>
                <label class="label-base">درصد تخفیف</label>
                <div class="relative">
                    <input type="number" name="discount_percent" min="0" max="100" class="input-base pl-9" value="{{ old('discount_percent', $course->discount_percent ?? 0) }}" placeholder="0">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                </div>
                <p class="mt-1 text-xs text-slate-400">اگر عدد وارد کنید، سایت قیمت اصلی را خط‌خورده و قیمت با تخفیف را نمایش می‌دهد.</p>
            </div>

            <div>
                <label class="label-base">سطح *</label>
                <select name="level" class="input-base">
                    @foreach(\App\Enums\CourseLevel::cases() as $level)
                        <option value="{{ $level->value }}" {{ old('level', $course->level->value ?? 'beginner') === $level->value ? 'selected' : '' }}>{{ $level->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-base">وضعیت *</label>
                <select name="status" class="input-base">
                    @foreach(\App\Enums\CourseStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ old('status', $course->status->value ?? 'draft') === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-base">ترتیب نمایش</label>
                <input type="number" name="sort" min="0" class="input-base" value="{{ old('sort', $course->sort ?? 0) }}">
            </div>

            <div>
                <label class="label-base">کاور دوره</label>
                @include('partials.media-field', ['name' => 'cover_path', 'value' => old('cover_path', $course->cover_path ?? '')])
                @error('cover_path')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="label-base">زیرعنوان</label>
                <input type="text" name="subtitle" maxlength="300" class="input-base" value="{{ old('subtitle', $course->subtitle ?? '') }}">
            </div>

            <div class="md:col-span-2">
                <label class="label-base">توضیحات کامل</label>
                <textarea name="description" rows="10" data-editor data-editor-upload="{{ route('admin.media.upload', [], false) }}" data-editor-media="{{ route('admin.media.list', [], false) }}" class="input-base" placeholder="شرح دوره، سرفصل‌ها، پیش‌نیازها...">{{ old('description', \App\Support\HtmlSanitizer::clean($course->description ?? '')) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">ادیتور متن فعال است؛ تصویر را می‌توانید از رسانه‌ها انتخاب کنید یا مستقیم آپلود کنید (آپلودها در بخش رسانه ثبت می‌شوند).</p>
                @error('description')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <!-- تنظیمات سئو اختصاصی دوره -->
            <div class="md:col-span-2 rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 dark:border-white/10 dark:bg-white/5">
                <h4 class="mb-1 text-sm font-bold">تنظیمات سئو (اختیاری)</h4>
                <p class="mb-4 text-xs text-slate-400">در صورت خالی گذاشتن هر فیلد، به‌صورت هوشمند از عنوان، زیرعنوان و توضیحات دوره تولید می‌شود.</p>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="label-base">عنوان سئو (SEO Title)</label>
                        <input type="text" name="seo_title" maxlength="160" class="input-base" value="{{ old('seo_title', $course->seo?->title ?? '') }}" placeholder="حداکثر ۶۰ کاراکتر پیشنهادی">
                        @error('seo_title')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-base">دستور ربات‌ها (Robots)</label>
                        @php($currentRobots = old('seo_robots', $course->seo?->robots ?? ''))
                        <select name="seo_robots" class="input-base" dir="ltr">
                            <option value="">پیش‌فرض سایت (index, follow)</option>
                            <option value="index, follow" {{ $currentRobots === 'index, follow' ? 'selected' : '' }}>index, follow</option>
                            <option value="noindex, nofollow" {{ $currentRobots === 'noindex, nofollow' ? 'selected' : '' }}>noindex, nofollow</option>
                            <option value="noindex, follow" {{ $currentRobots === 'noindex, follow' ? 'selected' : '' }}>noindex, follow</option>
                            <option value="index, nofollow" {{ $currentRobots === 'index, nofollow' ? 'selected' : '' }}>index, nofollow</option>
                        </select>
                        @error('seo_robots')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="label-base">توضیحات متا (Meta Description)</label>
                        <textarea name="seo_description" rows="2" maxlength="320" class="input-base" placeholder="توضیح کوتاه و جذاب برای نمایش در نتایج گوگل (حداکثر ۱۶۰ کاراکتر پیشنهادی)">{{ old('seo_description', $course->seo?->description ?? '') }}</textarea>
                        @error('seo_description')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="label-base">آدرس کانونیکال (Canonical URL)</label>
                        <input type="url" name="seo_canonical_url" dir="ltr" maxlength="500" class="input-base" value="{{ old('seo_canonical_url', $course->seo?->canonical_url ?? '') }}" placeholder="https://example.com/courses/...">
                        @error('seo_canonical_url')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-primary">{{ isset($course) && $course->exists ? 'ذخیره تغییرات' : 'ایجاد دوره' }}</button>
            @if(isset($course) && $course->exists)
                <a href="{{ route('admin.courses.files', $course) }}" class="btn-ghost">مدیریت فایل‌ها</a>
            @endif
            <a href="{{ route('admin.courses.index') }}" class="btn-ghost">بازگشت</a>
        </div>
    </form>
</div>
