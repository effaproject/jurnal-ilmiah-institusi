<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $siteSettings = SiteSetting::query()->pluck('value', 'key')->all();

        return view('public.profile', compact('siteSettings'));
    }
}
