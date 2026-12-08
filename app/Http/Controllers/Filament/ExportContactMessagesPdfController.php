<?php

namespace App\Http\Controllers\Filament;

use App\Models\ContactMessage;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class ExportContactMessagesPdfController
{
    public function __invoke(): Response
    {
        $messages = ContactMessage::query()
            ->latest('created_at')
            ->get();

        return Pdf::loadView('filament.exports.contact-messages', [
            'messages' => $messages,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'portrait')
            ->download('messages-contact-' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }
}
