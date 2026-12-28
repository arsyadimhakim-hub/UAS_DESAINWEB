<x-layouts.admin title="Edit Startup Inkubator">
    <div class="max-w-3xl rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.startups.update', $startup) }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                    <div>
                        <label for="name" class="font-label text-label-md text-light-on-surface">Nama Startup</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $startup->name) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('name')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="font-label text-label-md text-light-on-surface">Slug (opsional, otomatis dari nama)</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $startup->slug) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('slug')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="founder" class="font-label text-label-md text-light-on-surface">Pendiri</label>
                        <input id="founder" name="founder" type="text" value="{{ old('founder', $startup->founder) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('founder')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="category" class="font-label text-label-md text-light-on-surface">Kategori</label>
                        <select id="category" name="category" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                            <option value="">Pilih Kategori</option>
                            <option value="Kuliner" {{ old('category', $startup->category) === 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="Fashion" {{ old('category', $startup->category) === 'Fashion' ? 'selected' : '' }}>Fashion</option>
                            <option value="Teknologi" {{ old('category', $startup->category) === 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                            <option value="Jasa" {{ old('category', $startup->category) === 'Jasa' ? 'selected' : '' }}>Jasa</option>
                            <option value="Kerajinan" {{ old('category', $startup->category) === 'Kerajinan' ? 'selected' : '' }}>Kerajinan</option>
                        </select>
                        @error('category')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="product_name" class="font-label text-label-md text-light-on-surface">Nama Produk</label>
                        <input id="product_name" name="product_name" type="text" value="{{ old('product_name', $startup->product_name) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('product_name')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="description" class="font-label text-label-md text-light-on-surface">Deskripsi</label>
                        <textarea id="description" name="description" rows="4" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">{{ old('description', $startup->description) ?? '' }}</textarea>
                        @error('description')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="font-label text-label-md text-light-on-surface">Status</label>
                        <select id="status" name="status" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                            <option value="">Pilih Status</option>
                            <option value="Ide" {{ old('status', $startup->status) === 'Ide' ? 'selected' : '' }}>Ide</option>
                            <option value="Berjalan" {{ old('status', $startup->status) === 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                            <option value="Berkembang" {{ old('status', $startup->status) === 'Berkembang' ? 'selected' : '' }}>Berkembang</option>
                        </select>
                        @error('status')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="website" class="font-label text-label-md text-light-on-surface">Website (opsional)</label>
                        <input id="website" name="website" type="url" value="{{ old('website', $startup->website) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('website')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="image" class="font-label text-label-md text-light-on-surface">Gambar Produk (JPG, PNG, WEBP maks. 2MB)</label>
                        @if ($startup->image)
                            <div class="mt-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($startup->image) }}" alt="{{ $startup->name }}" class="h-24 w-36 rounded border border-light-outline-variant/60 object-cover">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('image')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center gap-3">
                        <input id="is_featured" name="is_featured" type="checkbox" value="1" class="h-4 w-4 rounded border-light-outline-variant text-light-primary" {{ old('is_featured', $startup->is_featured) ? 'checked' : '' }}>
                        <label for="is_featured" class="font-label text-label-md text-light-on-surface">Unggulan</label>
                        @error('is_featured')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Perbarui</button>
                <a href="{{ route('admin.startups.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
