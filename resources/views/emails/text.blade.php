{{-- Version texte, tirée de la version mise en forme --}}
{!! \App\Mail\SiteMail::plain(view('emails.' . $page, [...$content, 'title' => $title, 'leaveUrl' => $leaveUrl])->render()) !!}