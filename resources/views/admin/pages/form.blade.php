<x-layouts.admin :title="$heading" :heading="$heading">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div><label class="block text-sm font-semibold text-navy-dark">Judul</label><input name="title" value="{{ old('title',$page->title) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Gambar (opsional)</label>@if($page->image)<img src="{{ \App\Support\Media::url($page->image) }}" alt="" class="mt-2 h-32 rounded-md object-cover">@endif<input type="file" name="image" accept="image/*" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Konten</label><textarea name="content" rows="14" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm font-mono text-[13px]">{{ old('content',$page->content) }}</textarea><p class="mt-2 text-xs text-muted">Untuk Visi & Misi, gunakan format "Visi:" lalu baris visi, kemudian "Misi:" dan daftar baris/nomor misi.</p></div>
            <button class="btn-primary">Simpan</button>
        </form>
    </div>
</x-layouts.admin>
