<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        
        $defaults = [
            'company_name' => 'Inventra Solutions',
            'company_logo' => '',
            'email' => 'admin@inventra.com',
            'phone' => '+123456789',
            'address' => '123 Business Ave',
            'mail_from_name' => 'Inventra Admin',
            'mail_from_email' => 'admin@inventra.com',
            'enable_email_notifications' => '1',
            'enable_registration' => '1',
            'default_user_role' => 'admin',
            'otp_expiry_time' => '5',
        ];

        return view('settings.index', compact('settings', 'defaults'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', 'company_logo']);

        $checkboxes = ['enable_email_notifications', 'enable_registration'];
        foreach ($checkboxes as $chk) {
            $data[$chk] = $request->has($chk) ? '1' : '0';
        }

        if ($request->hasFile('company_logo')) {
            $path = $request->file('company_logo')->store('logos', 'public');
            Setting::updateOrCreate(['key' => 'company_logo'], ['value' => $path]);
        }

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value] // Store value natively
            );
        }

        return back()->with('success', 'Settings updated successfully');
    }
}
