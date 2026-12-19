<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Testimonial::class);
        $q = trim((string) request('q', ''));
        $items = Testimonial::query()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Testimonial::class);

        return view('admin.testimonials.form', ['item' => new Testimonial(['is_active' => true])]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->authorize('create', Testimonial::class);
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            $data['photo'] = Media::store($request->file('photo'), 'testimonials');
        }
        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni disimpan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        $this->authorize('update', $testimonial);

        return view('admin.testimonials.form', ['item' => $testimonial]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('update', $testimonial);
        $data = $request->validated();
        if ($request->hasFile('photo')) {
            Media::delete($testimonial->photo);
            $data['photo'] = Media::store($request->file('photo'), 'testimonials');
        } else {
            unset($data['photo']);
        }
        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $this->authorize('delete', $testimonial);
        Media::delete($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimoni dihapus.');
    }
}
