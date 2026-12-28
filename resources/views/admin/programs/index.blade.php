<x-layouts.admin title="Program Studi">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex w-full max-w-md items-center gap-3">
            <input type="text" name="q" value="{{ $search ?? request('q') }}" placeholder="Cari program studi..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
            <button type="submit" class="inline-flex items-center rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary">Cari</button>
        </form>
        <a href="{{ route(request()->route()->getName() ? str_replace('.index','.create',request()->route()->getName()) : '#') }}" class="inline-flex items-center justify-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Tambah</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant/60 text-left">
            <thead class="bg-light-surface-container-low">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Program</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jenjang</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Akreditasi</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant/60">
                @forelse ($items as $item)
                    <tr>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->name, 60) }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->degree, 60) }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->accreditation, 60) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.programs.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.programs.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-layouts.admin>
