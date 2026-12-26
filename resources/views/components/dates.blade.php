{{-- Repères confirmés par le site et par les sources publiques --}}
<ol class="dates">
    <li><x-badge-icon name="heart" /><b>2010</b>Création de Top Santé en RDC</li>
    <li><x-badge-icon name="handshake" /><b>2013</b>Partenariat avec Fukang</li>
    <li><x-badge-icon name="shield" /><b>2015</b>Association enregistrée à Kinshasa</li>
    <li><x-badge-icon name="pin" /><b>{{ date('Y') }}</b>{{ \App\Models\Address::where('is_active', true)->count() }} adresses dans le pays</li>
</ol>
