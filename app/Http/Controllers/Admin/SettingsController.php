<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\MediaUploader;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private readonly MediaUploader $media) {}

    public function edit(): View
    {
        $values = array_merge(SiteSettings::defaults(), Setting::values());
        $groups = SiteSettings::groups();

        return view('admin.settings.edit', compact('values', 'groups'));
    }

    public function update(Request $request): RedirectResponse
    {
        $groups = SiteSettings::groups();
        $rules = [];

        foreach ($groups as $group) {
            foreach ($group['fields'] as $field) {
                $rules[$field['key']] = match ($field['type']) {
                    'image' => ['nullable', 'image', 'max:4096'],
                    'video' => ['nullable', 'mimetypes:video/mp4,video/webm', 'max:51200'],
                    'lines' => ['nullable', 'string', 'max:10000'],
                    default => $field['rules'] ?? ['nullable', 'string', 'max:2000'],
                };
            }
        }

        $request->validate($rules);

        foreach ($groups as $group) {
            foreach ($group['fields'] as $field) {
                $key = $field['key'];
                $type = $field['type'];

                if (in_array($type, ['image', 'video'], true)) {
                    $existing = Setting::where('key', $key)->value('value');

                    if ($request->hasFile($key)) {
                        $path = $this->media->store($request->file($key));
                        $this->media->remove($existing);
                        Setting::updateOrCreate(['key' => $key], ['value' => $path]);
                    } elseif ($request->boolean('remove_'.$key)) {
                        $this->media->remove($existing);
                        Setting::updateOrCreate(['key' => $key], ['value' => null]);
                    }

                    continue;
                }

                if ($type === 'lines') {
                    $raw = (string) $request->input($key, '');
                    $lines = array_values(array_filter(array_map(
                        'trim',
                        preg_split('/\r\n|\r|\n/', $raw) ?: [],
                    )));

                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => json_encode($lines, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)],
                    );

                    continue;
                }

                $value = $request->input($key);
                $value = is_string($value) ? trim($value) : $value;

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value === '' ? null : $value],
                );
            }
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Site settings updated.');
    }
}
