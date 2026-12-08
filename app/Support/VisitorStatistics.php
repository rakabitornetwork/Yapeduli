<?php

namespace App\Support;

use App\Models\Visit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class VisitorStatistics
{
    /**
     * Page views and unique visitors for the headline periods.
     *
     * @return array<string, array{label: string, views: int, visitors: int}>
     */
    public function summary(): array
    {
        $periods = [
            'today' => ['Hari Ini', 1],
            'week' => ['7 Hari Terakhir', 7],
            'month' => ['30 Hari Terakhir', 30],
            'all' => ['Total ('.Visit::RETENTION_MONTHS.' Bulan)', null],
        ];

        return array_map(function (array $period): array {
            [$label, $days] = $period;

            $totals = Visit::query()
                ->when($days, fn ($query, int $days) => $query->where('visit_date', '>=', $this->startDate($days)))
                ->selectRaw('count(*) as views, count(distinct visitor_hash) as visitors')
                ->toBase()
                ->first();

            return ['label' => $label, 'views' => (int) $totals->views, 'visitors' => (int) $totals->visitors];
        }, $periods);
    }

    /**
     * One entry per day, including days without visits.
     *
     * @return Collection<int, array{date: Carbon, views: int, visitors: int}>
     */
    public function daily(int $days): Collection
    {
        $rows = Visit::query()
            ->where('visit_date', '>=', $this->startDate($days))
            ->selectRaw('visit_date, count(*) as views, count(distinct visitor_hash) as visitors')
            ->groupBy('visit_date')
            ->toBase()
            ->get()
            ->keyBy('visit_date');

        return collect(range($days - 1, 0))->map(function (int $daysAgo) use ($rows): array {
            $date = now(Visit::TIMEZONE)->subDays($daysAgo);
            $row = $rows->get($date->toDateString());

            return ['date' => $date, 'views' => (int) ($row->views ?? 0), 'visitors' => (int) ($row->visitors ?? 0)];
        });
    }

    /**
     * The most common values of a column over the last 30 days.
     *
     * @param  'os'|'browser'|'device'|'referrer_host'  $column
     * @return Collection<string, int>
     */
    public function top(string $column, int $limit = 6): Collection
    {
        return Visit::query()
            ->where('visit_date', '>=', $this->startDate(30))
            ->whereNotNull($column)
            ->selectRaw("{$column} as name, count(*) as total")
            ->groupBy($column)
            ->orderByDesc('total')
            ->limit($limit)
            ->toBase()
            ->pluck('total', 'name');
    }

    private function startDate(int $days): string
    {
        return now(Visit::TIMEZONE)->subDays($days - 1)->toDateString();
    }
}
