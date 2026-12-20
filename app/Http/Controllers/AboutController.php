<?php

namespace App\Http\Controllers;

use App\Settings\SiteSettings;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(SiteSettings $settings): View
    {
        return view('about', ['settings' => $settings]);
    }
}
