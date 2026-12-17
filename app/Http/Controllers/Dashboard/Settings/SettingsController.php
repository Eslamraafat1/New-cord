<?php

namespace App\Http\Controllers\Dashboard\Settings;

use App\Http\Controllers\Controller;
use App\Repositories\Settings\SettingRepository;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Storage;

class SettingsController extends Controller
{
    protected $setting;

    public function __construct(SettingRepository $settingsRepository)
    {
        $this->setting = $settingsRepository;
    }

    public function index()
    {
        $setting = $this->setting->list();

        return view('dashboard.settings.index', compact('setting'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->except('_token');

        // Loop through each field and handle English and Arabic versions
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = [
                    'en' => $value['en'] ?? '',
                    'ar' => $value['ar'] ?? '',
                ];
            }
        } 
        $data = $request->except('_token');

        // Repeatable lists (Vision / Mission): keep only filled rows, re-index them, store as [{en, ar}, ...]
        foreach (['vision_items', 'mission_items'] as $listKey) {
            $marker = 'has_' . $listKey;
            unset($data[$marker]);

            if ($request->has($marker)) {
                $rows = [];
                foreach ((array) $request->input($listKey, []) as $row) {
                    $en = trim((string) ($row['en'] ?? ''));
                    $ar = trim((string) ($row['ar'] ?? ''));
                    if ($en !== '' || $ar !== '') {
                        $rows[] = ['en' => $en, 'ar' => $ar];
                    }
                }
                $data[$listKey] = $rows;
            }
        }

        // Handle images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $file) {
                $path = $file->store('public/settings');
                $data[$key] = Storage::url($path);
            }
        }

        $this->setting->store($data);

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
