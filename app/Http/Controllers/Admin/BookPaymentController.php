<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookPaymentController extends Controller
{
    public function edit(): View
    {
        $values = array_merge(SiteSettings::defaults(), Setting::values());
        $fields = SiteSettings::paymentFields();

        return view('admin.book-payment.edit', compact('values', 'fields'));
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = SiteSettings::paymentFields();
        $rules = [];

        foreach ($fields as $field) {
            $rules[$field['key']] = $field['rules'];
        }

        $request->validate($rules);

        foreach ($fields as $field) {
            $value = trim((string) $request->input($field['key'], ''));

            Setting::updateOrCreate(
                ['key' => $field['key']],
                ['value' => $value === '' ? null : $value],
            );
        }

        return redirect()
            ->route('admin.book-payment.edit')
            ->with('status', 'Payment details updated.');
    }
}
