<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Support\VisitorStatistics;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(VisitorStatistics $statistics): View
    {
        return view('admin.visits.index', [
            'summary' => $statistics->summary(),
            'daily' => $statistics->daily(30),
            'breakdowns' => [
                'Sistem Operasi' => $statistics->top('os'),
                'Browser' => $statistics->top('browser'),
                'Perangkat' => $statistics->top('device'),
                'Sumber Kunjungan' => $statistics->top('referrer_host'),
            ],
            'visits' => Visit::query()->latest()->latest('id')->paginate(25),
        ]);
    }
}
