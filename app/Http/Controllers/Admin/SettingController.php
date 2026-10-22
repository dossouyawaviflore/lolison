<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create([
                'site_name' => config('app.name'),
                'currency' => 'FCFA',
            ]);
        }
        return view('admin.settings.index', compact('settings'));
    }

    public function update(SettingRequest $request)
    {
        $settings = Setting::first();
        if (!$settings) {
            $settings = Setting::create([
                'site_name' => config('app.name'),
                'currency' => 'FCFA',
            ]);
        }

        $data = $request->validated();
        $data['maintenance'] = $request->boolean('maintenance');

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($settings->favicon) {
                Storage::disk('public')->delete($settings->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        $settings->update($data);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Paramètres mis à jour avec succès.');
    }
}
