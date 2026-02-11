<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $whatsapp = Setting::get('whatsapp_number');
        return view('admin.settings.index', compact('whatsapp'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'whatsapp_number' => ['nullable', 'string', 'max:50'],
        ]);

        Setting::set('whatsapp_number', $data['whatsapp_number'] ?? null);
        return redirect()->route('admin.settings.index')->with('status', 'Settings saved');
    }
}