<div>
    <x-page-head title="Albums photos" lead="Nos rencontres et nos étapes, album par album." icon="photo" />
    <section class="section">
        <div class="wrap">
            @if ($albums->isNotEmpty())
                <div class="grid albums">
                    @foreach ($albums as $album)<x-album :album="$album" />@endforeach
                </div>
            @else
                <x-empty title="Aucun album publié">Les photos de nos événements apparaîtront ici.</x-empty>
            @endif
            <div class="btn-row" style="margin-top:56px"><a class="btn btn-line" href="{{ route('videos') }}"><x-picto name="play" />Voir les vidéos</a></div>
        </div>
    </section>
    <x-call />
</div>
