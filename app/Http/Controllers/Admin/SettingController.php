<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $defaults = [
            'site_name' => 'TS Multi-Techniques',
            'site_description' => 'Entreprise générale de bâtiment à Marrakech. Construction, gros œuvre, second œuvre, rénovation et travaux techniques.',
            'site_email' => 'ts.multitechniques@gmail.com',
            'site_phone' => '0771272879',
            'site_whatsapp' => '0771272879',
            'site_address' => 'Marrakech, Maroc',
            'instagram' => 'https://www.instagram.com/ts.multitechniques/',
            'facebook' => 'https://www.facebook.com/profile.php?id=61594150618247',
        ];

        $dbSettings = Setting::pluck('value', 'key')
            ->reject(fn ($v) => is_null($v) || trim((string) $v) === '');

        $settings = collect($defaults)
            ->merge($dbSettings)
            ->all();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'site_description' => ['nullable', 'string', 'max:1000'],
            'site_email' => ['nullable', 'email', 'max:255'],
            'site_phone' => ['nullable', 'string', 'max:40'],
            'site_whatsapp' => ['nullable', 'string', 'max:40'],
            'site_address' => ['nullable', 'string', 'max:500'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Paramètres sauvegardés.');
    }
}
