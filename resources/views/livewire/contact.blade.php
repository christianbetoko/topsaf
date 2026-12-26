@php($page = \App\Support\Pages::get('contact'))
<div>
    <x-page-head :page="$page" />
    <section class="section">
        <div class="wrap form-split">
            <div class="panel" id="message">
                <div class="panel-head"><x-badge-icon name="mail" /><div><h2>{{ $page->text('form_title') }}</h2><p>{{ $page->text('form_text') }}</p></div></div>
                <form class="form" wire:submit="submitForm" novalidate>
                    <x-trap />
                    <div class="full field">
                        <span class="as-label" id="topic">Votre demande concerne</span>
                        <div class="choices" role="group" aria-labelledby="topic">
                            @foreach (['Formation' => 'cap', 'Conférence' => 'mic', 'Produit' => 'bottle', 'Adhésion' => 'users'] as $topic => $icon)
                                <button type="button" class="choice-btn" x-on:click="$wire.set('subject', '{{ $topic }}')" x-bind:aria-pressed="$wire.subject === '{{ $topic }}'"><x-picto :name="$icon" />{{ $topic }}</button>
                            @endforeach
                        </div>
                    </div>
                    <x-field name="subject" label="Objet" icon="tag" full />
                    <x-field name="name" label="Nom complet" icon="user" autocomplete="name" />
                    <x-field name="email" label="Adresse e-mail" type="email" icon="mail" autocomplete="email" />
                    <x-field name="message" label="Votre message" type="textarea" full rows="6" count="5000" />
                    <div class="full form-end"><x-submit>Envoyer</x-submit><p class="consent"><x-picto name="shield" /><span>Vos informations servent uniquement à vous répondre. <a href="{{ route('confidentialite') }}">En savoir plus</a></span></p></div>
                </form>
            </div>
            <div>
                <h2 id="equipes" style="margin-bottom:30px">{{ $page->text('teams_title') }}</h2>
                <ul class="contact-list">
                    @forelse ($contactInfos as $info)
                        @php($digits = preg_replace('/\D/', '', (string) $info->phone))
                        <li wire:key="info-{{ $info->id }}">
                            <x-badge-icon name="phone" />
                            <div>
                                @if ($digits)<a class="phone" href="tel:+{{ $digits }}">{{ trim($info->phone) }}</a>@endif
                                @if ($info->address)<p>{{ trim($info->address) }}</p>@endif
                                @if ($digits)<a class="link" href="https://wa.me/{{ $digits }}?text={{ rawurlencode('Bonjour, je souhaite obtenir plus d’informations.') }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>@endif
                                @if ($info->email)<a class="link" href="mailto:{{ $info->email }}"><i class="fa fa-envelope-o" aria-hidden="true"></i> E-mail</a>@endif
                            </div>
                        </li>
                    @empty
                        <li>Utilisez le formulaire pour nous joindre.</li>
                    @endforelse
                </ul>
                <div class="btn-row"><a class="btn btn-line" href="{{ route('nos-adresses') }}"><x-picto name="pin" />Toutes nos adresses</a></div>
            </div>
        </div>
    </section>
    <x-part :page="$page" name="prepare" tint />
    <x-ending :page="$page" />
</div>
