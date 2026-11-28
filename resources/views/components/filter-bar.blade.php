@props(['route', 'pilihan', 'filter' => '', 'q' => '', 'placeholder' => 'Cari'])

<form action="{{ route($route) }}" method="get" class="d-flex gap-2 mb-3">
    @if ($filter !== '')
        <input type="hidden" name="filter" value="{{ $filter }}">
    @endif
    <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
    <button type="submit" class="btn btn-aksen px-4">Cari</button>
</form>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route($route, array_filter(['q' => $q])) }}" class="btn btn-filter {{ $filter === '' ? 'aktif' : '' }}">Semua</a>
    @foreach ($pilihan as $nilai => $label)
        <a href="{{ route($route, array_filter(['q' => $q, 'filter' => $nilai])) }}" class="btn btn-filter {{ $filter === $nilai ? 'aktif' : '' }}">{{ $label }}</a>
    @endforeach
</div>
