@props([
    'titulo',
    'texto',
    'marca' => null,
])

<div class="dato">
    @if ($marca)
        <span class="dato__marca">{{ $marca }}</span>
    @endif
    <h3>{{ $titulo }}</h3>
    <p>{{ $texto }}</p>
</div>
