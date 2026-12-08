<x-layouts.admin title="Statistik Pengunjung">
    <x-admin.page-header title="Statistik Pengunjung" description="Kunjungan ke landing page. Bot dan admin yang sedang login tidak dihitung." />

    <x-admin.card>
        <x-admin.visit-summary :summary="$summary" />
        <x-admin.visit-chart :daily="$daily" class="mt-6" />
    </x-admin.card>

    @php
        $iconTypes = ['Sistem Operasi' => 'os', 'Browser' => 'browser', 'Perangkat' => 'device', 'Sumber Kunjungan' => 'source'];
        $barColors = [
            'Sistem Operasi' => 'bg-forest-600',
            'Browser' => 'bg-sea-500',
            'Perangkat' => 'bg-sun-500',
            'Sumber Kunjungan' => 'bg-[#7c6fd6]',
        ];
    @endphp

    <div class="mt-6 grid gap-6 sm:grid-cols-2">
        @foreach ($breakdowns as $title => $items)
            <x-admin.card :title="$title" description="30 hari terakhir" class="min-w-0">
                @forelse ($items as $name => $total)
                    <div class="mb-3 last:mb-0">
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="flex min-w-0 items-center gap-2 font-medium text-forest-900">
                                <x-admin.visit-icon :type="$iconTypes[$title]" :value="$name" />
                                <span class="truncate">{{ $name }}</span>
                            </span>
                            <span class="shrink-0 text-earth-600">{{ $total }}</span>
                        </div>
                        <div class="mt-1 h-1.5 rounded-full bg-earth-100">
                            <div class="h-full rounded-full {{ $barColors[$title] }}" style="width: {{ $total / $items->max() * 100 }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-earth-600">Belum ada data.</p>
                @endforelse
            </x-admin.card>
        @endforeach
    </div>

    <x-admin.card title="Rincian Kunjungan" description="Waktu dalam WIB. Data lebih dari {{ \App\Models\Visit::RETENTION_MONTHS }} bulan dihapus otomatis." class="mt-6 min-w-0">
        @if ($visits->isEmpty())
            <p class="text-sm text-earth-600">Belum ada kunjungan tercatat.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead class="border-b border-earth-200 text-xs text-earth-600 uppercase">
                        <tr>
                            @foreach (['Waktu', 'Alamat IP', 'Sistem Operasi', 'Browser', 'Perangkat', 'Bahasa', 'Sumber'] as $heading)
                                <th scope="col" class="py-2 pr-5 font-semibold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-earth-100">
                        @foreach ($visits as $visit)
                            <tr title="{{ $visit->user_agent }}">
                                <td class="py-2.5 pr-5">{{ $visit->created_at->timezone(\App\Models\Visit::TIMEZONE)->translatedFormat('d M Y, H:i') }}</td>
                                <td class="py-2.5 pr-5 font-mono text-forest-900">{{ $visit->ip_address }}</td>
                                <td class="py-2.5 pr-5">
                                    <span class="flex items-center gap-2"><x-admin.visit-icon type="os" :value="$visit->os" />{{ $visit->os }}</span>
                                </td>
                                <td class="py-2.5 pr-5">
                                    <span class="flex items-center gap-2"><x-admin.visit-icon type="browser" :value="$visit->browser" />{{ $visit->browser }}</span>
                                </td>
                                <td class="py-2.5 pr-5">
                                    <span class="flex items-center gap-2"><x-admin.visit-icon type="device" :value="$visit->device" />{{ $visit->device }}</span>
                                </td>
                                <td class="py-2.5 pr-5">{{ $visit->language ?? '—' }}</td>
                                <td class="max-w-56 truncate py-2.5 pr-5" title="{{ $visit->referrer }}"><span class="flex items-center gap-2"><x-admin.visit-icon type="source" :value="(string) $visit->referrer_host" />{{ $visit->referrer_host ?? 'Langsung' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $visits->links() }}</div>
        @endif
    </x-admin.card>
</x-layouts.admin>
