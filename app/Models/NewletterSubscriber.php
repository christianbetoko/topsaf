<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;

class NewletterSubscriber extends Model
{
    use HasFactory;

    protected $fillable = ['email'];

    /** Lien personnel de désinscription, signé */
    public function leaveUrl(): string
    {
        return URL::signedRoute('newsletter.leave', ['subscriber' => $this->id]);
    }
}
