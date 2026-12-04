<x-layouts.admin title="Program Kerja">
    <x-admin.page-header title="Program Kerja / Pilar Kegiatan" description="Urutan tampil mengikuti kolom urutan (angka kecil tampil lebih dulu).">
        <x-slot:actions>
            <x-admin.button :href="route('admin.programs.create')" icon="plus">Tambah Program</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($programs->isEmpty())
        <x-admin.empty-state icon="sprout" title="Belum ada program" />
    @else
        <div class="overflow-hidden rounded-2xl border border-earth-200/70 bg-white shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-earth-50 text-xs tracking-wide text-earth-600 uppercase">
                    <tr><th class="px-5 py-3">#</th><th class="px-5 py-3">Program</th><th class="hidden px-5 py-3 md:table-cell">Status</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody class="divide-y divide-earth-100">
                    @foreach ($programs as $program)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-earth-500">{{ $program->sort_order }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($program->image_url)
                                        <img src="{{ $program->image_url }}" alt="" class="size-11 rounded-lg object-cover">
                                    @else
                                        <span class="grid size-11 place-items-center rounded-lg bg-forest-50 text-forest-700"><x-icon :name="$program->icon ?: 'leaf'" /></span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block font-semibold text-forest-900">{{ $program->title }}</span>
                                        <span class="line-clamp-1 text-earth-600">{{ $program->summary }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="hidden px-5 py-3 md:table-cell"><x-admin.status-badge :active="$program->is_active" /></td>
                            <td class="px-5 py-3">
                                <div class="flex justify-end gap-1">
                                    @if ($program->is_active)
                                        <a href="{{ route('programs.show', $program) }}" target="_blank" class="rounded-lg px-2.5 py-1.5 text-earth-600 hover:bg-earth-50" title="Lihat"><x-icon name="eye" class="size-4" /></a>
                                    @endif
                                    <x-admin.edit-link :href="route('admin.programs.edit', $program)" />
                                    <x-admin.delete-button :action="route('admin.programs.destroy', $program)" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.admin>
