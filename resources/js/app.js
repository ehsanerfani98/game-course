import $ from 'jquery';

window.$ = window.jQuery = $;

const CSRF = $('meta[name="csrf-token"]').attr('content') || '';

$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': CSRF },
});

/* ==================== تم روشن / تاریک ==================== */
function applyTheme(theme) {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    try {
        localStorage.setItem('theme', theme);
    } catch (e) {}
}

$(document).on('click', '[data-theme-toggle]', function () {
    applyTheme(document.documentElement.classList.contains('dark') ? 'light' : 'dark');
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
