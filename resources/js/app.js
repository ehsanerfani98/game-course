import $ from 'jquery';
import Sortable from 'sortablejs';
import { Jodit } from 'jodit';
import 'jodit/es2021/jodit.min.css';

// پلاگین‌هایی که در باندل پیش‌فرض Jodit 4.22 لود نمی‌شوند (باگ plugins/index.js پکیج)
// بدون این‌ها دکمه‌های align، source، symbols و... کاملاً بی‌اثر هستند
import 'jodit/esm/plugins/justify/justify.js';
import 'jodit/esm/plugins/indent/indent.js';
import 'jodit/esm/plugins/clipboard/clipboard.js';
import 'jodit/esm/plugins/hr/hr.js';
import 'jodit/esm/plugins/symbols/symbols.js';
import 'jodit/esm/plugins/source/source.js';
// درگ دراپ داخلی تصاویر داخل ادیتور + دستگیره‌های تغییر اندازه تصویر و جدول
import 'jodit/esm/plugins/drag-and-drop-element/drag-and-drop-element.js';
import 'jodit/esm/plugins/resizer/resizer.js';

window.$ = window.jQuery = $;

const CSRF = $('meta[name="csrf-token"]').attr('content') || '';

$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': CSRF },
});

/* ==================== تم روشن / تاریک ==================== */
function resolveTheme(theme) {
    if (theme === 'dark' || theme === 'light') return theme;
    // حالت سیستم: بر اساس تنظیم سیستم‌عامل کاربر
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
}

function applyTheme(theme) {
    document.documentElement.classList.toggle('dark', resolveTheme(theme) === 'dark');
    try {
        localStorage.setItem('theme', theme);
    } catch (e) {}
}

$(document).on('click', '[data-theme-toggle]', function () {
    applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
});

// اگر تم پیش‌فرض از پنل مدیریت به حالت سیستم تغییر کرده و کاربر انتخابی ذخیره نکرده
$(window).on('load', function () {
    try {
        if (localStorage.getItem('theme') === null) {
            const def = document.documentElement.dataset.defaultTheme || 'light';
            document.documentElement.classList.toggle('dark', resolveTheme(def) === 'dark');
        }
    } catch (e) {}
});

/* ==================== پیام‌های شناور ==================== */
function showToast(type, text) {
    if (!text) return;
    const color =
        type === 'error'
            ? 'border-rose-400/50 bg-rose-500/10 text-rose-600 dark:text-rose-300'
            : 'border-emerald-400/50 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300';
    const $t = $(
        '<div class="toast fixed bottom-5 left-1/2 z-[80] max-w-[92vw] -translate-x-1/2 rounded-xl border px-5 py-3 text-sm font-medium shadow-lg backdrop-blur-md transition-all duration-300 opacity-0 translate-y-3 ' + color + '"></div>'
    ).text(text);
    $('body').append($t);
    requestAnimationFrame(() => $t.removeClass('opacity-0 translate-y-3'));
    setTimeout(() => {
        $t.addClass('opacity-0 translate-y-3');
        setTimeout(() => $t.remove(), 350);
    }, 5000);
}

$('[data-toast]').each(function () {
    showToast($(this).data('toast'), $(this).data('text'));
});

/* ==================== مودال‌ها ==================== */
function openModal(id) {
    $('#' + id).removeClass('hidden').addClass('flex');
    $('body').addClass('overflow-hidden');
}

function closeModals() {
    $('[data-modal-panel]').each(function () {
        $(this).addClass('hidden').removeClass('flex');
    });
    $('body').removeClass('overflow-hidden');
}

$(document).on('click', '[data-modal-open]', function (e) {
    e.preventDefault();
    openModal($(this).data('modal-open'));
});

$(document).on('click', '[data-modal-close]', closeModals);

$(document).on('click', '[data-modal-panel]', function (e) {
    if (e.target === this) closeModals();
});

$(document).on('keyup', function (e) {
    if (e.key === 'Escape') closeModals();
});

/* ==================== تایید عملیات ==================== */
$(document).on('submit', 'form[data-confirm]', function (e) {
    if (!window.confirm($(this).data('confirm'))) {
        e.preventDefault();
    }
});

/* ==================== کپی کلیپ‌بورد ==================== */
$(document).on('click', '[data-copy]', function () {
    const text = $(this).data('copy').toString();
    const done = () => showToast('success', 'کپی شد: ' + text);
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(done, done);
    } else {
        const ta = document.createElement('textarea');
        ta.value = text;
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        ta.remove();
        done();
    }
});

