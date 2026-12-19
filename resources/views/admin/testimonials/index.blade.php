<x-layouts.admin title="Testimoni" heading="Testimoni">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><a href="{{ route('admin.testimonials.create') }}" class="btn-primary">Tambah Testimoni</a></div>
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex gap-2">
            <input name="q" value="{{ $q ?? '' }}" placeholder="Cari nama..." class="rounded-md border border-line px-3 py-2 text-sm">
            <button class="rounded-md border border-line px-3 py-2 text-sm font-semibold text-muted hover:bg-surface-alt">Cari</button>
        </form>
    </div>
    <div class="overflow-x-auto rounded-lg border border-line/70 bg-white"><table class="min-w-full text-sm">
        <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Peran</th><th class="px-4 py-3">Aktif</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y divide-line/60">@forelse($items as $item)<tr>
            <td class="px-4 py-3 font-medium text-navy-dark">{{ $item->name }}</td>
            <td class="px-4 py-3 text-muted">{{ $item->role }}</td>
            <td class="px-4 py-3">{{ $item->is_active ? 'Ya' : 'Tidak' }}</td>
            <td class="px-4 py-3"><div class="flex gap-3"><a href="{{ route('admin.testimonials.edit',$item) }}" class="font-semibold text-navy hover:text-gold">Edit</a><form method="POST" action="{{ route('admin.testimonials.destroy',$item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Hapus</button></form></div></td>
        </tr>@empty<tr><td colspan="4" class="px-4 py-8 text-center text-muted">Belum ada data.</td></tr>@endforelse</tbody>
    </table></div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.admin>
