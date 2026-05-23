<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method', 'site_logo', 'site_favicon', 'footer_logo', 'watermark']);

        // Handle text settings
        foreach ($data as $key => $value) {
            if ($value !== null) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }

        // Handle File Uploads
        $fileInputs = ['site_logo', 'site_favicon', 'footer_logo', 'watermark'];
        foreach ($fileInputs as $inputName) {
            if ($request->hasFile($inputName)) {
                $path = $request->file($inputName)->store('settings', 'public');
                Setting::updateOrCreate(['key' => $inputName], ['value' => $path]);
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }

    public function maintenance(Request $request)
    {
        $request->validate([
            'maintenance_mode' => 'required|in:0,1',
            'maintenance_message' => 'nullable|string',
            'maintenance_allowed_ips' => 'nullable|string'
        ]);

        Setting::updateOrCreate(['key' => 'maintenance_message'], ['value' => $request->maintenance_message]);
        Setting::updateOrCreate(['key' => 'maintenance_allowed_ips'], ['value' => $request->maintenance_allowed_ips]);

        if ($request->maintenance_mode == '1') {
            // Put application into maintenance mode. (In Laravel 11, --secret allows bypass)
            // But basic down is fine for now, we'll just use normal down.
            Artisan::call('down', [
                '--secret' => 'allow',
            ]);
            return back()->with('success', 'Application is now IN MAINTENANCE MODE.');
        } else {
            // Bring application up
            Artisan::call('up');
            return back()->with('success', 'Application is now LIVE.');
        }
    }

    public function cache(Request $request)
    {
        $type = $request->input('type');
        
        switch ($type) {
            case 'cache':
                Artisan::call('cache:clear');
                $message = 'Application cache cleared successfully.';
                break;
            case 'config':
                Artisan::call('config:clear');
                $message = 'Config cache cleared successfully.';
                break;
            case 'route':
                Artisan::call('route:clear');
                $message = 'Route cache cleared successfully.';
                break;
            case 'view':
                Artisan::call('view:clear');
                $message = 'View cache cleared successfully.';
                break;
            case 'optimize':
                Artisan::call('optimize');
                $message = 'Application optimized successfully.';
                break;
            default:
                return back()->with('error', 'Invalid cache type.');
        }

        return back()->with('success', $message);
    }

    public function robots(Request $request)
    {
        $request->validate(['robots_content' => 'required|string']);
        
        File::put(public_path('robots.txt'), $request->robots_content);

        return back()->with('success', 'robots.txt updated successfully.');
    }
}
