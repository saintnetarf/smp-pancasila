<x-layouts.admin :title="$item->exists?'Edit Agenda':'Tambah Agenda'" :heading="$item->exists?'Edit Agenda':'Tambah Agenda'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.events.update',$item) : route('admin.events.store') }}" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div><label class="block text-sm font-semibold text-navy-dark">Judul</label><input name="title" value="{{ old('title',$item->title) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Slug (opsional)</label><input name="slug" value="{{ old('slug',$item->slug) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Mulai</label><input type="datetime-local" name="starts_at" value="{{ old('starts_at', optional($item->starts_at)->format('Y-m-d\TH:i')) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
                <div><label class="block text-sm font-semibold text-navy-dark">Selesai</label><input type="datetime-local" name="ends_at" value="{{ old('ends_at', optional($item->ends_at)->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            </div>
            <div><label class="block text-sm font-semibold text-navy-dark">Lokasi</label><input name="location" value="{{ old('location',$item->location) }}" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Deskripsi</label><textarea name="description" rows="6" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">{{ old('description',$item->description) }}</textarea></div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$item->is_published)) class="rounded border-line"> Terbitkan</label>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.events.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
