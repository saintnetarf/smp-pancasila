<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Facility::class);
        $q = trim((string) request('q', ''));
        $items = Facility::query()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Facility::class);

        return view('admin.facilities.form', ['item' => new Facility]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $this->authorize('create', Facility::class);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'facilities');
        }
        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas disimpan.');
    }

    public function edit(Facility $facility): View
    {
        $this->authorize('update', $facility);

        return view('admin.facilities.form', ['item' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $this->authorize('update', $facility);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Media::delete($facility->image);
            $data['image'] = Media::store($request->file('image'), 'facilities');
        } else {
            unset($data['image']);
        }
        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->authorize('delete', $facility);
        Media::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas dihapus.');
    }
}
