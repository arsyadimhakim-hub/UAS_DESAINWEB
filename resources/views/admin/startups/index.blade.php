@php use Illuminate\Support\Facades\Storage; use Illuminate\Support\Str; @endphp
<x-layouts.admin title="Startup Inkubator">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <form method="GET" class="flex w-full max-w-md items-center gap-3">
            <input type="text" name="q" value="{{ $search ?? request('q') }}" placeholder="Cari nama startup, produk, atau pendiri..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
            <button type="submit" class="inline-flex items-center rounded border border-light-outline-variant bg-light-surface px-4 py-2.5 font-label text-label-lg text-light-primary">Cari</button>
        </form>
        <a href="{{ route('admin.startups.create') }}" class="inline-flex items-center justify-center rounded bg-light-primary px-4 py-2.5 font-label text-label-lg text-light-on-primary">Tambah Startup</a>
    </div>
    <div class="mt-6 overflow-x-auto rounded-md border border-light-outline-variant/60 bg-light-surface shadow-sm">
        <table class="min-w-full divide-y divide-light-outline-variant/60 text-left">
            <thead class="bg-light-surface-container-low">
                <tr>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Gambar</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Startup & Produk</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kategori</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Pendiri</th>
                    <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant/60">
                @forelse ($startups as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <img src="{{ $item->image ? Storage::disk(config('filesystems.default'))->url($item->image) : asset('images/startup_batik.jpg') }}" alt="{{ $item->name }}" class="h-11 w-16 rounded object-cover">
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-label text-label-md text-light-on-surface">{{ Str::limit((string) $item->name, 45) }}</span>
                                @if ($item->is_featured)
                                    <span class="inline-flex items-center rounded-full bg-navy px-2.5 py-0.5 font-label text-label-sm text-light-secondary">Unggulan</span>
                                @endif
                            </div>
                            <p class="font-body text-body-sm text-light-on-surface-variant">{{ Str::limit((string) $item->product_name, 50) }}</p>
                        </td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ $item->category }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center rounded-full {{ $item->status === 'Berkembang' ? 'bg-success-container text-on-success-container' : ($item->status === 'Berjalan' ? 'bg-warning-container text-on-warning-container' : 'bg-light-primary-container text-light-on-primary-container') }} px-3 py-1 font-label text-label-sm">{{ $item->status }}</span>
                        </td>
                        <td class="px-4 py-3 font-body text-body-md text-light-on-surface-variant">{{ Str::limit((string) $item->founder, 40) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.startups.edit', $item) }}" class="font-label text-label-md text-light-primary hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.startups.destroy', $item) }}" onsubmit="return confirm('Hapus data startup ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center font-body text-body-md text-light-on-surface-variant">Belum ada data startup.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $startups->links() }}</div>
</x-layouts.admin>
