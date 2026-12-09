<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\PhoneHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:60'],
            'creator_name' => ['required', 'string', 'max:80'],
            'creator_url' => ['required', 'string', 'max:255', 'regex:/^(https?:\/\/|mailto:)/i'],
            'creator_bio' => ['required', 'string', 'max:1000'],
            'contact_whatsapp' => ['required', 'string', 'max:30'],
            'contact_email' => ['required', 'email', 'max:120'],
            'verification_hold_hours' => ['required', 'integer', 'min:1', 'max:168'],
        ]);

        $validated['contact_whatsapp'] = PhoneHelper::normalize($validated['contact_whatsapp']);

        foreach ($validated as $key => $value) {
            Setting::setValue($key, (string) $value);
        }

        return back()->with('success', 'Pengaturan platform dan profil pembuat berhasil diperbarui.');
    }
}
