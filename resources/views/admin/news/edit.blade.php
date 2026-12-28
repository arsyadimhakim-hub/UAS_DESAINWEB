<x-layouts.admin title="Edit Berita">
    <div class="max-w-3xl rounded-md border border-light-outline-variant/60 bg-light-surface p-6 shadow-sm">
        <form method="POST" action="{{ route('admin.news.update', $news) }}" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')
                    <div>
                        <label for="title" class="font-label text-label-md text-light-on-surface">Judul</label>
                        <input id="title" name="title" type="text" value="{{ old('title', $news->title) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('title')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slug" class="font-label text-label-md text-light-on-surface">Slug (opsional, otomatis dari judul)</label>
                        <input id="slug" name="slug" type="text" value="{{ old('slug', $news->slug) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('slug')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="excerpt" class="font-label text-label-md text-light-on-surface">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="4" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">{{ old('excerpt', $news->excerpt) ?? '' }}</textarea>
                        @error('excerpt')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="content" class="font-label text-label-md text-light-on-surface">Konten</label>
                        <textarea id="content" name="content" rows="4" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">{{ old('content', $news->content) ?? '' }}</textarea>
                        @error('content')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="image" class="font-label text-label-md text-light-on-surface">Gambar (JPG, PNG, WEBP maks. 2MB)</label>
                        @if ($news->image)
                            <div class="mt-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk(config('filesystems.default'))->url($news->image) }}" alt="{{ $news->title }}" class="h-24 w-36 rounded border border-light-outline-variant/60 object-cover">
                            </div>
                        @endif
                        <input id="image" name="image" type="file" accept="image/*" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('image')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="published_at" class="font-label text-label-md text-light-on-surface">Tanggal Publikasi</label>
                        <input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $news->published_at?->format('Y-m-d\TH:i')) }}" class="mt-2 w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md">
                        @error('published_at')<p class="mt-2 font-body text-body-sm text-light-error">{{ $message }}</p>@enderror
                    </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="inline-flex items-center rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary">Perbarui</button>
                <a href="{{ route('admin.news.index') }}" class="font-label text-label-lg text-light-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
