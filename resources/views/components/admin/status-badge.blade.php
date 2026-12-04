@props(['active' => true, 'on' => 'Aktif', 'off' => 'Disembunyikan'])

<span @class([
    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
    'bg-forest-100 text-forest-800' => $active,
    'bg-earth-100 text-earth-700' => ! $active,
])>{{ $active ? $on : $off }}</span>
