<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Post::class);
        $type = request('type');
        $q = trim((string) request('q', ''));
        $query = Post::query()->latest();
        if (in_array($type, ['berita', 'pengumuman'], true)) {
            $query->where('type', $type);
        }
        if ($q !== '') {
            $query->where(function ($builder) use ($q) {
                $builder->whereLike('title', "%{$q}%")->orWhereLike('excerpt', "%{$q}%");
            });
        }

        return view('admin.posts.index', [
            'posts' => $query->paginate(10)->withQueryString(),
            'type' => $type,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Post::class);

        return view('admin.posts.form', ['post' => new Post(['type' => request('type', 'berita'), 'is_published' => true])]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $this->authorize('create', Post::class);
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'posts');
        }
        Post::query()->create($data);

        return redirect()->route('admin.posts.index', ['type' => $data['type']])->with('status', 'Konten berhasil disimpan.');
    }

    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);
        $data = $request->validated();
        if ($request->hasFile('image')) {
            Media::delete($post->image);
            $data['image'] = Media::store($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }
        $post->update($data);

        return redirect()->route('admin.posts.index', ['type' => $post->type])->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $type = $post->type;
        Media::delete($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index', ['type' => $type])->with('status', 'Konten berhasil dihapus.');
    }
}
