<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteLinkController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', SiteLink::class);
        $q = trim((string) request('q', ''));
        $items = SiteLink::query()
            ->when($q !== '', fn ($query) => $query->whereLike('label', "%{$q}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.site-links.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', SiteLink::class);

        return view('admin.site-links.form', ['item' => new SiteLink(['is_active' => true, 'sort_order' => 0, 'category' => 'sistem-informasi'])]);
    }

    public function store(SiteLinkRequest $request): RedirectResponse
    {
        $this->authorize('create', SiteLink::class);
        SiteLink::query()->create($request->validated());

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan disimpan.');
    }

    public function edit(SiteLink $siteLink): View
    {
        $this->authorize('update', $siteLink);

        return view('admin.site-links.form', ['item' => $siteLink]);
    }

    public function update(SiteLinkRequest $request, SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('update', $siteLink);
        $siteLink->update($request->validated());

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan diperbarui.');
    }

    public function destroy(SiteLink $siteLink): RedirectResponse
    {
        $this->authorize('delete', $siteLink);
        $siteLink->delete();

        return redirect()->route('admin.site-links.index')->with('status', 'Tautan dihapus.');
    }
}
