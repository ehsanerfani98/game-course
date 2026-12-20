<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('panel.profile', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:191'],
        ], [
            'email.email' => 'ایمیل معتبر نیست.',
        ]);

        auth()->user()->update($data);

        return back()->with('status', 'پروفایل با موفقیت به‌روزرسانی شد.');
    }
}
