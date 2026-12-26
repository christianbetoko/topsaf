@php($page = \App\Support\Pages::get('inscription'))
<div>
    <x-page-head :page="$page" title="Désinscription" lead="Newsletter de Top Santé Fukang." />
    <section class="section">
        <div class="wrap narrow">
            @if ($done)
                <h2>Votre adresse est supprimée</h2>
                <p style="margin-top:16px">Vous ne recevrez plus nos nouvelles par e-mail.</p>
                <div class="btn-row"><a class="btn" href="{{ route('home') }}">Retour à l’accueil</a></div>
            @else
                <h2>Ne plus recevoir nos nouvelles ?</h2>
                <p style="margin-top:16px">Votre adresse sera supprimée de notre liste.</p>
                <div class="btn-row"><button type="button" class="btn" wire:click="leave" wire:loading.attr="disabled">Me désinscrire</button></div>
            @endif
        </div>
    </section>
</div>
