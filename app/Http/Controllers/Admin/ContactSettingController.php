<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactSettingController extends Controller
{
    public function edit(): View
    {
        $contact = ContactSetting::current()->load('links');

        return view('admin.contact.form', compact('contact'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'heading_id' => ['nullable', 'string', 'max:255'],
            'heading_ja' => ['nullable', 'string', 'max:255'],
            'intro_id' => ['nullable', 'string', 'max:2000'],
            'intro_ja' => ['nullable', 'string', 'max:2000'],
            'phone_label' => ['nullable', 'string', 'max:255'],
            'phone_href' => ['nullable', 'string', 'max:255'],
            'hours_id' => ['nullable', 'string', 'max:255'],
            'hours_ja' => ['nullable', 'string', 'max:255'],
            'whatsapp_label_id' => ['nullable', 'string', 'max:255'],
            'whatsapp_label_ja' => ['nullable', 'string', 'max:255'],
            'whatsapp_url' => ['nullable', 'string', 'max:2048'],
            'email' => ['nullable', 'string', 'max:255'],
            'email_label_id' => ['nullable', 'string', 'max:255'],
            'email_label_ja' => ['nullable', 'string', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'address_id' => ['nullable', 'string', 'max:255'],
            'address_ja' => ['nullable', 'string', 'max:255'],
            'copyright' => ['nullable', 'string', 'max:255'],
            'links' => ['nullable', 'array'],
            'links.*.id' => ['nullable', 'integer'],
            'links.*.label_id' => ['nullable', 'string', 'max:255'],
            'links.*.label_ja' => ['nullable', 'string', 'max:255'],
            'links.*.url' => ['nullable', 'string', 'max:2048'],
            'remove_links' => ['nullable', 'array'],
            'remove_links.*' => ['integer'],
            'new_label_id' => ['nullable', 'string', 'max:255'],
            'new_label_ja' => ['nullable', 'string', 'max:255'],
            'new_url' => ['nullable', 'string', 'max:2048'],
        ]);

        $contact = ContactSetting::current();
        $contact->update(collect($validated)->except(['links', 'remove_links', 'new_label_id', 'new_label_ja', 'new_url'])->all());

        $remove = collect($request->input('remove_links', []))->map(fn ($id) => (int) $id)->filter()->all();

        if ($remove !== []) {
            $contact->links()->whereIn('id', $remove)->delete();
        }

        foreach ($request->input('links', []) as $row) {
            $id = (int) ($row['id'] ?? 0);
            $link = $contact->links()->whereKey($id)->first();

            if (! $link || in_array($id, $remove, true)) {
                continue;
            }

            if (blank($row['label_id'] ?? null) || blank($row['url'] ?? null)) {
                $link->delete();

                continue;
            }

            $link->update([
                'label_id' => $row['label_id'],
                'label_ja' => $row['label_ja'] ?? null,
                'url' => $row['url'],
            ]);
        }

        if (filled($request->input('new_label_id')) && filled($request->input('new_url'))) {
            $contact->links()->create([
                'label_id' => $request->input('new_label_id'),
                'label_ja' => $request->input('new_label_ja'),
                'url' => $request->input('new_url'),
                'sort' => (int) $contact->links()->max('sort') + 1,
            ]);
        }

        return redirect()->route('admin.contact.edit')->with('status', 'Kontak dan footer disimpan.');
    }
}
