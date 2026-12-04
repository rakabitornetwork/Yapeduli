<x-layouts.admin title="Detail Pesan">
    <x-admin.page-header :title="$message->subject ?: 'Pesan dari '.$message->name">
        <x-slot:actions>
            <x-admin.button :href="route('admin.messages.index')" variant="secondary" icon="arrow-left">Kembali</x-admin.button>
            <x-admin.button :href="'mailto:'.$message->email.'?subject='.rawurlencode('Re: '.($message->subject ?: 'Pesan Anda'))" icon="mail">Balas via Email</x-admin.button>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.card>
        <dl class="grid gap-4 border-b border-earth-100 pb-5 text-sm sm:grid-cols-3">
            <div><dt class="text-earth-500">Nama</dt><dd class="font-semibold text-forest-900">{{ $message->name }}</dd></div>
            <div><dt class="text-earth-500">Email</dt><dd class="font-semibold text-forest-900"><a href="mailto:{{ $message->email }}" class="hover:underline">{{ $message->email }}</a></dd></div>
            <div><dt class="text-earth-500">Telepon</dt><dd class="font-semibold text-forest-900">{{ $message->phone ?: '—' }}</dd></div>
            <div><dt class="text-earth-500">Diterima</dt><dd class="font-semibold text-forest-900">{{ $message->created_at->translatedFormat('l, d F Y H:i') }}</dd></div>
        </dl>
        <p class="pt-5 text-sm leading-relaxed whitespace-pre-line text-earth-900">{{ $message->message }}</p>
        <div class="mt-6 flex justify-end">
            <x-admin.delete-button :action="route('admin.messages.destroy', $message)" confirm="Hapus pesan ini?" label="Hapus Pesan" />
        </div>
    </x-admin.card>
</x-layouts.admin>
