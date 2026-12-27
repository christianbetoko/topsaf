@php($common = \App\Support\Pages::get('commun'))
@php($footerPages = \App\Support\Pages::added()->where('in_footer', true))
<footer class="foot">
    @if ($canSubscribe)
        <section class="news-band" aria-labelledby="news-title">
            <div class="wrap">
                <x-badge-icon name="mail" />
                <div><h2 id="news-title">{{ $common->text('news_title') }}</h2><p>{{ $common->text('news_text') }}</p></div>
                <form wire:submit="subscribe" novalidate>
                    <x-trap />
                    <label class="sr-only" for="news-email">Votre adresse e-mail</label>
                    <div class="news">
                        <input id="news-email" type="email" wire:model="email" @class(['input', 'is-invalid' => $errors->has('email')]) @error('email') aria-invalid="true" aria-describedby="news-error" @enderror placeholder="Votre adresse e-mail" autocomplete="email" required>
                        <button type="submit" class="btn" wire:loading.attr="disabled" wire:target="subscribe">S’abonner</button>
                    </div>
                    @error('email')<p class="error" id="news-error">{{ $message }}</p>@enderror
                    <p class="consent">Désinscription en un clic. <a href="{{ route('confidentialite') }}">Confidentialité</a></p>
                </form>
            </div>
        </section>
    @endif
    <div class="wrap">
        <div class="foot-in">
            <div>
                <a class="foot-logos" href="{{ route('home') }}" aria-label="Accueil">
                    <img src="{{ \App\Models\Enterprise::logoUrl($enterprise) }}" alt="" width="52" height="52">
                    @if ($enterprise?->logo2)<img src="{{ \App\Models\Enterprise::logoUrl($enterprise, 'logo2') }}" alt="" width="72" height="52">@endif
                </a>
                @if ($enterprise?->slogan)<p class="slogan">{{ $enterprise->slogan }}</p>@endif
                <p>{{ $common->text('footer_text') }}</p>
                @if ($socials->isNotEmpty())
                    <ul class="socials">
                        @foreach ($socials as $social)
                            <li><a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social->name ?? 'Réseau social' }}"><i class="{{ $social->icon }}" aria-hidden="true"></i></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <nav aria-label="Découvrir">
                <h2>Découvrir</h2>
                <ul>
                    <li><a href="{{ route('about') }}">Qui sommes-nous</a></li>
                    <li><a href="{{ route('history') }}">Historique</a></li>
                    <li><a href="{{ route('testimolnials') }}">Témoignages</a></li>
                    @if (Route::has('actualites'))<li><a href="{{ route('actualites') }}">Actualités</a></li>@endif
                    <li><a href="{{ route('photos') }}">Galerie photos</a></li>
                    <li><a href="{{ route('videos') }}">Galerie vidéos</a></li>
                    <li><a href="{{ route('faq') }}">Questions fréquentes</a></li>
                </ul>
            </nav>
            <nav aria-label="Participer">
                <h2>Participer</h2>
                <ul>
                    <li><a href="{{ route('formations') }}">Formations</a></li>
                    <li><a href="{{ route('conferences') }}">Conférences et BBS</a></li>
                    <li><a href="{{ route('evenements') }}">Événements</a></li>
                    <li><a href="{{ route('produits') }}">Produits</a></li>
                    @foreach ($footerPages as $added)<li><a href="{{ $added->url() }}">{{ \App\Support\Pages::custom($added)->title() }}</a></li>@endforeach
                </ul>
            </nav>
            <div>
                <h2>Nous joindre</h2>
                <ul>
                    @if ($whatsapp = \App\Support\WhatsApp::url($contactInfo?->whatsappNumber()))<li><a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp" aria-hidden="true"></i> {{ \App\Support\WhatsApp::pretty($contactInfo->whatsappNumber()) }}</a></li>@endif
                    @if ($contactInfo?->email)<li><a href="mailto:{{ $contactInfo->email }}">{{ $contactInfo->email }}</a></li>@endif
                    <li><a href="{{ route('nos-adresses') }}">Toutes nos adresses</a></li>
                </ul>
            </div>
        </div>
        <div class="foot-end">
            <span>© {{ date('Y') }} TOP SANTÉ FUKANG. Tous droits réservés.</span>
            <ul>
                <li><a href="{{ route('conditions') }}">Conditions d’utilisation</a></li>
                <li><a href="{{ route('confidentialite') }}">Politique de confidentialité</a></li>
            </ul>
        </div>
    </div>
</footer>
