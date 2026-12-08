@props(['summary'])

<dl {{ $attributes->merge(['class' => 'grid grid-cols-2 gap-3 lg:grid-cols-4']) }}>
    @foreach ($summary as $period)
        <div class="rounded-xl bg-forest-50 px-4 py-3">
            <dt class="text-xs font-semibold text-earth-600">{{ $period['label'] }}</dt>
            <dd class="mt-1 text-2xl font-bold text-forest-900">{{ number_format($period['visitors'], 0, ',', '.') }} <span class="text-xs font-medium text-earth-600">pengunjung</span></dd>
            <dd class="text-xs text-earth-600">{{ number_format($period['views'], 0, ',', '.') }} kali dilihat</dd>
        </div>
    @endforeach
</dl>
