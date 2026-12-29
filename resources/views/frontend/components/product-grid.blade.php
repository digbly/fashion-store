<div class="grid grid-cols-2 gap-x-3 gap-y-9 sm:gap-x-5 md:grid-cols-3 {{ ($columns ?? 4) === 4 ? 'xl:grid-cols-4' : '' }}">
    @foreach ($products as $product)
        @include('frontend.components.product-card', ['product' => $product])
    @endforeach
</div>