/* ==================== کادرهای کد OTP ==================== */
const $otpBoxes = $('.otp-box');

if ($otpBoxes.length) {
    $otpBoxes.on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(-1);
        if (this.value) {
            const next = $(this).next('.otp-box');
            if (next.length) next.focus();
        }
        updateHiddenOtp();
    });

    $otpBoxes.on('keydown', function (e) {
        if (e.key === 'Backspace' && !this.value) {
            const prev = $(this).prev('.otp-box');
            if (prev.length) prev.focus();
        }
    });

    function updateHiddenOtp() {
        let code = '';
        $otpBoxes.each(function () {
            code += this.value;
        });
        $('#otp-code-input').val(code);
    }

    const $first = $otpBoxes.first();
    if (!$first.val()) $first.trigger('focus');
}

/* شمارش معکوس ارسال مجدد */
const $timer = $('[data-countdown]');
if ($timer.length) {
    let seconds = parseInt($timer.data('countdown'), 10) || 0;
    const $btn = $('[data-resend-btn]');
    const fa = (v) => String(v).replace(/\d/g, (d) => '۰۱۲۳۴۵۶۷۸۹'[d]);

    function render() {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        $timer.text(fa(m) + ':' + fa(String(s).padStart(2, '0')));
    }

    function tick() {
        if (seconds <= 0) {
            $btn.prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
            $timer.closest('[data-countdown-wrap]').addClass('hidden');
            clearInterval(interval);
            return;
        }
        render();
        seconds--;
    }

    $btn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
    const interval = setInterval(tick, 1000);
    tick();
}

/* ==================== لینک دانلود فایل ==================== */
$(document).on('click', '[data-file-link]', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const original = $btn.html();
    $btn.prop('disabled', true).text('در حال آماده‌سازی…');

    $.post($btn.data('file-link'))
        .done(function (res) {
            if (res && res.url) {
                showToast('success', 'لینک دانلود آماده شد (معتبر تا ' + res.expires_in_minutes + ' دقیقه)');
                window.location.href = res.url;
            }
        })
        .fail(function (xhr) {
            const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'خطا در ایجاد لینک دانلود';
            showToast('error', msg);
            $btn.prop('disabled', false).html(original);
        });
});

/* ==================== فرم فایل: انتخاب منبع ==================== */
$(document).on('change', '[data-source-toggle]', function () {
    const mode = $(this).val();
    $('[data-source-pane]').each(function () {
        $(this).toggleClass('hidden', $(this).data('source-pane') !== mode);
    });
});

/* ==================== پیش‌نمایش کاور ==================== */
$(document).on('change', '[data-cover-preview]', function () {
    const input = this;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => $('[data-cover-img]').attr('src', e.target.result).removeClass('hidden');
        reader.readAsDataURL(input.files[0]);
    }
});
/* ==================== منوی موبایل پنل ==================== */
$(document).on('click', '[data-sidebar-toggle]', function () {
    $('#panel-sidebar').toggleClass('translate-x-full');
    $('#sidebar-backdrop').toggleClass('hidden');
});

$(document).on('click', '#sidebar-backdrop', function () {
    $('#panel-sidebar').addClass('translate-x-full');
    $(this).addClass('hidden');
});

/* ==================== ادیتور متن (Jodit) ==================== */
const escapeHtml = (value) => $('<i>').text(String(value ?? '')).html();

/* ---- مدیا پیکر (شبیه بخش رسانه وردپرس) ----
   دو حالت استفاده دارد:
   1) داخل ادیتور متن (Jodit) برای درج تصویر
   2) برای فیلدهای تصویر فرم‌ها (کاور دوره، تصویر هیرو، کاور بلاگ و...)
      با دکمه‌های [data-media-picker] و hidden input + پیش‌نمایش */
let pickerEditor = null;
const pickerState = {
    listUrl: '',
    uploadUrl: '',
    q: '',
    page: 1,
    lastPage: 1,
    selectedUrl: null,
    onSelect: null, // حالت فیلد فرم: کال‌بک دریافت URL
};

