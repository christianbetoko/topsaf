@props(['target' => 'submitForm'])
<button type="submit" class="btn btn-send" wire:loading.attr="disabled" wire:target="{{ $target }}">
    <span wire:loading.remove wire:target="{{ $target }}">{{ $slot }}</span>
    <span wire:loading wire:target="{{ $target }}">Envoi en cours…</span>
    <x-picto name="send" />
</button>
