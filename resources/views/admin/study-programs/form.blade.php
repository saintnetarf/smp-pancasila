<x-layouts.admin :title="$item->exists?'Edit Jurusan':'Tambah Jurusan'" :heading="$item->exists?'Edit Jurusan':'Tambah Jurusan'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.study-programs.update',$item) : route('admin.study-programs.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div><label class="block text-sm font-semibold text-navy-dark">Nama</label><input name="name" value="{{ old('name',$item->name) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Deskripsi</label><textarea name="description" rows="4" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('description',$item->description) }}</textarea></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Gambar</label>@if($item->image)<img src="{{ \App\Support\Media::url($item->image) }}" alt="" class="mt-2 h-32 rounded-md object-cover">@endif<input type="file" name="image" accept="image/*" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