function buildMediaPickerModal() {
    if ($('#media-picker-modal').length) return;

    const closeIcon = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>';

    $('body').append(
        '<div id="media-picker-modal" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">' +
        '<div class="card relative flex max-h-[90vh] w-full max-w-3xl flex-col p-6">' +
        '<div class="mb-4 flex items-center justify-between">' +
        '<h3 class="font-bold">انتخاب تصویر از رسانه‌ها</h3>' +
        '<button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">' + closeIcon + '</button>' +
        '</div>' +
        '<div class="mb-4 flex flex-wrap items-center gap-2">' +
        '<input id="media-picker-search" type="text" class="input-base flex-1 min-w-[180px]" placeholder="جستجو بر اساس نام فایل...">' +
        '<label class="btn-primary cursor-pointer">آپلود تصویر جدید' +
        '<input id="media-picker-upload" type="file" accept="image/png,image/jpeg,image/gif,image/webp" multiple class="hidden">' +
        '</label>' +
        '</div>' +
        '<div id="media-picker-grid" class="grid flex-1 grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-4 md:grid-cols-5"></div>' +
        '<div class="mt-4 flex items-center justify-between gap-3">' +
        '<span id="media-picker-info" class="text-xs text-slate-400"></span>' +
        '<div class="flex gap-2">' +
        '<button id="media-picker-more" type="button" class="btn-ghost">بارگذاری بیشتر</button>' +
        '<button id="media-picker-insert" type="button" class="btn-primary" disabled>درج تصویر</button>' +
        '</div>' +
        '</div>' +
        '</div>' +
        '</div>'
    );

    let searchTimer;
    $('#media-picker-search').on('input', function () {
        clearTimeout(searchTimer);
        const value = this.value;
        searchTimer = setTimeout(() => {
            pickerState.q = value;
            loadMediaPicker(true);
        }, 350);
    });

    $('#media-picker-more').on('click', () => {
        pickerState.page += 1;
        loadMediaPicker(false);
    });

    $('#media-picker-insert').on('click', () => insertMediaImage(pickerState.selectedUrl));

    // تک‌کلیک: انتخاب / دابل‌کلیک: درج فوری
    $(document).on('click', '[data-picker-item]', function (e) {
        if (e.detail > 1) return; // دابل‌کلیک جدا مدیریت می‌شود
        $('[data-picker-item]').removeClass('ring-2 ring-primary-500 !border-primary-500');
        $(this).addClass('ring-2 ring-primary-500 !border-primary-500');
        pickerState.selectedUrl = $(this).attr('data-picker-item');
        $('#media-picker-insert').prop('disabled', false);
    });

    $(document).on('dblclick', '[data-picker-item]', function () {
        insertMediaImage($(this).attr('data-picker-item'));
    });

    $('#media-picker-upload').on('change', function () {
        const files = this.files;

        if (!files || !files.length) return;

        const formData = new FormData();
        Array.from(files).forEach((file, i) => formData.append('files[' + i + ']', file));

        $.ajax({
            url: pickerState.uploadUrl,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: { 'X-CSRF-TOKEN': CSRF },
            success: (res) => {
                showToast('success', (res && res.message) || 'تصویر به رسانه‌ها اضافه شد.');
                pickerState.page = 1;
                pickerState.q = '';
                $('#media-picker-search').val('');
                loadMediaPicker(true);
            },
            error: (xhr) => {
                showToast('error', (xhr.responseJSON && xhr.responseJSON.message) || 'آپلود تصویر ناموفق بود');
            },
            complete: () => {
                this.value = '';
            },
        });
    });
}

function loadMediaPicker(reset) {
    const $grid = $('#media-picker-grid');

    if (reset) {
        $grid.empty();
        pickerState.page = 1;
    }

    $grid.append('<div data-picker-loading class="col-span-full py-6 text-center text-sm text-slate-400">در حال بارگذاری…</div>');

    $.getJSON(pickerState.listUrl, { q: pickerState.q, page: pickerState.page })
        .done((res) => {
            $('[data-picker-loading]').remove();
            pickerState.lastPage = res.last_page || 1;

            const items = res.data || [];

            if (reset && items.length === 0) {
                $grid.html('<div class="col-span-full py-10 text-center text-sm text-slate-400">هنوز تصویری در رسانه‌ها ثبت نشده است؛ با دکمه «آپلود تصویر جدید» اولین تصویر را اضافه کنید.</div>');
            } else {
                items.forEach((item) => {
                    $grid.append(
                        '<button type="button" data-picker-item="' + escapeHtml(item.url) + '" title="' + escapeHtml(item.name) + '" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-50 text-right transition hover:border-primary-400 dark:border-white/10 dark:bg-white/5">' +
                        '<img src="' + escapeHtml(item.url) + '" alt="" loading="lazy" class="h-24 w-full object-cover">' +
                        '<span class="absolute inset-x-0 bottom-0 truncate bg-black/50 px-1 py-0.5 text-[10px] text-white">' + escapeHtml(item.name) + '</span>' +
                        '</button>'
                    );
                });
            }

            $('#media-picker-more').toggleClass('hidden', pickerState.page >= pickerState.lastPage);
            $('#media-picker-info').text('مجموع: ' + res.total + ' تصویر');
        })
        .fail(() => {
            $('[data-picker-loading]').remove();
            showToast('error', 'خطا در دریافت فهرست رسانه‌ها');
        });
}

