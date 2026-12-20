<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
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

        $urls = $saved->map(fn (Media $media) => asset('uploads/'.$media->path))->values()->all();

        return response()->json([
            'url' => $urls[0] ?? null,
            'files' => $urls,
            'message' => 'تصویر با موفقیت آپلود شد.',
        ]);
    }

    /** فهرست رسانه‌ها برای مدیا پیکر ادیتور (شبیه وردپرس) */
    public function list(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q'));
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 24;

        $media = Media::query()
            ->where('mime', 'like', 'image/%')
            ->when($q !== '', fn ($query) => $query->where('original_name', 'like', "%{$q}%"))
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'data' => $media->getCollection()->map(fn (Media $item) => [
                'id' => $item->id,
                'url' => asset('uploads/'.$item->path),
                'name' => $item->original_name,
                'width' => $item->width,
                'height' => $item->height,
            ])->all(),
            'current_page' => $media->currentPage(),
            'last_page' => $media->lastPage(),
            'total' => $media->total(),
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
     *
     * کلیدهای پذیرفته‌شده:
     *  - files  : ادیتور Jodit فایل‌ها را با کلید files[0]، files[1] و... می‌فرستد
     *  - file   : فرم بخش رسانه (file[]) و آپلودهای تکی
     *  - upload : کلید رایج در برخی ادیتورها
     */
    private function handleUploads(Request $request, bool $imagesOnly = false): Collection
    {
        $rules = $imagesOnly
            ? ['file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:10240']
            : ['file', 'max:10240'];

        $messages = [
            'files.*.image' => 'فایل انتخاب‌شده تصویر نیست.',
            'files.*.mimes' => 'فرمت تصویر باید JPG، PNG، GIF یا WebP باشد.',
            'files.*.max' => 'حجم هر فایل حداکثر ۱۰ مگابایت است.',
        ];

        // همه شکل‌های ممکن را به آرایه UploadedFile تبدیل می‌کنیم
        // (تک‌فایل، آرایه file[] و آرایه files[0]، files[1] ادیتور)
        $incoming = [];

        foreach (['files', 'file', 'upload'] as $key) {
            $value = $request->file($key);

            if ($value instanceof UploadedFile) {
                $incoming[] = $value;
            } elseif (is_array($value)) {
                foreach ($value as $item) {
                    if ($item instanceof UploadedFile) {
                        $incoming[] = $item;
                    }
                }
            }
        }

        $instances = array_values($incoming);

        if ($instances === []) {
            throw ValidationException::withMessages(['file' => 'فایلی برای آپلود انتخاب نشده است.']);
        }

        // فایل‌هایی که PHP آن‌ها را قبول نکرده (مثلاً بزرگ‌تر از حد مجاز سرور)
        $valid = array_values(array_filter($instances, fn (UploadedFile $f) => $f->isValid()));

        if ($valid === []) {
            throw ValidationException::withMessages(['file' => 'آپلود فایل ناموفق بود؛ حجم فایل بیش از حد مجاز سرور است.']);
        }

        Validator::make(
            ['files' => $valid],
            ['files' => ['required', 'array'], 'files.*' => $rules],
            $messages
        )->validate();

        $files = $valid;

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
