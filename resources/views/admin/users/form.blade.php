<x-layouts.admin :title="$item->exists?'Edit Pengguna':'Tambah Pengguna'" :heading="$item->exists?'Edit Pengguna':'Tambah Pengguna'">
    <div class="max-w-3xl rounded-lg border border-line/70 bg-white p-6">
        <form method="POST" action="{{ $item->exists ? route('admin.users.update',$item) : route('admin.users.store') }}" class="space-y-5">
            @csrf @if($item->exists) @method('PUT') @endif
            <div><label class="block text-sm font-semibold text-navy-dark">Nama</label><input name="name" value="{{ old('name',$item->name) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Email</label><input type="email" name="email" value="{{ old('email',$item->email) }}" required class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            <div><label class="block text-sm font-semibold text-navy-dark">Peran</label>
                <select name="role" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm">
                    <option value="admin" @selected(old('role',$item->role)=='admin')>Admin</option>
                    <option value="editor" @selected(old('role',$item->role)=='editor')>Editor</option>
                </select>
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div><label class="block text-sm font-semibold text-navy-dark">Kata sandi {{ $item->exists ? '(kosongkan jika tidak diubah)' : '' }}</label><input type="password" name="password" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm" {{ $item->exists ? '' : 'required' }}></div>
                <div><label class="block text-sm font-semibold text-navy-dark">Konfirmasi kata sandi</label><input type="password" name="password_confirmation" class="mt-2 w-full rounded-md border border-line px-4 py-2.5 text-sm"></div>
            </div>
            <div class="flex gap-3"><button class="btn-primary">Simpan</button><a href="{{ route('admin.users.index') }}" class="inline-flex items-center rounded-md border border-line px-5 py-3 text-sm font-semibold text-muted">Batal</a></div>
        </form>
    </div>
</x-layouts.admin>
