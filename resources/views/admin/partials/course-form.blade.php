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
                @if(isset($course) && $course->exists && $course->cover_path)
                    <div class="mb-2 flex items-center gap-3">
                        <img data-cover-img src="{{ asset('uploads/'.$course->cover_path) }}" alt="کاور فعلی" class="h-16 w-28 rounded-lg border border-slate-200 object-cover dark:border-white/10">
                        <span class="text-xs text-slate-400">برای تغییر، فایل جدید انتخاب کنید</span>
                    </div>
                @endif
                <input type="file" name="cover" accept="image/*" data-cover-preview class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                @error('cover')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="label-base">زیرعنوان</label>
                <input type="text" name="subtitle" maxlength="300" class="input-base" value="{{ old('subtitle', $course->subtitle ?? '') }}">
            </div>

            <div class="md:col-span-2">
                <label class="label-base">توضیحات کامل</label>
                <textarea name="description" rows="10" data-editor data-editor-upload="{{ route('admin.media.upload') }}" data-editor-media="{{ route('admin.media.list') }}" class="input-base" placeholder="شرح دوره، سرفصل‌ها، پیش‌نیازها...">{{ old('description', $course->description ?? '') }}</textarea>
                <p class="mt-1 text-xs text-slate-400">ادیتور متن فعال است؛ تصویر را می‌توانید از رسانه‌ها انتخاب کنید یا مستقیم آپلود کنید (آپلودها در بخش رسانه ثبت می‌شوند).</p>
                @error('description')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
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
