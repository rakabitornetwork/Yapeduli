<x-layouts.admin :title="$statistic->exists ? 'Ubah Statistik' : 'Tambah Statistik'">
    <x-admin.page-header :title="$statistic->exists ? 'Ubah Statistik' : 'Tambah Statistik'" />

    <form method="POST" action="{{ $statistic->exists ? route('admin.statistics.update', $statistic) : route('admin.statistics.store') }}" class="space-y-6">
        @csrf
        @if ($statistic->exists) @method('PUT') @endif

        <x-admin.card>
            <div class="grid gap-5 md:grid-cols-3">
                <x-admin.input name="value" label="Angka" :value="$statistic->value" required help="Contoh: 1.250" />
                <x-admin.input name="suffix" label="Akhiran" :value="$statistic->suffix" help="Contoh: +, ha, kg" />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$statistic->sort_order ?? 0" />
                <x-admin.input name="label" label="Keterangan" :value="$statistic->label" required class="md:col-span-3" help="Contoh: Pohon ditanam" />
                <x-admin.icon-picker :value="$statistic->icon ?: 'tree'" class="md:col-span-3" />
                <x-admin.toggle name="is_active" label="Tampilkan di website" :checked="$statistic->is_active" class="md:col-span-3" />
            </div>
        </x-admin.card>

        <div class="flex justify-end gap-2">
            <x-admin.button :href="route('admin.statistics.index')" variant="secondary">Batal</x-admin.button>
            <x-admin.button icon="check">Simpan</x-admin.button>
        </div>
    </form>
</x-layouts.admin>
