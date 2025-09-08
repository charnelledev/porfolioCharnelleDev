<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller {
    public function edit() {
        $setting = Setting::first();
        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request) {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'email' => $request->email,
                'password' => Hash::make($request->password ?? 'password123'),
                'dark_mode' => false,
            ]);
        }

        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'nullable|string|min:6|confirmed',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'dark_mode' => 'nullable|boolean',
        ]);

        if ($request->hasFile('profile_image')) {
            if ($setting->profile_image) Storage::disk('public')->delete($setting->profile_image);
            $data['profile_image'] = $request->file('profile_image')->store('settings', 'public');
        }

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['dark_mode'] = $request->has('dark_mode');

        $setting->update($data);

        return redirect()->route('admin.settings.edit')->with('success','Paramètres mis à jour avec succès.');
    }

    public function toggleDarkMode() {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create([
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'dark_mode' => true
            ]);
        } else {
            $setting->dark_mode = !$setting->dark_mode;
            $setting->save();
        }

        return response()->json(['dark_mode' => $setting->dark_mode]);
    }
}
