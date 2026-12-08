@props(['daily'])

@php $peak = max(1, $daily->max('visitors')); @endphp

<figure {{ $attributes }}>
    <div class="flex h-32 items-end gap-0.5 border-b border-earth-200" role="img" aria-label="Grafik pengunjung per hari, tertinggi {{ $daily->max('visitors') }}">
        @foreach ($daily as $day)
            <div class="flex h-full flex-1 items-end" title="{{ $day['date']->translatedFormat('d M') }}: {{ $day['visitors'] }} pengunjung, {{ $day['views'] }} kali dilihat">
                <div class="w-full rounded-t bg-forest-600 hover:bg-sun-500" style="height: {{ $day['visitors'] / $peak * 100 }}%"></div>
            </div>
        @endforeach
    </div>
    <figcaption class="mt-1.5 flex justify-between text-xs text-earth-500">
        <span>{{ $daily->first()['date']->translatedFormat('d M') }}</span>
        <span>Pengunjung per hari (tertinggi {{ $daily->max('visitors') }})</span>
        <span>{{ $daily->last()['date']->translatedFormat('d M') }}</span>
    </figcaption>
</figure>
