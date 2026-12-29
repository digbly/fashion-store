@php
    $data = $block['data'] ?? [];
    $categories = $data['categories'] ?? [];
@endphp
@if (! empty($categories))
    <section class="shell py-16 sm:py-24">
        @include('frontend.components.section-heading', ['title' => $data['title'] ?? null, 'description' => $data['description'] ?? null])
        <ul class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-5">
            @foreach ($categories as $category)
                <li @class(['lg:mt-14' => $loop->even, 'col-span-2 lg:col-span-1' => $loop->last && $loop->odd])>
                    <a href="{{ $category['url'] }}" class="group block">
                        <span @class(['block overflow-hidden bg-sand aspect-[3/4]', 'max-lg:aspect-[4/3]' => $loop->last && $loop->odd])>
                            <img src="{{ $category['image'] }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </span>
                        <span class="mt-3 flex flex-wrap items-baseline justify-between gap-2">
                            <span class="display text-2xl group-hover:text-clay">{{ $category['name'] }}</span>
                            <span class="text-xs text-stone">{{ __('frontend.product_count', ['count' => $category['products_count']]) }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
