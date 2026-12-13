<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * مدیریت رسانه (شبیه بخش رسانه وردپرس)
 * همه فایل‌ها در public/uploads/media ذخیره می‌شوند و هنگام حذف، فایل فیزیکی هم از هاست پاک می‌شود.
 */
class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $type = (string) $request->query('type', 'all');

        $media = Media::query()
            ->when($q !== '', fn ($query) => $query->where('original_name', 'like', "%{$q}%"))
            ->when($type === 'image', fn ($query) => $query->where('mime', 'like', 'image/%'))
            ->when($type === 'file', fn ($query) => $query->where('mime', 'not like', 'image/%'))
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.media.index', compact('media', 'q', 'type'));
    }

    /** آپلود چندتایی از صفحه رسانه */
    public function store(Request $request): RedirectResponse
    {
        $saved = $this->handleUploads($request, imagesOnly: false);

        return back()->with('status', 'فایل‌ها به رسانه اضافه شدند.');
    }

    /** آپلود از داخل ادیتور متن (خروجی JSON برای درج خودکار تصویر) */
    public function upload(Request $request): JsonResponse
    {
        $saved = $this->handleUploads($request, imagesOnly: true);

        $first = $saved->first();

        if (! $first) {
            throw ValidationException::withMessages(['file' => 'فایلی برای آپلود انتخاب نشده است.']);
        }

        return response()->json([
            'url' => asset('uploads/'.$first->path),
            'message' => 'تصویر با موفقیت آپلود شد.',
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate(['media_id' => ['required', 'exists:media,id']]);

        $item = Media::findOrFail($data['media_id']);

        // حذف فایل فیزیکی از هاست تا فضای هاست اشغال نماند
        Storage::disk('public')->delete($item->path);

        $item->delete();

        return back()->with('status', 'فایل از رسانه و هاست حذف شد.');
    }

    /**
     * اعتبارسنجی و ذخیره فایل‌های آپلودشده + ثبت در جدول رسانه
     */
    private function handleUploads(Request $request, bool $imagesOnly = false): Collection
    {
        $rules = $imagesOnly
            ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:10240']
            : ['nullable', 'file', 'max:10240'];

        $messages = [
            'file.image' => 'فایل انتخاب‌شده تصویر نیست.',
            'file.mimes' => 'فرمت تصویر باید JPG، PNG، GIF یا WebP باشد.',
            'file.max' => 'حجم هر فایل حداکثر ۱۰ مگابایت است.',
        ];

        // هم آپلود تکی (ادیتور) و هم گروهی (رسانه) پشتیبانی می‌شود
        $isMulti = is_array($request->file('file'));

        $request->validate(
            $isMulti ? ['file.*' => $rules] : ['file' => $rules],
            $messages
        );

        $files = $isMulti ? $request->file('file') : [$request->file('file')];
        $files = array_filter($files, fn ($f) => $f instanceof \Illuminate\Http\UploadedFile);

        if ($files === []) {
            throw ValidationException::withMessages(['file' => 'فایلی برای آپلود انتخاب نشده است.']);
        }

        $saved = collect();

        foreach ($files as $file) {
            $path = $file->store('media/'.now()->format('Y-m'), 'public');

            $width = null;
            $height = null;
            $mime = $file->getMimeType() ?: null;

            if ($mime && str_starts_with($mime, 'image/') && $info = @getimagesize($file->getRealPath())) {
                [$width, $height] = $info;
            }

            $saved->push(Media::create([
                'uploaded_by' => $request->user()->id,
                'path' => $path,
                'original_name' => mb_substr((string) $file->getClientOriginalName(), 0, 190),
                'mime' => $mime,
                'size_bytes' => (int) $file->getSize(),
                'width' => $width,
                'height' => $height,
            ]));
        }

        return $saved;
    }
}
