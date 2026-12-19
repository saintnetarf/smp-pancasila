<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', StudyProgram::class);
        $q = trim((string) request('q', ''));
        $items = StudyProgram::query()
            ->when($q !== '', fn ($query) => $query->whereLike('name', "%{$q}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('items', 'q'));
    }

    public function create(): View
    {
        $this->authorize('create', StudyProgram::class);

        return view('admin.study-programs.form', ['item' => new StudyProgram]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $this->authorize('create', StudyProgram::class);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'study-programs');
        }
        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Jurusan disimpan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        $this->authorize('update', $studyProgram);

        return view('admin.study-programs.form', ['item' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('update', $studyProgram);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Media::delete($studyProgram->image);
            $data['image'] = Media::store($request->file('image'), 'study-programs');
        } else {
            unset($data['image']);
        }
        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Jurusan diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->authorize('delete', $studyProgram);
        Media::delete($studyProgram->image);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Jurusan dihapus.');
    }
}
