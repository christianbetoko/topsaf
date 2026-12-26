@props(['name', 'label', 'type' => 'text', 'icon' => null, 'optional' => false, 'full' => false, 'options' => null, 'count' => null, 'note' => null])
@php
    $invalid = $errors->has($name);
    $id = 'f-'.$name;
    $state = $attributes->merge(['id' => $id, 'aria-invalid' => $invalid ? 'true' : null, 'aria-describedby' => $invalid ? 'e-'.$name : null])->class(['input', 'is-invalid' => $invalid]);
@endphp
@if ($options)
    <fieldset @class(['field', 'full' => $full])>
        <legend>{{ $label }}</legend>
        <div class="choices">
            @foreach ($options as $option)
                <label class="choice"><input type="radio" name="{{ $name }}" value="{{ $option }}" wire:model="{{ $name }}" @class(['is-invalid' => $invalid]) @required(! $optional)><span>{{ $option }}</span></label>
            @endforeach
        </div>
        @error($name)<p class="error" id="e-{{ $name }}">{{ $message }}</p>@enderror
    </fieldset>
@else
    <div @class(['field', 'full' => $full, 'has-icon' => $icon, 'is-area' => $type === 'textarea'])>
        <label for="{{ $id }}">{{ $label }} @if ($optional)<small>{{ $note ?? 'facultatif' }}</small>@endif</label>
        <div class="control">
            @if ($icon)<x-picto :name="$icon" />@endif
            @if ($type === 'textarea')
                <textarea wire:model.blur="{{ $name }}" @required(! $optional) @if ($count) maxlength="{{ $count }}" data-count @endif {{ $state }}></textarea>
            @else
                <input type="{{ $type }}" wire:model.blur="{{ $name }}" @required(! $optional) {{ $state }}>
            @endif
        </div>
        @if ($count)<p class="counter" wire:ignore><span>0</span> / {{ $count }}</p>@endif
        @error($name)<p class="error" id="e-{{ $name }}">{{ $message }}</p>@enderror
    </div>
@endif
