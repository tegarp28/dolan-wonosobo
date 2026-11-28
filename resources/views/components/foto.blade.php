@props(['path' => null, 'alt' => ''])

@if ($path && file_exists(public_path($path)))
    <img src="{{ asset($path) }}" alt="{{ $alt }}" {{ $attributes }}>
@else
    <div {{ $attributes }}></div>
@endif
