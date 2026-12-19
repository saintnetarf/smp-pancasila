<x-layouts.admin :title="$post->exists ? 'Edit Konten' : 'Tambah Konten'" :heading="$post->exists ? 'Edit Konten' : 'Tambah Konten'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @if($post->exists) @method('PUT') @endif
            <div>
                <label class="block text-sm font-semibold text-navy-dark">Judul</label>
                <input name="title" value="{{ old('title', $post->title) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-navy-dark">Tipe</label>
                    <select name="type" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">
                        <option value="berita" @selected(old('type', $post->type)=='berita')>Berita</option>
                        <option value="pengumuman" @selected(old('type', $post->type)=='pengumuman')>Pengumuman</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-navy-dark">Tanggal terbit</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy-dark">Slug (opsional)</label>
                <input name="slug" value="{{ old('slug', $post->slug) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm" placeholder="otomatis dari judul">
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy-dark">Gambar</label>
                @if($post->image)<img src="{{ \App\Support\Media::url($post->image) }}" alt="" class="mt-2 h-32 rounded-md object-cover">@endif
                <input type="file" name="image" accept="image/*" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy-dark">Ringkasan</label>
                <textarea name="excerpt" rows="3" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('excerpt', $post->excerpt) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-navy-dark">Isi</label>
                <textarea name="body" rows="10" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('body', $post->body) }}</textarea>
            </div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published)) class="rounded border-line"> Terbitkan</label>
            <div class="flex gap-3">
                <button class="btn-primary">Simpan</button>
                <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted hover:bg-surface-alt">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
