<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\View\View;

class SeoSettingController extends Controller
{
    public function edit(): View
    {
        $seo = SeoSetting::current();

        return view('admin.seo.form', compact('seo'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:500'],
            'keywords' => ['nullable', 'string', 'max:500'],
        ]);

        SeoSetting::current()->update([
            'site_name' => $validated['site_name'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'keywords' => $validated['keywords'] ?? null,
        ]);

        SeoSetting::refreshCache();

        return back()->with('status', 'Pengaturan SEO disimpan.');
    }

    public function clearCache(): RedirectResponse
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        SeoSetting::refreshCache();

        return back()->with('status', 'Cache dibersihkan.');
    }
}
