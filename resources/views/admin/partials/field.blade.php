@php
    $key = $field['key'];
    $type = $field['type'] ?? 'text';
    $id = 'field-'.$key;
    $rules = $field['rules'] ?? [];
    $required = in_array('required', $rules, true);
    $raw = old($key, $value);

    if ($type === 'lines') {
        if (is_array($raw)) {
            $linesValue = implode("\n", $raw);
        } elseif (is_string($raw) && str_starts_with(ltrim($raw), '[')) {
            $linesValue = implode("\n", json_decode($raw, true) ?: []);
        } else {
            $linesValue = is_string($raw) ? $raw : '';
        }
    }

    $preview = is_string($value) && $value !== '' ? $value : null;
    $checked = filter_var(old($key, $value ?? ($field['default'] ?? false)), FILTER_VALIDATE_BOOLEAN);
    $wide = in_array($type, ['textarea', 'lines'], true);
@endphp

<div @class(['sm:col-span-2' => $wide])>
    @if ($type === 'checkbox')
        <input type="hidden" name="{{ $key }}" value="0">
        <label for="{{ $id }}" class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-4">
            <input type="checkbox" id="{{ $id }}" name="{{ $key }}" value="1" @checked($checked) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-ice focus:ring-ice/20">
            <span>
                <span class="block text-sm font-semibold text-ink">{{ $field['label'] }}</span>
                @if (! empty($field['help']))
                    <span class="mt-0.5 block text-[11px] text-slate-400">{{ $field['help'] }}</span>
                @endif
            </span>
        </label>
    @else
        <label for="{{ $id }}" class="form-label">
            {{ $field['label'] }}
            @if ($required)
                <span class="text-flame">*</span>
            @endif
        </label>

        @if ($type === 'textarea')
            <textarea id="{{ $id }}" name="{{ $key }}" rows="{{ $field['rows'] ?? 4 }}" @class(['form-input resize-y', 'form-field-error' => $errors->has($key)]) @required($required)>{{ old($key, $value) }}</textarea>
        @elseif ($type === 'lines')
            <textarea id="{{ $id }}" name="{{ $key }}" rows="{{ $field['rows'] ?? 5 }}" @class(['form-input resize-y font-mono text-xs', 'form-field-error' => $errors->has($key)]) placeholder="One item per line">{{ $linesValue }}</textarea>
        @elseif ($type === 'select')
            <select id="{{ $id }}" name="{{ $key }}" @class(['form-input', 'form-field-error' => $errors->has($key)]) @required($required)>
                @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected(old($key, $value) === $optionValue)>{{ $optionLabel }}</option>
                @endforeach
            </select>
        @elseif (in_array($type, ['image', 'video', 'pdf'], true))
            @if ($preview)
                <div class="mb-3 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2">
                    @if ($type === 'image')
                        <img src="{{ asset($preview) }}" alt="{{ $field['label'] }} preview" class="max-h-48 w-auto rounded-lg object-contain">
                    @elseif ($type === 'video')
                        <video controls preload="metadata" class="max-h-48 w-full rounded-lg bg-black">
                            <source src="{{ asset($preview) }}">
                        </video>
                    @elseif ($type === 'pdf')
                        <div class="flex items-center gap-2">
                            <x-icon name="file-pdf" class="h-5 w-5 text-ice-bright"></x-icon>
                            <span class="text-sm text-ice">{{ basename($preview) }}</span>
                        </div>
                    @endif
                    <p class="mt-2 break-all px-1 text-[10px] text-slate-400">{{ $preview }}</p>
                </div>
            @endif

            <input
                type="file"
                id="{{ $id }}"
                name="{{ $key }}"
                accept="{{ $type === 'image' ? 'image/*' : ($type === 'video' ? 'video/mp4,video/webm' : '.pdf') }}"
                @class(['form-input !py-2.5 text-xs', 'form-field-error' => $errors->has($key)])
            >

            @if ($preview)
                <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-[11px] font-medium text-red-600">
                    <input type="checkbox" name="remove_{{ $key }}" value="1" @checked(old('remove_'.$key)) class="h-3.5 w-3.5 rounded border-red-200 text-red-500 focus:ring-red-200">
                    Remove current {{ $type }}
                </label>
            @endif
        @else
            <input
                type="{{ in_array($type, ['email', 'url', 'number'], true) ? $type : 'text' }}"
                id="{{ $id }}"
                name="{{ $key }}"
                value="{{ old($key, $value) }}"
                @class(['form-input', 'form-field-error' => $errors->has($key)])
                @required($required)
            >
        @endif

        @if (! empty($field['help']))
            <p class="mt-1.5 text-[11px] leading-relaxed text-slate-400">{{ $field['help'] }}</p>
        @endif
    @endif

    @error($key)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
