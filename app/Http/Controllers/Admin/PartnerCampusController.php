<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerCampus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerCampusController extends Controller
{
    public function index(): View
    {
        $campuses = PartnerCampus::query()->orderBy('sort')->orderBy('id')->get();

        return view('admin.partners.index', compact('campuses'));
    }

    public function create(): View
    {
        return view('admin.partners.form', ['campus' => new PartnerCampus(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        PartnerCampus::query()->create([
            ...$validated,
            'sort' => (int) PartnerCampus::query()->max('sort') + 1,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.partners.index')->with('status', 'Kampus mitra ditambahkan.');
    }

    public function edit(PartnerCampus $partner): View
    {
        return view('admin.partners.form', ['campus' => $partner]);
    }

    public function update(Request $request, PartnerCampus $partner): RedirectResponse
    {
        $partner->update([
            ...$this->validated($request),
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.partners.edit', $partner)->with('status', 'Kampus mitra disimpan.');
    }

    public function destroy(PartnerCampus $partner): RedirectResponse
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', 'Kampus mitra dihapus.');
    }

    public function move(PartnerCampus $partner, string $direction): RedirectResponse
    {
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        $partner->moveSort($direction);

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name_id' => ['required', 'string', 'max:255'],
            'name_ja' => ['nullable', 'string', 'max:255'],
            'city_id' => ['nullable', 'string', 'max:255'],
            'city_ja' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
