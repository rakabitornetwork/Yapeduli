<x-layouts.admin title="Statistik Dampak">
    <x-admin.page-header title="Statistik / Dampak" description="Angka pencapaian yayasan. Section ini hanya tampil di website bila ada statistik aktif.">
        <x-slot:actions>
            <x-admin.button :href="route('admin.statistics.create')" icon="plus">Tambah Statistik</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($statistics->isEmpty())
        <x-admin.empty-state icon="chart" title="Belum ada statistik" description="Tambahkan angka pencapaian nyata, misalnya jumlah pohon ditanam atau relawan yang terlibat.">
            <x-admin.button :href="route('admin.statistics.create')" icon="plus">Tambah Statistik</x-admin.button>
        </x-admin.empty-state>
    @else
        <div class="overflow-hidden rounded-2xl border border-earth-200/70 bg-white shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-earth-50 text-xs tracking-wide text-earth-600 uppercase">
                    <tr><th class="px-5 py-3">Statistik</th><th class="px-5 py-3">Urutan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-earth-100">
                    @foreach ($statistics as $statistic)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-9 place-items-center rounded-lg bg-forest-50 text-forest-700"><x-icon :name="$statistic->icon ?: 'chart'" class="size-4.5" /></span>
                                    <span><span class="block font-bold text-forest-900">{{ $statistic->value }}{{ $statistic->suffix }}</span><span class="text-earth-600">{{ $statistic->label }}</span></span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-earth-700">{{ $statistic->sort_order }}</td>
                            <td class="px-5 py-3"><x-admin.status-badge :active="$statistic->is_active" /></td>
                            <td class="px-5 py-3"><div class="flex justify-end gap-1"><x-admin.edit-link :href="route('admin.statistics.edit', $statistic)" /><x-admin.delete-button :action="route('admin.statistics.destroy', $statistic)" /></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.admin>
