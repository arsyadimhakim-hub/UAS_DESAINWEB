<x-layouts.admin title="Edit Program Studi">
    <div class="max-w-3xl rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.programs.update', $program) }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                    <div>
                        <label for="name" class="font-label text-label-md text-light-on-surface">Nama Program</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $program->name) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('name')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="font-label text-label-md text-light-on-surface">Slug (opsional, otomatis dari nama)</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $program->slug) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('slug')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="degree" class="font-label text-label-md text-light-on-surface">Jenjang</label>
                        <input id="degree" name="degree" type="text" value="{{ old('degree', $program->degree) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('degree')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="accreditation" class="font-label text-label-md text-light-on-surface">Akreditasi</label>
                        <input id="accreditation" name="accreditation" type="text" value="{{ old('accreditation', $program->accreditation) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('accreditation')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">{{ old('description', $program->description) ?? '' }}</textarea>
                        @error('description')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="image" class="font-label text-label-md text-light-on-surface">Gambar (JPG, PNG, WEBP maks. 2MB)</label>
                        @if ($program->image)
                            <div class="mt-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($program->image) }}" alt="{{ $program->name }}" class="h-24 w-36 rounded border border-light-outline-variant/60 object-cover">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('image')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Perbarui</button>
                <a href="{{ route('admin.programs.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
