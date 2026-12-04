<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Models\TeamMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.team-members.index', [
            'members' => TeamMember::query()->orderBy('sort_order')->orderBy('id')->get()->groupBy('group'),
        ]);
    }

    public function create(): View
    {
        return view('admin.team-members.form', [
            'member' => new TeamMember([
                'group' => 'pengurus',
                'is_active' => true,
                'sort_order' => (int) TeamMember::query()->max('sort_order') + 1,
            ]),
        ]);
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        TeamMember::query()->create([
            ...$request->safe()->except(['photo', 'remove_photo']),
            'photo' => $this->syncImage($request, 'photo', 'team'),
        ]);

        return redirect()->route('admin.team-members.index')->with('status', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('admin.team-members.form', ['member' => $teamMember]);
    }

    public function update(TeamMemberRequest $request, TeamMember $teamMember): RedirectResponse
    {
        $teamMember->update([
            ...$request->safe()->except(['photo', 'remove_photo']),
            'photo' => $this->syncImage($request, 'photo', 'team', $teamMember->photo),
        ]);

        return redirect()->route('admin.team-members.index')->with('status', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $this->deleteImage($teamMember->photo);
        $teamMember->delete();

        return redirect()->route('admin.team-members.index')->with('status', 'Pengurus berhasil dihapus.');
    }
}
