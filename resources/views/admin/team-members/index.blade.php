<x-layouts.admin title="Pengurus">
    <x-admin.page-header title="Struktur Pengurus" description="Profil Pembina, Pengawas, Pengurus Inti, dan Bidang/Divisi.">
        <x-slot:actions>
            <x-admin.button :href="route('admin.team-members.create')" icon="plus">Tambah Pengurus</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    @if ($members->isEmpty())
        <x-admin.empty-state icon="users" title="Belum ada data pengurus" />
    @else
        <div class="space-y-6">
            @foreach (\App\Models\TeamMember::GROUPS as $groupKey => $groupLabel)
                @continue(! $members->has($groupKey))
                <x-admin.card :title="$groupLabel">
                    <ul class="divide-y divide-earth-100">
                        @foreach ($members[$groupKey] as $member)
                            <li class="flex items-center gap-4 py-3">
                                @if ($member->photo_url)
                                    <img src="{{ $member->photo_url }}" alt="" class="size-11 rounded-full object-cover">
                                @else
                                    <span class="grid size-11 place-items-center rounded-full bg-forest-100 text-sm font-bold text-forest-800">{{ $member->initials }}</span>
                                @endif
                                <span class="min-w-0 flex-1">
                                    <span class="block font-semibold text-forest-900">{{ $member->name }}</span>
                                    <span class="block truncate text-sm text-earth-600">{{ $member->position }}</span>
                                </span>
                                <span class="hidden text-xs text-earth-500 sm:inline">Urutan {{ $member->sort_order }}</span>
                                <x-admin.status-badge :active="$member->is_active" />
                                <x-admin.edit-link :href="route('admin.team-members.edit', $member)" />
                                <x-admin.delete-button :action="route('admin.team-members.destroy', $member)" />
                            </li>
                        @endforeach
                    </ul>
                </x-admin.card>
            @endforeach
        </div>
    @endif
</x-layouts.admin>
