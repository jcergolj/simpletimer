@props(['title', 'subtitle' => null])

<header>
    <h1 class="font-display page-heading">{{ __($title) }}</h1>
    @if($subtitle)
        <p class="page-subheading">{{ __($subtitle) }}</p>
    @endif
</header>
