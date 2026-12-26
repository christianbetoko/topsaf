<?php

namespace App\Livewire;

use App\Livewire\Concerns\WithAlerts;
use App\Models\ContactInfo;
use App\Models\ContactMessage;
use App\Support\Emails;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Contact - TOP SANTÉ FUKANG')]
class Contact extends Component
{
    use WithAlerts;

    public $name;

    public $email;

    public $subject;

    public $message;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'subject' => 'required|string|max:255',
        'message' => 'required|string|max:5000',
    ];

    public function submitForm(): void
    {
        $data = $this->validate();
        if ($this->tooMany('contact', $data['email'])) {
            return;
        }

        if (! $this->isBot()) {
            Emails::contact(ContactMessage::create($data));
        }
        $this->reset(['name', 'email', 'subject', 'message']);
        $this->alertSuccess('Message envoyé', 'Merci. Notre équipe vous répondra par e-mail.');
    }

    public function render()
    {
        return view('livewire.contact', [
            'contactInfos' => ContactInfo::all()->filter(fn ($info) => filled($info->address) || filled($info->phone)),
        ]);
    }
}
