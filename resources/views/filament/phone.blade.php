{{-- Cadre de téléphone. L'écran est isolé : aucun script n'y est exécuté. --}}
<div style="width: 100%; max-width: 330px; margin-inline: auto; padding: 11px; border-radius: 44px; background: #10182b; box-shadow: 0 18px 40px rgb(3 20 60 / .22);">
    <div style="overflow: hidden; height: 600px; border-radius: 34px; background: #fff;">
        <iframe title="Aperçu sur téléphone" @isset($document) srcdoc="{{ $document }}" sandbox="allow-same-origin" @else src="{{ $url }}" @endisset style="width: 126.6%; max-width: none; height: 759px; border: 0; transform: scale(.79); transform-origin: 0 0;"></iframe>
    </div>
</div>
