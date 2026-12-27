<x-layouts.admin title="Startup Inkubator">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex w-full max-w-md items-center gap-3">
            <input type="text" name="q" value="{{ $search ?? request('q') }}" placeholder="Cari startup inkubator..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
            <button type="submit" class="inline-flex items-center rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary">Cari</button>
        </form>
        <a href="{{ route(request()->route()->getName() ? str_replace('.index','.create',request()->route()->getName()) : '#') }}" class="inline-flex items-center justify-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Tambah</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant/60 text-left">
            <thead class="bg-light-surface-container-low">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">name</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">category</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">status</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">founder</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant/60">
                @forelse ($startups as $item)
                    <tr>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->name, 60) }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->category, 60) }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->status, 60) }}</td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit((string) $item->founder, 60) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.startups.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.startups.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $startups->links() }}</div>
</x-layouts.admin>
