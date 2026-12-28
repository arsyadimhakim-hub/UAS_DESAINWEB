<x-layouts.admin title="Edit Fasilitas">
    <div class="max-w-3xl rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.facilities.update', $facility) }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                    <div>
                        <label for="name" class="font-label text-label-md text-light-on-surface">Nama Fasilitas</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $facility->name) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('name')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">{{ old('description', $facility->description) ?? '' }}</textarea>
                        @error('description')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="image" class="font-label text-label-md text-light-on-surface">Gambar (JPG, PNG, WEBP maks. 2MB)</label>
                        @if ($facility->image)
                            <div class="mt-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($facility->image) }}" alt="{{ $facility->name }}" class="h-24 w-36 rounded border border-light-outline-variant/60 object-cover">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('image')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Perbarui</button>
                <a href="{{ route('admin.facilities.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