function insertMediaImage(url) {
    if (!url) return;

    // حالت فیلد فرم: URL به کال‌بک داده می‌شود (hidden input + پیش‌نمایش)
    if (pickerState.onSelect) {
        pickerState.onSelect(url);
        closeModals();
        return;
    }

    if (!pickerEditor) return;

    pickerEditor.s.focus();
    pickerEditor.s.insertImage(url);

    closeModals();
}

function openMediaPicker(editor, listUrl, uploadUrl) {
    pickerEditor = editor;
    pickerState.listUrl = listUrl;
    pickerState.uploadUrl = uploadUrl;
    pickerState.q = '';
    pickerState.selectedUrl = null;
    pickerState.onSelect = null;

    buildMediaPickerModal();
    $('#media-picker-search').val('');
    $('#media-picker-insert').prop('disabled', true);

    openModal('media-picker-modal');
    loadMediaPicker(true);
}

/* ---- حالت فیلد فرم: فیلد تصویر + دکمه انتخاب از رسانه‌ها ---- */

/* تبدیل URL کامل تصویر به مسیر نسبی رسانه (media/2026-12/x.png)
   تا در بک‌اند ذخیره شود؛ پیش‌نمایش با URL کامل رندر می‌شود. */
function mediaUrlToPath(url) {
    if (!url) return '';

    try {
        const u = new URL(url, window.location.origin);
        const marker = '/uploads/';
        const idx = u.pathname.indexOf(marker);

        return idx === -1 ? '' : decodeURIComponent(u.pathname.slice(idx + marker.length));
    } catch (e) {
        return '';
    }
}

function setMediaFieldValue(url) {
    const target = pickerState.fieldTarget;

    if (!target) return;

    const $input = $(target.input);
    const $preview = $(target.preview);
    const $wrap = $(target.wrap);

    $input.val(mediaUrlToPath(url)).trigger('change');

    if (url) {
        $preview.attr('src', url).removeClass('hidden');
        $wrap.removeClass('hidden');
    } else {
        $preview.attr('src', '').addClass('hidden');
        $wrap.addClass('hidden');
    }
}

$(document).on('click', '[data-media-picker]', function (e) {
    e.preventDefault();

    const $btn = $(this);
    const $field = $btn.closest('[data-media-field]');
    if (!$field.length) return;

    pickerEditor = null;
    pickerState.onSelect = (url) => setMediaFieldValue(url);
    pickerState.fieldTarget = {
        input: $field.find('[data-media-input]').get(0),
        preview: $field.find('[data-media-preview]').get(0),
        wrap: $field.find('[data-media-preview-wrap]').get(0),
    };
    pickerState.listUrl = $btn.attr('data-media-picker-list') || '';
    pickerState.uploadUrl = $btn.attr('data-media-picker-upload') || '';
    pickerState.q = '';
    pickerState.selectedUrl = null;

    buildMediaPickerModal();
    $('#media-picker-search').val('');
    $('#media-picker-insert').prop('disabled', true);

    openModal('media-picker-modal');
    loadMediaPicker(true);
});

/* حذف تصویر انتخاب‌شده فیلد (hidden input خالی می‌شود) */
$(document).on('click', '[data-media-clear]', function (e) {
    e.preventDefault();
    pickerState.fieldTarget = {
        input: $(this).closest('[data-media-field]').find('[data-media-input]').get(0),
        preview: $(this).closest('[data-media-field]').find('[data-media-preview]').get(0),
        wrap: $(this).closest('[data-media-field]').find('[data-media-preview-wrap]').get(0),
    };
    setMediaFieldValue('');
});

/* ==================== پاسخ به نظرات دوره ==================== */
$(document).on('click', '[data-comment-reply]', function () {
    const $form = $('#comment-form');
    if (!$form.length) return;

    $form.find('[data-comment-parent]').val($(this).data('comment-reply'));
    $form.find('[data-comment-reply-name]').text($(this).data('comment-author'));
    $form.find('[data-comment-reply-indicator]').removeClass('hidden').addClass('flex');
    $form.find('textarea').trigger('focus');
});

