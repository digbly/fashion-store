@php
    $data = $block['data'] ?? [];
    $products = $data['products'] ?? [];
@endphp
@if (! empty($products))
    <section class="bg-sand py-16 sm:py-24">
        <div class="shell">
            @include('frontend.components.section-heading', ['title' => $data['title'] ?? null, 'description' => $data['description'] ?? null, 'url' => home_url('collections/all').'?sale=1'])
            @include('frontend.components.product-grid', ['products' => $products])
        </div>
    </section>
@endif
