<x-layouts.admin title="Agenda Kegiatan" heading="Agenda Kegiatan">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><a href="{{ route('admin.events.create') }}" class="btn-primary">Tambah Agenda</a></div>
        <form method="GET" action="{{ route('admin.events.index') }}" class="flex gap-2">
            <input name="q" value="{{ $q ?? '' }}" placeholder="Cari agenda..." class="rounded-md border border-line px-3 py-2 text-sm">
            <button class="rounded-md border border-line px-3 py-2 text-sm font-semibold text-muted hover:bg-surface-alt">Cari</button>
        </form>
    </div>
    <div class="overflow-x-auto rounded-lg border border-line/70 bg-white"><table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Mulai</th><th class="px-4 py-3">Lokasi</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-line/60">@forelse($items as $item)<tr>
            <td class="px-4 py-3 font-medium text-navy-dark">{{ $item->title }}</td>
            <td class="px-4 py-3 text-muted">{{ $item->starts_at->format('d M Y H:i') }}</td>
            <td class="px-4 py-3 text-muted">{{ $item->location }}</td>
            <td class="px-4 py-3">{{ $item->is_published ? 'Terbit' : 'Draf' }}</td>
            <td class="px-4 py-3"><div class="flex gap-3"><a href="{{ route('admin.events.edit',$item) }}" class="font-semibold text-navy hover:text-gold">Edit</a><form method="POST" action="{{ route('admin.events.destroy',$item) }}" onsubmit="return confirm('Hapus agenda ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Hapus</button></form></div></td>
        </tr>@empty<tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada data.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.admin>
