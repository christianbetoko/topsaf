<?php

namespace App\Http\Controllers\Filament;

use App\Models\ContactMessage;
use Symfony\Component\HttpFoundation\Response;

class ExportContactMessagesPdfController
{
    public function __invoke(): Response
    {
        return ExportPdfController::pdf('filament.exports.contact-messages', [
            'title' => 'Messages de contact', 'period' => '', 'messages' => ContactMessage::query()->latest('created_at')->get(),
        ], 'messages-contact-'.now()->format('Y-m-d_H-i-s'));
    }
}