$(document).on('click', '[data-comment-reply-cancel]', function () {
    const $form = $('#comment-form');
    if (!$form.length) return;

    $form.find('[data-comment-parent]').val('');
    $form.find('[data-comment-reply-indicator]').addClass('hidden').removeClass('flex');
});

/* ---- تراز تصویر در ادیتور ----
   دکمه align جودیت فقط text-align بلاک را تغییر می‌دهد و روی تصویر انتخاب‌شده
   اثری ندارد. اینجا قبل از اجرای دستورهای justify چک می‌کنیم اگر تصویری
   انتخاب شده، تراز مستقیماً روی خود تصویر اعمال شود (شبیه پاپ‌آپ تصویر):
   وسط‌چین = بلاک شدن تصویر با margin خودکار، چپ/راست = float متناسب. */
function selectedImage(editor) {
    const current = editor.s.current();

    if (!current || current.nodeType !== 1) return null;

    if (current.nodeName === 'IMG') return current;

    // وقتی کل محدوده انتخابی فقط یک تصویر است
    const range = editor.s.range;
    if (range && range.commonAncestorContainer && range.commonAncestorContainer.nodeType === 1) {
        const container = range.commonAncestorContainer;
        const imgs = container.querySelectorAll ? container.querySelectorAll('img') : [];
        if (imgs.length === 1 && $(container).text().trim() === '' && container.nodeName !== 'IMG') {
            return imgs[0];
        }
    }

    return null;
}

function applyImageAlignment(editor, command) {
    const img = selectedImage(editor);

    if (!img) return false;

    const align = {
        justifycenter: 'center',
        justifyleft: 'left',
        justifyright: 'right',
        justifyfull: 'normal',
    }[command] || 'normal';

    // پاکسازی تراز قبلی تصویر
    img.style.float = '';
    img.style.display = '';
    img.style.marginLeft = '';
    img.style.marginRight = '';
    img.style.marginInlineStart = '';
    img.style.marginInlineEnd = '';

    if (align === 'center') {
        img.style.display = 'block';
        img.style.marginLeft = 'auto';
        img.style.marginRight = 'auto';
    } else if (align === 'left' || align === 'right') {
        img.style.float = align;
    }

    // اگر پاراگرافِ حاوی تصویر فقط همین تصویر باشد، text-align قبلی آن هم پاک می‌شود
    const parent = img.parentElement;
    if (parent && parent !== editor.editor && parent.nodeName === 'P' && $(parent).text().trim() === '') {
        parent.style.textAlign = '';
    }

    return true; // دستور جودیت اجرا نشود
}

