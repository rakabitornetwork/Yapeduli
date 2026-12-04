<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function show(Program $program): View
    {
        abort_unless($program->is_active, 404);

        return view('public.programs.show', [
            'program' => $program,
            'otherPrograms' => Program::query()->visible()->whereKeyNot($program->getKey())->limit(4)->get(),
        ]);
    }
}
