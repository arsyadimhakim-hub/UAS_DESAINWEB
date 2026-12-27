<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesUniqueSlug;
use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStartupRequest;
use App\Http\Requests\Admin\UpdateStartupRequest;
use App\Models\Startup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StartupController extends Controller
{
    use GeneratesUniqueSlug;
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Startup::class);

        $search = $request->string('q')->toString();

        $startups = Startup::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->whereLike('name', "%{$search}%")
                        ->orWhereLike('founder', "%{$search}%")
                        ->orWhereLike('product_name', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.startups.index', [
            'startups' => $startups,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Startup::class);

        return view('admin.startups.create');
    }

    public function store(StoreStartupRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Startup::class, $data['slug'] ?? $data['name']);
        $data['user_id'] = $request->user()->id;
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'startups');
        }

        Startup::create($data);

        return redirect()->route('admin.startups.index')->with('status', 'Startup berhasil ditambahkan.');
    }

    public function edit(Startup $startup): View
    {
        $this->authorize('update', $startup);

        return view('admin.startups.edit', [
            'startup' => $startup,
        ]);
    }

    public function update(UpdateStartupRequest $request, Startup $startup): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Startup::class, $data['slug'] ?? $data['name'], $startup->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $this->deleteImage($startup->image);
            $data['image'] = $this->storeImage($request->file('image'), 'startups');
        } else {
            unset($data['image']);
        }

        $startup->update($data);

        return redirect()->route('admin.startups.index')->with('status', 'Startup berhasil diperbarui.');
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        $this->authorize('delete', $startup);

        $this->deleteImage($startup->image);
        $startup->delete();

        return redirect()->route('admin.startups.index')->with('status', 'Startup berhasil dihapus.');
    }
}
