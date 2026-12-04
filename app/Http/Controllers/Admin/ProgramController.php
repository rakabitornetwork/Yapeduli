<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramRequest;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.programs.index', [
            'programs' => Program::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program([
                'is_active' => true,
                'sort_order' => (int) Program::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        Program::query()->create([
            ...$request->safe()->except(['image', 'remove_image']),
            'image' => $this->syncImage($request, 'image', 'programs'),
        ]);

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', ['program' => $program]);
    }

    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $program->update([
            ...$request->safe()->except(['image', 'remove_image']),
            'image' => $this->syncImage($request, 'image', 'programs', $program->image),
        ]);

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deleteImage($program->image);
        $program->delete();

        return redirect()->route('admin.programs.index')->with('status', 'Program berhasil dihapus.');
    }
}
