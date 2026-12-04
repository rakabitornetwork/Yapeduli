<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StatisticRequest;
use App\Models\Statistic;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StatisticController extends Controller
{
    public function index(): View
    {
        return view('admin.statistics.index', [
            'statistics' => Statistic::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.statistics.form', ['statistic' => new Statistic(['is_active' => true])]);
    }

    public function store(StatisticRequest $request): RedirectResponse
    {
        Statistic::query()->create($request->validated());

        return redirect()->route('admin.statistics.index')->with('status', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Statistic $statistic): View
    {
        return view('admin.statistics.form', ['statistic' => $statistic]);
    }

    public function update(StatisticRequest $request, Statistic $statistic): RedirectResponse
    {
        $statistic->update($request->validated());

        return redirect()->route('admin.statistics.index')->with('status', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Statistic $statistic): RedirectResponse
    {
        $statistic->delete();

        return redirect()->route('admin.statistics.index')->with('status', 'Statistik berhasil dihapus.');
    }
}
