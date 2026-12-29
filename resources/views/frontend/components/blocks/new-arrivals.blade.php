@php
    $data = $block['data'] ?? [];
    $products = $data['products'] ?? [];
@endphp
@if (! empty($products))
    <section class="shell pb-16 sm:pb-24">
        @include('frontend.components.section-heading', ['title' => $data['title'] ?? null, 'description' => $data['description'] ?? null, 'url' => home_url('collections/all')])
        <ul class="-mx-4 flex snap-x scroll-px-4 gap-3 overflow-x-auto px-4 pb-4 sm:mx-0 sm:scroll-px-0 sm:gap-5 sm:px-0">
            @foreach ($products as $product)
                <li class="w-[68vw] shrink-0 snap-start sm:w-[calc((100%-2.5rem)/3)] lg:w-[calc((100%-3.75rem)/4)]">
                    @include('frontend.components.product-card', ['product' => $product])
                </li>
            @endforeach
        </ul>
    </section>
@endif
