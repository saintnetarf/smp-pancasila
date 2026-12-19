<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', HeroSlide::class);
        $q = trim((string) request('q', ''));
        $items = HeroSlide::query()
            ->when($q !== '', fn ($query) => $query->whereLike('title', "%{$q}%"))
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', HeroSlide::class);

        return view('admin.hero-slides.form', ['item' => new HeroSlide(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $this->authorize('create', HeroSlide::class);
        $data = $request->validated();
        $data['image'] = Media::store($request->file('image'), 'hero-slides');
        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide disimpan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $this->authorize('update', $heroSlide);

        return view('admin.hero-slides.form', ['item' => $heroSlide]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('update', $heroSlide);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Media::delete($heroSlide->image);
            $data['image'] = Media::store($request->file('image'), 'hero-slides');
        } else {
            unset($data['image']);
        }
        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $this->authorize('delete', $heroSlide);
        Media::delete($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('status', 'Hero slide dihapus.');
    }
}
