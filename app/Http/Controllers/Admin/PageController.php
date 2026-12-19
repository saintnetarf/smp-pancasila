<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function editSambutan(): View
    {
        $page = Page::query()->firstOrCreate(['key' => 'sambutan'], ['title' => 'Sambutan Kepala Sekolah', 'content' => '']);
        $this->authorize('update', $page);

        return view('admin.pages.form', ['page' => $page, 'heading' => 'Sambutan Kepala Sekolah']);
    }

    public function editVisiMisi(): View
    {
        $page = Page::query()->firstOrCreate(['key' => 'visi-misi'], ['title' => 'Visi dan Misi', 'content' => '']);
        $this->authorize('update', $page);

        return view('admin.pages.form', ['page' => $page, 'heading' => 'Visi & Misi']);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->authorize('update', $page);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Media::delete($page->image);
            $data['image'] = Media::store($request->file('image'), 'pages');
        } else {
            unset($data['image']);
        }
        $page->update($data);

        return back()->with('status', 'Halaman berhasil diperbarui.');
    }
}