$('[data-editor]').each(function () {
    const $textarea = $(this);
    const uploadUrl = $textarea.data('editor-upload') || '';
    const listUrl = $textarea.data('editor-media') || '';

    // تبدیل خودکار آدرس‌های localhost ذخیره‌شده به مسیر نسبی برای جلوگیری از درخواست مجوز شبکه محلی در مرورگر
    const rawHtml = $textarea.val();
    if (typeof rawHtml === 'string' && rawHtml.length > 0) {
        $textarea.val(
            rawHtml.replace(/https?:\/\/(?:localhost|127\.0\.0\.1|0\.0\.0\.0|\[::1\])(?::\d+)?(\/uploads\/[^\s"'<>)]+)/gi, '$1')
        );
    }

    const editor = Jodit.make(this, {
        language: 'fa',
        rtl: true,
        height: 320,
        maxWidth: '100%',
        sourceEditor: 'area',
        beautifyHTML: false,
        useSearch: false,
        saveHTMLInFile: false,
        enableDragAndDropFileToEditor: true,
        imageDefaultWidth: 0,
        controls: {
            mediaPicker: {
                icon: 'image',
                tooltip: 'انتخاب از رسانه‌ها یا آپلود تصویر',
                exec: (editor) => openMediaPicker(editor, listUrl, uploadUrl),
            },
        },
        uploader: {
            url: uploadUrl,
            format: 'json',
            // در Jodit نسخه ۴ کلید فایل‌ها با تابع filesVariableName تعیین می‌شود
            // (files[0]، files[1] و...) و بک‌اند هم همین کلیدها را می‌پذیرد.
            filesVariableName: (i) => 'files[' + i + ']',
            headers: { 'X-CSRF-TOKEN': CSRF },
            isSuccess: function (resp) {
                return resp && (resp.url || (resp.files && resp.files.length));
            },
            getMessage: function (resp) {
                return resp && resp.message ? resp.message : 'خطا در آپلود تصویر';
            },
            process: function (resp) {
                const files = resp && resp.files && resp.files.length ? resp.files : (resp && resp.url ? [resp.url] : []);
                return { files: files, message: resp ? resp.message : '' };
            },
            error: function (e) {
                showToast('error', (e && e.message) || 'آپلود تصویر ناموفق بود');
            },
            defaultHandlerSuccess: function (data) {
                if (data && data.files && data.files.length) {
                    data.files.forEach((url) => this.selection.insertImage(url));
                }
            },
        },
        buttons: [
            'undo', 'redo', '|',
            'bold', 'strikethrough', 'underline', 'italic', '|',
            'ul', 'ol', '|',
            'outdent', 'indent', '|',
            'fontsize', 'font', 'paragraph', '|',
            listUrl ? 'mediaPicker' : 'image', 'link', '|',
            'align', 'cut', 'copy', 'paste', '|',
            'hr', 'symbols', 'table', '|',
            'source', 'fullsize',
        ],
    });

    // تصحیح تراز تصاویر: دستورهای justify فقط وقتی تصویر انتخاب شده رهگیری می‌شوند
    ['justifycenter', 'justifyleft', 'justifyright', 'justifyfull'].forEach((command) => {
        editor.e.on('beforeCommand' + command.charAt(0).toUpperCase() + command.slice(1), () => {
            return applyImageAlignment(editor, command) ? false : undefined;
        });
    });
});

/* ==================== درگ دراپ ترتیب فصل‌ها و فایل‌ها ==================== */
$('[data-files-board]').each(function () {
    const $board = $(this);
    const reorderChaptersUrl = $board.data('reorder-chapters');
    const reorderFilesUrl = $board.data('reorder-files');

    function serializeBoard() {
        // ترتیب فصل‌ها
        const chapterOrder = $board.find('[data-chapter-id]').map(function () {
            return $(this).data('chapter-id');
        }).get();

        if (reorderChaptersUrl && chapterOrder.length) {
            $.post(reorderChaptersUrl, { order: chapterOrder });
        }

        // ترتیب فایل‌ها (شامل جابجایی بین فصل‌ها)
        if (reorderFilesUrl) {
            const items = [];
            $board.find('[data-chapter-id]').each(function () {
                const chapterId = $(this).data('chapter-id') || null;
                $(this).find('[data-file-id]').each(function () {
                    items.push({ file_id: $(this).data('file-id'), chapter_id: chapterId });
                });
            });
            $.post(reorderFilesUrl, { items });
        }
    }

    $board.find('[data-sortable-chapters]').each(function () {
        new Sortable(this, {
            handle: '[data-chapter-handle]',
            animation: 180,
            onEnd: serializeBoard,
        });
    });

    $board.find('[data-sortable-files]').each(function () {
        new Sortable(this, {
            group: 'course-files',
            handle: '[data-file-handle]',
            animation: 180,
            onEnd: function () {
                // ترتیب و فصل همه فایل‌ها از روی وضعیت فعلی صفحه ذخیره می‌شود
                serializeBoard();
            },
        });
    });
});

/* ==================== آکاردئون فصل‌های دوره (صفحه عمومی دوره) ==================== */
// با کلیک روی هر فصل، محتوای آن با انیمیشن اسلاید باز/بسته می‌شود.
// حالت پیش‌فرض (فصل اول باز و بقیه بسته) در blade با ویژگی open تعیین می‌شود.
$(document).on('click', '[data-accordion] details > summary', function (e) {
    e.preventDefault();

    const $details = $(this).closest('details');
    const $body = $details.children('[data-accordion-body]').first();

    if ($details[0].hasAttribute('open')) {
        // بستن: ابتدا محتوا با اسلاید جمع می‌شود، سپس ویژگی open حذف می‌گردد
        $body.stop(true, true).slideUp(220, function () {
            $details.removeAttr('open');
            $body.removeAttr('style');
        });
    } else {
        // باز کردن: ویژگی open بلافاصله ثبت و محتوا با اسلاید نمایش داده می‌شود
        $details.attr('open', '');
        $body.hide().stop(true, true).slideDown(220, function () {
            $body.removeAttr('style');
        });
    }
});
