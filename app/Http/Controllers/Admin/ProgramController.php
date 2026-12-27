<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GeneratesUniqueSlug;
use App\Http\Controllers\Admin\Concerns\HandlesImageUpload;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use GeneratesUniqueSlug;
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Program::class);

        $search = $request->string('q')->toString();

        $items = Program::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->whereLike('name', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.programs.index', [
            'items' => $items,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Program::class);

        return view('admin.programs.create');
    }

    public function store(StoreProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Program::class, $data['slug'] ?? $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'), 'programs');
        }

        Program::create($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        $this->authorize('update', $program);

        return view('admin.programs.edit', [
            'program' => $program,
        ]);
    }

    public function update(UpdateProgramRequest $request, Program $program): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->makeUniqueSlug(Program::class, $data['slug'] ?? $data['name'], $program->id);

        if ($request->hasFile('image')) {
            $this->deleteImage($program->image);
            $data['image'] = $this->storeImage($request->file('image'), 'programs');
        } else {
            unset($data['image']);
        }

        $program->update($data);

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        $this->deleteImage($program->image);
        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
