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
                <textarea name="body" rows="14" data-editor data-editor-upload="{{ route('admin.media.upload') }}" data-editor-media="{{ route('admin.media.list') }}" class="input-base" placeholder="متن کامل مقاله...">{{ old('body', $post->body ?? '') }}</textarea>
                <p class="mt-1 text-xs text-slate-400">ادیتور متن فعال است؛ تصویر را می‌توانید از رسانه‌ها انتخاب کنید، درگ کنید یا با دستگیره‌های کنار تصویر اندازه‌اش را تغییر دهید.</p>
                @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-6 flex gap-3">
            <button type="submit" class="btn-primary">{{ isset($post) && $post->exists ? 'ذخیره تغییرات' : 'ایجاد مقاله' }}</button>
            <a href="{{ route('admin.blog.index') }}" class="btn-ghost">بازگشت</a>
        </div>
    </form>
</div>
