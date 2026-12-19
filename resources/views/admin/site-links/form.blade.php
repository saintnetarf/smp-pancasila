<x-layouts.admin :title="$item->exists?'Edit Tautan':'Tambah Tautan'" :heading="$item->exists?'Edit Tautan':'Tambah Tautan'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.site-links.update',$item) : route('admin.site-links.store') }}" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div><label class="block text-sm font-semibold text-navy-dark">Label</label><input name="label" value="{{ old('label',$item->label) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">URL</label><input name="url" value="{{ old('url',$item->url) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Kategori</label><input name="category" value="{{ old('category',$item->category ?? 'sistem-informasi') }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
                <div><label class="block text-sm font-semibold text-navy-dark">Urutan</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order',$item->sort_order ?? 0) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            </div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active)) class="rounded border-line"> Aktif</label>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
