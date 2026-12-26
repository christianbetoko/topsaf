{{-- Étapes modifiables dans la page « Notre histoire » --}}
<ol class="dates">
    @foreach (\App\Support\Pages::get('history')->list('dates') as $step)<li><x-badge-icon :name="$step['icon'] ?? 'check'" /><b>{{ $step['title'] ?? '' }}</b>{{ $step['text'] ?? '' }}</li>@endforeach
</ol>
