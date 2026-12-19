<x-layouts.admin :title="$item->exists?'Edit Testimoni':'Tambah Testimoni'" :heading="$item->exists?'Edit Testimoni':'Tambah Testimoni'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.testimonials.update',$item) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Nama</label><input name="name" value="{{ old('name',$item->name) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
                <div><label class="block text-sm font-semibold text-navy-dark">Peran</label><input name="role" value="{{ old('role',$item->role) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm" placeholder="Orang Tua Siswa / Alumni"></div>
            </div>
            <div><label class="block text-sm font-semibold text-navy-dark">Isi testimoni</label><textarea name="content" rows="4" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('content',$item->content) }}</textarea></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Foto</label>@if($item->photo)<img src="{{ \App\Support\Media::url($item->photo) }}" alt="" class="mt-2 h-32 rounded-md object-cover">@endif<input type="file" name="photo" accept="image/*" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="is_active" value="1" @checked(old('is_active',$item->is_active)) class="rounded border-line"> Aktif</label>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
