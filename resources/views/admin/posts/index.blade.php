<x-layouts.admin title="Berita & Pengumuman" heading="Berita & Pengumuman">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex gap-2 text-sm">
            <a href="{{ route('admin.posts.index') }}" class="rounded-md px-3 py-2 {{ !$type ? 'bg-navy-dark text-white' : 'bg-white border border-line text-muted' }}">Semua</a>
            <a href="{{ route('admin.posts.index', ['type'=>'berita']) }}" class="rounded-md px-3 py-2 {{ $type==='berita' ? 'bg-navy-dark text-white' : 'bg-white border border-line text-muted' }}">Berita</a>
            <a href="{{ route('admin.posts.index', ['type'=>'pengumuman']) }}" class="rounded-md px-3 py-2 {{ $type==='pengumuman' ? 'bg-navy-dark text-white' : 'bg-white border border-line text-muted' }}">Pengumuman</a>
        </div>
        <a href="{{ route('admin.posts.create', ['type' => $type ?: 'berita']) }}" class="btn-primary">Tambah Konten</a>
    </div>
    <form method="GET" action="{{ route('admin.posts.index') }}" class="mb-4 flex gap-2">
        @if($type)<input type="hidden" name="type" value="{{ $type }}">@endif
        <input name="q" value="{{ $q ?? '' }}" placeholder="Cari judul/ringkasan..." class="w-full max-w-sm rounded-md border border-line px-3 py-2 text-sm">
        <button class="rounded-md border border-line px-3 py-2 text-sm font-semibold text-muted hover:bg-surface-alt">Cari</button>
    </form>
    <div class="overflow-x-auto rounded-lg border border-line/70 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-surface text-left text-muted"><tr><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Tipe</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Aksi</th></tr></thead>
            <tbody class="divide-y divide-line/60">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-4 py-3 font-medium text-navy-dark">{{ $post->title }}</td>
                        <td class="px-4 py-3 capitalize">{{ $post->type }}</td>
                        <td class="px-4 py-3">{{ $post->is_published ? 'Terbit' : 'Draf' }}</td>
                        <td class="px-4 py-3 text-muted">{{ optional($post->published_at)->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-3">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-navy hover:text-gold">Edit</a>
                                <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus konten ini?')">@csrf @method('DELETE')<button class="font-semibold text-red-600 hover:underline">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
</x-layouts.admin>
