@props(['judul', 'sub' => null])

<header class="page-header py-5">
    <div class="container">
        <h1>{{ $judul }}</h1>
        <p class="mb-0">{{ $sub }}</p>
    </div>
</header>
