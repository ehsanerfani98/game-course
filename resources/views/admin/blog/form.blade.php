<div class="card p-6">
    <h3 class="mb-5 font-bold">{{ isset($post) && $post->exists ? 'ویرایش مقاله' : 'مقاله جدید' }}</h3>
    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($post) && $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}">
        @csrf
        @if(isset($post) && $post->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="label-base">عنوان مقاله *</label>
                <input type="text" name="title" required maxlength="200" class="input-base" value="{{ old('title', $post->title ?? '') }}">
                @error('title')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="label-base">اسلاگ (آدرس - انگلیسی)</label>
                <input type="text" name="slug" dir="ltr" class="input-base" value="{{ old('slug', $post->slug ?? '') }}" placeholder="unity-tips">
                <p class="mt-1 text-xs text-slate-400">خالی بگذارید تا خودکار ساخته شود.</p>
                @error('slug')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="label-base">وضعیت *</label>
                <select name="status" class="input-base">
                    @foreach(\App\Enums\BlogStatus::cases() as $status)
                        <option value="{{ $status->value }}" {{ old('status', $post->status->value ?? 'draft') === $status->value ? 'selected' : '' }}>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-400">با اولین انتشار، تاریخ انتشار به‌صورت خودکار ثبت می‌شود.</p>
            </div>

            <div class="md:col-span-2">
                <label class="label-base">زیرعنوان / خلاصه کوتاه (نمایش در کارت‌ها)</label>
                <input type="text" name="subtitle" maxlength="300" class="input-base" value="{{ old('subtitle', $post->subtitle ?? '') }}">
            </div>

            <div class="md:col-span-2">
                <label class="label-base">خلاصه مقاله (اختیاری)</label>
                <textarea name="excerpt" rows="2" class="input-base" placeholder="چند خط درباره محتوای مقاله...">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
            </div>

            <div>
                <label class="label-base">کاور مقاله</label>
                @include('partials.media-field', ['name' => 'cover_path', 'value' => old('cover_path', $post->cover_path ?? '')])
                @error('cover_path')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="label-base">متن مقاله</label>
                <textarea name="body" rows="14" data-editor data-editor-upload="{{ route('admin.media.upload', [], false) }}" data-editor-media="{{ route('admin.media.list', [], false) }}" class="input-base" placeholder="متن کامل مقاله...">{{ old('body', \App\Support\HtmlSanitizer::clean($post->body ?? '')) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">ادیتور متن فعال است؛ تصویر را می‌توانید از رسانه‌ها انتخاب کنید، درگ کنید یا با دستگیره‌های کنار تصویر اندازه‌اش را تغییر دهید.</p>
                @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <!-- تنظیمات سئو اختصاصی مقاله -->
            <div class="md:col-span-2 rounded-2xl border border-slate-200/80 bg-slate-50/60 p-5 dark:border-white/10 dark:bg-white/5">
                <h4 class="mb-1 text-sm font-bold">تنظیمات سئو (اختیاری)</h4>
                <p class="mb-4 text-xs text-slate-400">در صورت خالی گذاشتن هر فیلد، به‌صورت هوشمند از عنوان، خلاصه و متن مقاله تولید می‌شود.</p>
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="label-base">عنوان سئو (SEO Title)</label>
                        <input type="text" name="seo_title" maxlength="160" class="input-base" value="{{ old('seo_title', $post->seo?->title ?? '') }}" placeholder="حداکثر ۶۰ کاراکتر پیشنهادی">
                        @error('seo_title')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-base">دستور ربات‌ها (Robots)</label>
                        @php($currentRobots = old('seo_robots', $post->seo?->robots ?? ''))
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
                        <textarea name="seo_description" rows="2" maxlength="320" class="input-base" placeholder="توضیح کوتاه برای نتایج جستجو (حداکثر ۱۶۰ کاراکتر پیشنهادی)">{{ old('seo_description', $post->seo?->description ?? '') }}</textarea>
                        @error('seo_description')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="label-base">آدرس کانونیکال (Canonical URL)</label>
                        <input type="url" name="seo_canonical_url" dir="ltr" maxlength="500" class="input-base" value="{{ old('seo_canonical_url', $post->seo?->canonical_url ?? '') }}" placeholder="https://example.com/blog/...">
                        @error('seo_canonical_url')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-primary">{{ isset($post) && $post->exists ? 'ذخیره تغییرات' : 'ایجاد مقاله' }}</button>
            <a href="{{ route('admin.blog.index') }}" class="btn-ghost">بازگشت</a>
        </div>
    </form>
</div>
