<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Support\Persian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class OtpLoginController extends Controller
{
    public function __construct(private readonly OtpService $otp) {}

    /** صفحه ورود - دریافت شماره موبایل */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route($this->panelRoute());
        }

        $SEOData = new SEOData(
            title: 'ورود و ثبت‌نام',
            description: 'ورود یا ثبت‌نام با شماره موبایل و کد تایید پیامکی',
            robots: 'noindex, nofollow',
        );

        return view('auth.login', compact('SEOData'));
    }

    /** درخواست ارسال کد تایید */
    public function requestOtp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
        ], [
            'mobile.required' => 'شماره موبایل الزامی است.',
        ]);

        $mobile = Persian::normalizeMobile($data['mobile']);

        if (! Persian::isValidMobile($mobile)) {
            return back()->withErrors(['mobile' => 'شماره موبایل معتبر نیست. مثال: 09123456789'])->withInput();
        }

        $result = $this->otp->request($mobile);

        if (! $result['ok']) {
            return back()->withErrors(['mobile' => $result['message']])->withInput();
        }

        $request->session()->put('otp_mobile', $mobile);

        if ($result['dev_code']) {
            $request->session()->flash('dev_code', $result['dev_code']);
        }

        $request->session()->flash('status', $result['message']);

        return redirect()->route('auth.otp.show');
    }

    /** صفحه ورود کد */
    public function showOtp(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('otp_mobile')) {
            return redirect()->route('auth.login');
        }

        $SEOData = new SEOData(
            title: 'تایید کد پیامکی',
            description: 'وارد کردن کد تایید پیامکی برای ورود به حساب کاربری',
            robots: 'noindex, nofollow',
        );

        return view('auth.otp', [
            'mobile' => $request->session()->get('otp_mobile'),
            'resendSeconds' => max(30, (int) config('services.otp.resend_seconds', 60)),
            'SEOData' => $SEOData,
        ]);
    }

    /** بررسی کد و ورود / ثبت‌نام خودکار */
    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'کد تایید را وارد کنید.',
            'code.digits' => 'کد تایید باید ۶ رقم باشد.',
        ]);

        $mobile = $request->session()->get('otp_mobile');

        if (! $mobile) {
            return redirect()->route('auth.login');
        }

        if (! $this->otp->verify($mobile, $data['code'])) {
            return back()->withErrors(['code' => 'کد وارد شده صحیح نیست یا منقضی شده است.']);
        }

        $user = User::firstOrCreate(
            ['mobile' => $mobile],
            ['name' => null, 'email' => null]
        );

        $user->forceFill(['last_login_at' => now()])->save();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget(['otp_mobile', 'dev_code']);

        return redirect()->intended(route($this->panelRoute()));
    }

    /** ارسال مجدد کد */
    public function resend(Request $request): RedirectResponse
    {
        $mobile = $request->session()->get('otp_mobile');

        if (! $mobile) {
            return redirect()->route('auth.login');
        }

        $result = $this->otp->request($mobile);

        if (! $result['ok']) {
            return back()->withErrors(['code' => $result['message']]);
        }

        if ($result['dev_code']) {
            $request->session()->flash('dev_code', $result['dev_code']);
        }

        return back()->with('status', $result['message']);
    }

    /** خروج از حساب */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'با موفقیت خارج شدید.');
    }

    private function panelRoute(): string
    {
        return Auth::user()?->isAdmin() ? 'admin.dashboard' : 'panel.dashboard';
    }
}
