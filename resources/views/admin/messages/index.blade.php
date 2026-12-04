<x-layouts.admin title="Pesan Masuk">
    <x-admin.page-header title="Pesan Masuk" description="Pesan dari formulir kontak di halaman utama." />

    @if ($messages->isEmpty())
        <x-admin.empty-state icon="inbox" title="Belum ada pesan" />
    @else
        <div class="overflow-hidden rounded-2xl border border-earth-200/70 bg-white shadow-xs">
            <ul class="divide-y divide-earth-100">
                @foreach ($messages as $message)
                    <li class="flex items-center gap-2 pr-3">
                        <a href="{{ route('admin.messages.show', $message) }}" class="flex min-w-0 flex-1 items-start gap-3 px-5 py-4 hover:bg-earth-50">
                            <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-sun-500' => ! $message->read_at, 'bg-earth-200' => $message->read_at])></span>
                            <span class="min-w-0 flex-1">
                                <span @class(['block truncate text-sm text-forest-900', 'font-bold' => ! $message->read_at, 'font-medium' => $message->read_at])>{{ $message->name }} <span class="font-normal text-earth-500">&lt;{{ $message->email }}&gt;</span></span>
                                <span class="block truncate text-sm text-earth-700">{{ $message->subject ?: 'Tanpa subjek' }} — <span class="text-earth-500">{{ $message->message }}</span></span>
                            </span>
                            <span class="text-xs whitespace-nowrap text-earth-500">{{ $message->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </a>
                        <x-admin.delete-button :action="route('admin.messages.destroy', $message)" confirm="Hapus pesan ini?" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $messages->links() }}</div>
    @endif
</x-layouts.admin>
