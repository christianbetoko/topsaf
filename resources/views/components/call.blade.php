@props(['title' => 'Une question, une inscription, un produit ?', 'text' => 'Écrivez-nous ou appelez l’équipe la plus proche de chez vous.'])
<section class="call">
    <div class="wrap">
        <h2>{{ $title }}</h2>
        <p class="lead">{{ $text }}</p>
        <div class="btn-row">
            <a class="btn btn-green" href="{{ route('contact') }}"><x-picto name="chat" />Nous contacter</a>
            <a class="btn btn-ghost" href="{{ route('nos-adresses') }}"><x-picto name="pin" />Voir nos adresses</a>
        </div>
    </div>
    <x-arcs />
</section>
