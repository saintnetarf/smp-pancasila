<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Event::class);
        $q = trim((string) request('q', ''));
        $items = Event::query()
            ->when($q !== '', fn ($query) => $query->where(function ($builder) use ($q) {
                $builder->whereLike('title', "%{$q}%")->orWhereLike('location', "%{$q}%");
            }))
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', Event::class);

        return view('admin.events.form', ['item' => new Event(['is_published' => true, 'starts_at' => now()])]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $this->authorize('create', Event::class);
        Event::query()->create($request->validated());

        return redirect()->route('admin.events.index')->with('status', 'Agenda disimpan.');
    }

    public function edit(Event $event): View
    {
        $this->authorize('update', $event);

        return view('admin.events.form', ['item' => $event]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $this->authorize('update', $event);
        $event->update($request->validated());

        return redirect()->route('admin.events.index')->with('status', 'Agenda diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Agenda dihapus.');
    }
}
