<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->safe()->except(['website']));

        return redirect()->to(route('home').'#kontak')
            ->with('contact_status', 'Terima kasih! Pesan Anda telah kami terima dan akan segera kami tindak lanjuti.');
    }
}
