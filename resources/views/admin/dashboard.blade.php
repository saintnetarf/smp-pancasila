<x-layouts.admin title="Dashboard" heading="Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($stats as $stat)
            <div class="rounded-lg border border-line/70 bg-white p-5">
                <p class="text-sm text-muted">{{ $stat['label'] }}</p>
                <p class="mt-2 font-serif text-3xl font-bold text-navy-dark">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8 rounded-lg border border-line/70 bg-white">
        <div class="border-b border-line/60 px-5 py-4">
            <h2 class="font-serif text-xl font-bold text-navy-dark">Konten Terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-surface text-left text-muted">
                    <tr><th class="px-5 py-3 font-semibold">Judul</th><th class="px-5 py-3 font-semibold">Tipe</th><th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3 font-semibold">Tanggal</th></tr>
                </thead>
                <tbody class="divide-y divide-line/60">
                    @forelse($latestPosts as $post)
                        <tr>
                            <td class="px-5 py-3 font-medium text-navy-dark">{{ $post->title }}</td>
                            <td class="px-5 py-3 capitalize">{{ $post->type }}</td>
                            <td class="px-5 py-3">{{ $post->is_published ? 'Terbit' : 'Draf' }}</td>
                            <td class="px-5 py-3 text-muted">{{ $post->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-muted">Belum ada konten.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
