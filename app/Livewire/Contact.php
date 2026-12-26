<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\ContactInfo;
use App\Models\ContactMessage;
use App\Support\Emails;
use App\Support\WhatsApp;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact - TOP SANTÉ FUKANG')]
class Contact extends Component
{
    use WithAlerts;

    public $name;

    public $email;

    public $whatsapp;

    public $subject;

    public $message;

    protected $rules = [
        'name' => 'required|string|max:255',
        'whatsapp' => ['nullable', 'required_without:email', 'string', WhatsApp::RULE],
        'email' => 'nullable|required_without:whatsapp|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|max:5000',
    ];

    public function submitForm(): void
    {
        $data = $this->validate();
        if ($this->tooMany('contact', $data['email'] ?: $data['whatsapp'])) {
            return;
        }

        if (! $this->isBot()) {
            Emails::contact(ContactMessage::create(array_filter($data)));
        }
        $this->reset(['name', 'email', 'whatsapp', 'subject', 'message']);
        $this->alertSuccess('Message envoyé', 'Merci. Notre équipe vous répondra par e-mail ou sur WhatsApp.');
    }

    public function render()
    {
        $contacts = ContactInfo::online();
        $general = $contacts->filter(fn ($info) => (bool) $info->is_general)->values();

        return view('livewire.contact', [
            'general' => $general->isNotEmpty() ? $general : $contacts->take(1),
            'local' => $general->isNotEmpty() ? $contacts->reject(fn ($info) => $info->is_general)->values() : $contacts->skip(1)->values(),
        ]);
    }
}
