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
                    <x-field name="whatsapp" label="Contact WhatsApp" type="tel" icon="phone" autocomplete="tel" placeholder="+243" optional note="ou e-mail" />
                    <x-field name="email" label="Adresse e-mail" type="email" icon="mail" autocomplete="email" optional note="ou WhatsApp" />
                    <x-field name="message" label="Votre message" type="textarea" full rows="6" count="5000" />
                    <div class="full form-end"><x-submit>Envoyer</x-submit><p class="consent"><x-picto name="shield" /><span>Vos informations servent uniquement à vous répondre. <a href="{{ route('confidentialite') }}">En savoir plus</a></span></p></div>
                </form>
            </div>
            <div>
                <h2 id="equipes" style="margin-bottom:30px">{{ $page->text('teams_title') }}</h2>
                @if ($general->isNotEmpty())
                    <ul class="contact-main">
                        @foreach ($general as $info)
                            <li wire:key="general-{{ $info->id }}">
                                <strong>{{ $info->name ?: 'Contact général' }}</strong>
                                @if ($number = \App\Support\WhatsApp::pretty($info->whatsappNumber()))<span class="phone">{{ $number }}</span>@endif
                                @if ($info->address)<p>{{ trim($info->address) }}</p>@endif
                                <div class="btn-row">
                                    @if ($number)<x-whatsapp :number="$number">Écrire sur WhatsApp</x-whatsapp>@endif
                                    @if ($info->email)<a class="btn btn-ghost" href="mailto:{{ $info->email }}"><x-picto name="mail" />E-mail</a>@endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($local->isNotEmpty())
                    <h3 style="margin:38px 0 22px">Contacts par adresse</h3>
                    <ul class="contact-list">
                        @foreach ($local as $info)
                            <li wire:key="info-{{ $info->id }}">
                                <x-badge-icon name="pin" />
                                <div>
                                    @if ($info->name)<strong>{{ $info->name }}</strong>@endif
                                    @if ($info->address)<p>{{ trim($info->address) }}</p>@endif
                                    @if ($number = \App\Support\WhatsApp::pretty($info->whatsappNumber()))<x-whatsapp :number="$number" look="btn btn-small btn-green">{{ $number }}</x-whatsapp>@endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if ($general->isEmpty() && $local->isEmpty())<p>Utilisez le formulaire pour nous joindre.</p>@endif
                <div class="btn-row"><a class="btn btn-line" href="{{ route('nos-adresses') }}"><x-picto name="pin" />Toutes nos adresses</a></div>
            </div>
        </div>
    </section>
    <x-part :page="$page" name="prepare" tint />
    <x-ending :page="$page" />
</div>
