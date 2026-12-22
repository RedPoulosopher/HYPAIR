@props(['label', 'name', 'type' => 'text', 'description' => null])

<label class="input_groupe">
    <p class="titre">{{ $label }}</p>

    @if ($description)
        <p class="description">{{ $description }}</p>
    @endif

    <input type="{{ $type }}" name="{{ $name }}" {{ $attributes->class('input') }}>
</label>
