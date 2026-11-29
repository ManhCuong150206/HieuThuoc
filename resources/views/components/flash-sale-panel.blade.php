@props(['id', 'title' => 'Flash Sale', 'itemsId' => null])

<section {{ $attributes->class(['home-offers']) }} id="{{ $id }}" aria-labelledby="{{ $id }}-title">
    <header class="home-offers-head">
        <h2 id="{{ $id }}-title">
            <span class="home-offers-badge" aria-hidden="true">HOT<br>SALE</span>
            {{ $title }}
        </h2>
        @if ($itemsId)
            <x-button variant="outline" class="home-offers-cta" :href="'#'.$itemsId">Xem ngay</x-button>
        @endif
    </header>

    <div class="home-offers-body">
        {{ $slot }}
    </div>
</section>
