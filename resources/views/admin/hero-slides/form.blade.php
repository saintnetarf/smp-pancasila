<x-layouts.admin :title="$item->exists?'Edit Slide':'Tambah Slide'" :heading="$item->exists?'Edit Slide':'Tambah Slide'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.hero-slides.update',$item) : route('admin.hero-slides.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div><label class="block text-sm font-semibold text-navy-dark">Judul</label><input name="title" value="{{ old('title',$item->title) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Deskripsi</label><textarea name="description" rows="3" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('description',$item->description) }}</textarea></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Gambar</label>@if($item->image)<img src="{{ \App\Support\Media::url($item->image) }}" alt="" class="mt-2 h-32 rounded-md object-cover">@endif<input type="file" name="image" accept="image/*" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm" {{ $item->exists ? '' : 'required' }}></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Teks tombol</label><input name="button_text" value="{{ old('button_text',$item->button_text) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
                <div><label class="block text-sm font-semibold text-navy-dark">URL tombol</label><input name="button_url" value="{{ old('button_url',$item->button_url) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Urutan</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
                <label class="mt-8 flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active)) class="rounded border-line"> Aktif</label>
            </div>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
