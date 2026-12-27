<x-layouts.admin title="Edit Pengguna">
    <div class="max-w-3xl rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.users.update', $managedUser) }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                    <div>
                        <label for="name" class="font-label text-label-md text-light-on-surface">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $managedUser->name) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('name')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="font-label text-label-md text-light-on-surface">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $managedUser->email) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('email')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="font-label text-label-md text-light-on-surface">Kata Sandi (kosongkan saat edit jika tidak diubah)</label>
                        <input id="password" name="password" type="password" value="{{ old('password', $managedUser->password) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('password')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="role" class="font-label text-label-md text-light-on-surface">Role</label>
                        <select id="role" name="role" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role', $managedUser->role) === 'admin' ? 'selected' : '' }}>admin</option>
                            <option value="editor" {{ old('role', $managedUser->role) === 'editor' ? 'selected' : '' }}>editor</option>
                        </select>
                        @error('role')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Perbarui</button>
                <a href="{{ route('admin.users.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
