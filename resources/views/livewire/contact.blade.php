<div class="contact-page">
    <style>
        .contact-page {
            --contact-ink: #173b46;
            --contact-teal: #087c78;
            --contact-mint: #eaf6f3;
            --contact-muted: #63777c;
        }

        .contact-page .breadcrumbs {
            position: relative;
            overflow: hidden;
            padding: 66px 0;
            background-image: linear-gradient(110deg, rgba(18, 59, 69, .97), rgba(8, 124, 120, .84)), url('{{ asset('assets/img/footer-bg.jpg') }}') !important;
            background-position: center;
            background-size: cover;
        }

        .contact-page .breadcrumbs-content h2 {
            margin: 0 0 10px;
            color: #fff;
            font-size: clamp(32px, 4vw, 46px);
        }

        .contact-page .breadcrumbs-content h2::before {
            background: #d2a85a;
        }

        .contact-page .breadcrumbs-content p {
            margin: 0;
            color: rgba(255, 255, 255, .82);
            font-size: 16px;
        }

        .contact-page .breadcrumbs-menu {
            padding-top: 40px;
        }

        .contact-page .contact-section {
            position: relative;
            overflow: hidden;
            padding: 68px 0 84px;
            background: #f5f9f8;
        }

        .contact-page .contact-section::before {
            position: absolute;
            top: -220px;
            right: -155px;
            width: 460px;
            height: 460px;
            border: 1px solid rgba(8, 124, 120, .1);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .contact-page .contact-section > .container {
            position: relative;
            z-index: 1;
        }

        .contact-page .contact-intro {
            max-width: 700px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .contact-page .contact-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 13px;
            border: 1px solid rgba(8, 124, 120, .16);
            border-radius: 30px;
            background: var(--contact-mint);
            color: var(--contact-teal);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .contact-page .contact-intro h1 {
            margin: 0 0 12px;
            color: var(--contact-ink);
            font-size: clamp(30px, 3.8vw, 42px);
            font-weight: 700;
        }

        .contact-page .contact-intro p {
            margin: 0;
            color: var(--contact-muted);
            font-size: 16px;
            line-height: 1.8;
        }

        .contact-page .contact-column-heading {
            margin-bottom: 18px;
        }

        .contact-page .contact-column-heading h2 {
            margin: 0 0 6px;
            color: var(--contact-ink);
            font-size: 22px;
            font-weight: 700;
        }

        .contact-page .contact-column-heading p {
            margin: 0;
            color: var(--contact-muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .contact-page .contact-info-card,
        .contact-page .contact-form-card {
            border: 1px solid #e5eeeb;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 14px 36px rgba(23, 59, 70, .07);
        }

        .contact-page .contact-info-card {
            margin-bottom: 16px;
            padding: 23px;
        }

        .contact-page .contact-info-item {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            margin-bottom: 18px;
        }

        .contact-page .contact-info-item:last-of-type {
            margin-bottom: 0;
        }

        .contact-page .contact-info-icon {
            display: inline-flex;
            width: 40px;
            height: 40px;
            flex: 0 0 40px;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: var(--contact-mint);
            color: var(--contact-teal);
            font-size: 15px;
        }

        .contact-page .contact-info-copy h3 {
            margin: 1px 0 4px;
            color: var(--contact-ink);
            font-size: 14px;
            font-weight: 700;
        }

        .contact-page .contact-info-copy p,
        .contact-page .contact-info-copy a {
            margin: 0;
            color: var(--contact-muted);
            font-size: 14px;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }

        .contact-page .contact-info-copy a:hover {
            color: var(--contact-teal);
            text-decoration: none;
        }

        .contact-page .contact-whatsapp {
            display: flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 10px 14px;
            border-radius: 7px;
            background: #168d65;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            transition: background .2s ease;
        }

        .contact-page .contact-whatsapp:hover,
        .contact-page .contact-whatsapp:focus-visible {
            background: #117451;
            color: #fff;
            text-decoration: none;
        }

        .contact-page .contact-empty {
            padding: 28px 22px;
            border: 1px dashed #cbded8;
            border-radius: 13px;
            background: rgba(255, 255, 255, .75);
            color: var(--contact-muted);
            text-align: center;
        }

        .contact-page .contact-empty i {
            display: block;
            margin-bottom: 10px;
            color: var(--contact-teal);
            font-size: 30px;
        }

        .contact-page .contact-empty p {
            margin: 0;
            font-size: 14px;
            line-height: 1.6;
        }

        .contact-page .contact-form-card {
            padding: clamp(24px, 4vw, 36px);
        }

        .contact-page .contact-form-heading {
            margin-bottom: 24px;
        }

        .contact-page .contact-form-heading h2 {
            margin: 0 0 8px;
            color: var(--contact-ink);
            font-size: 25px;
            font-weight: 700;
        }

        .contact-page .contact-form-heading p {
            margin: 0;
            color: var(--contact-muted);
            font-size: 14px;
            line-height: 1.7;
        }

        .contact-page .contact-field {
            margin-bottom: 18px;
        }

        .contact-page .contact-field label {
            display: block;
            margin-bottom: 7px;
            color: #40575d;
            font-size: 13px;
            font-weight: 700;
        }

        .contact-page .contact-field label span {
            color: #bb5757;
        }

        .contact-page .contact-field .form-control {
            min-height: 48px;
            padding: 12px 14px;
            border: 1px solid #dce8e4;
            border-radius: 7px;
            background: #fbfdfc;
            color: var(--contact-ink);
            font-size: 14px;
            box-shadow: none;
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        }

        .contact-page .contact-field textarea.form-control {
            min-height: 160px;
            resize: vertical;
        }

        .contact-page .contact-field .form-control:focus {
            border-color: var(--contact-teal);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(8, 124, 120, .12);
        }

        .contact-page .contact-field .form-control::placeholder {
            color: #91a19e;
        }

        .contact-page .invalid-feedback {
            display: block;
            margin-top: 6px;
            font-size: 12px;
        }

        .contact-page .contact-submit {
            display: inline-flex;
            min-width: 180px;
            min-height: 48px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 20px;
            border: 0;
            border-radius: 7px;
            background: var(--contact-teal);
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            font-weight: 700;
            transition: background .2s ease, transform .2s ease;
        }

        .contact-page .contact-submit:hover,
        .contact-page .contact-submit:focus-visible {
            transform: translateY(-1px);
            background: var(--contact-ink);
            color: #fff;
        }

        .contact-page .contact-submit:disabled {
            cursor: wait;
            opacity: .75;
        }

        @media (max-width: 767px) {
            .contact-page .breadcrumbs {
                padding: 50px 0;
            }

            .contact-page .breadcrumbs-menu {
                float: none;
                padding-top: 22px;
                text-align: left;
            }

            .contact-page .contact-section {
                padding: 52px 0 64px;
            }

            .contact-page .contact-intro {
                margin-bottom: 28px;
            }

            .contact-page .contact-info-column {
                margin-bottom: 30px;
            }
        }
    </style>

    <div class="breadcrumbs site-breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-7 col-12">
                    <div class="breadcrumbs-content">
                        <h2>Nous contacter</h2>
                        <p>Notre équipe est à votre écoute pour répondre à vos questions.</p>
                    </div>
                </div>
                <div class="col-lg-5 col-md-5 col-12">
                    <div class="breadcrumbs-menu">
                        <ul>
                            <li><a href="{{ route('home') }}">Accueil</a><i class="fa fa-angle-double-right" aria-hidden="true"></i></li>
                            <li class="active"><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="contact-section">
        <div class="container">
            <header class="contact-intro">
                <span class="contact-kicker"><i class="fa fa-comments" aria-hidden="true"></i> Restons en contact</span>
                <h1>Comment pouvons-nous vous aider&nbsp;?</h1>
                <p>Consultez nos coordonnées ou envoyez-nous un message. Nous vous répondrons dans les meilleurs délais.</p>
            </header>

            <div class="row">
                <aside class="col-lg-5 col-12 contact-info-column">
                    <div class="contact-column-heading">
                        <h2>Nos coordonnées</h2>
                        <p>Choisissez le moyen de contact qui vous convient.</p>
                    </div>

                    @forelse ($contactInfos as $contactInfo)
                        @php
                            $phoneLink = preg_replace('/[^0-9+]/', '', $contactInfo->phone ?? '');
                            $whatsappNumber = preg_replace('/[^0-9]/', '', $contactInfo->phone ?? '');
                        @endphp
                        <article class="contact-info-card" wire:key="contact-info-{{ $contactInfo->id }}">
                            @if ($contactInfo->address)
                                <div class="contact-info-item">
                                    <span class="contact-info-icon"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                                    <div class="contact-info-copy">
                                        <h3>Adresse</h3>
                                        <p>{{ $contactInfo->address }}</p>
                                    </div>
                                </div>
                            @endif

                            @if ($contactInfo->phone)
                                <div class="contact-info-item">
                                    <span class="contact-info-icon"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                    <div class="contact-info-copy">
                                        <h3>Téléphone</h3>
                                        <a href="tel:{{ $phoneLink }}">{{ $contactInfo->phone }}</a>
                                    </div>
                                </div>
                            @endif

                            @if ($contactInfo->email)
                                <div class="contact-info-item">
                                    <span class="contact-info-icon"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                                    <div class="contact-info-copy">
                                        <h3>Email</h3>
                                        <a href="mailto:{{ $contactInfo->email }}">{{ $contactInfo->email }}</a>
                                    </div>
                                </div>
                            @endif

                            @if ($whatsappNumber)
                                <a
                                    href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode("Bonjour, je souhaite obtenir plus d'informations.") }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="contact-whatsapp">
                                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                                    Discuter sur WhatsApp
                                </a>
                            @endif
                        </article>
                    @empty
                        <div class="contact-empty">
                            <i class="fa fa-address-card-o" aria-hidden="true"></i>
                            <p>Aucune information de contact n’est disponible pour le moment.</p>
                        </div>
                    @endforelse
                </aside>

                <div class="col-lg-7 col-12">
                    <div class="contact-form-card">
                        <div class="contact-form-heading">
                            <h2>Envoyez-nous un message</h2>
                            <p>Les champs marqués d’un astérisque sont obligatoires.</p>
                        </div>

                        <form wire:submit.prevent="submitForm">
                            <div class="row">
                                <div class="col-md-6 col-12">
                                    <div class="contact-field">
                                        <label for="contact-name">Nom complet <span>*</span></label>
                                        <input
                                            id="contact-name"
                                            wire:model="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            type="text"
                                            name="name"
                                            autocomplete="name"
                                            placeholder="Votre nom"
                                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                            @if ($errors->has('name')) aria-describedby="contact-name-error" @endif
                                            required>
                                        @error('name')
                                            <div class="invalid-feedback" id="contact-name-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 col-12">
                                    <div class="contact-field">
                                        <label for="contact-email">Adresse email <span>*</span></label>
                                        <input
                                            id="contact-email"
                                            wire:model="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            type="email"
                                            name="email"
                                            autocomplete="email"
                                            placeholder="vous@exemple.com"
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            @if ($errors->has('email')) aria-describedby="contact-email-error" @endif
                                            required>
                                        @error('email')
                                            <div class="invalid-feedback" id="contact-email-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="contact-field">
                                        <label for="contact-subject">Objet <span>*</span></label>
                                        <input
                                            id="contact-subject"
                                            wire:model="subject"
                                            class="form-control @error('subject') is-invalid @enderror"
                                            type="text"
                                            name="subject"
                                            placeholder="Objet de votre demande"
                                            aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                                            @if ($errors->has('subject')) aria-describedby="contact-subject-error" @endif
                                            required>
                                        @error('subject')
                                            <div class="invalid-feedback" id="contact-subject-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="contact-field">
                                        <label for="contact-message">Votre message <span>*</span></label>
                                        <textarea
                                            id="contact-message"
                                            wire:model="message"
                                            class="form-control @error('message') is-invalid @enderror"
                                            name="message"
                                            rows="6"
                                            placeholder="Écrivez votre message ici..."
                                            aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                            @if ($errors->has('message')) aria-describedby="contact-message-error" @endif
                                            required></textarea>
                                        @error('message')
                                            <div class="invalid-feedback" id="contact-message-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button
                                        type="submit"
                                        class="contact-submit"
                                        wire:loading.attr="disabled"
                                        wire:target="submitForm">
                                        <span wire:loading.remove wire:target="submitForm"><i class="fa fa-paper-plane" aria-hidden="true"></i> Envoyer le message</span>
                                        <span wire:loading wire:target="submitForm"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i> Envoi en cours…</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
