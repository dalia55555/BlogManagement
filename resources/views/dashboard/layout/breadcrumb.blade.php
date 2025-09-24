@isset($breadcrumbs)
<nav aria-label="breadcrumb">
    <ol class="breadcrumb text-capitalize">
        @foreach ($breadcrumbs as $breadcrumb)
            @if (!$loop->last)
                <li class="breadcrumb-item">
                    <a href="{{ $breadcrumb['url'] ?? 'javascript:void(0)' }}">
                        {{ __($breadcrumb['label']) }}
                    </a>
                </li>
            @else
                <li class="breadcrumb-item" aria-current="page">
                    {{ __($breadcrumb['label']) }}
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endisset
