@extends('frontend.layout')

@section('title'){{ __('frontend.search') }}@endsection

@section('content')
    @include('frontend.components.page-header', ['title' => $search !== '' ? __('frontend.search_results', ['query' => $search]) : __('frontend.search')])
    <div class="shell py-10">
        <div class="max-w-xl">
            @include('frontend.components.search-form', ['id' => 'page-search'])
        </div>

        @if ($search === '')
            <p class="mt-8 text-sm text-stone">{{ __('frontend.search_prompt') }}</p>
        @else
            <section class="mt-12">
                <h2 class="display mb-6 text-3xl">{{ __('frontend.products') }} <span class="text-stone">({{ $products['total'] }})</span></h2>
                @if (empty($products['data']))
                    <p class="text-sm text-stone">{{ __('frontend.no_search_products') }}</p>
                @else
                    @include('frontend.components.product-grid', ['products' => $products['data']])
                    @include('frontend.components.pagination', ['paginator' => $products])
                @endif
            </section>

            <section class="mt-16 border-t border-line pt-10">
                <h2 class="display mb-6 text-3xl">{{ __('frontend.latest_posts') }}</h2>
                @if (empty($posts['data']))
                    <p class="text-sm text-stone">{{ __('frontend.no_search_results') }}</p>
                @else
                    <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($posts['data'] as $post)
                            @include('frontend.components.post-card', ['post' => $post])
                        @endforeach
                    </div>
                @endif
            </section>
        @endif
    </div>
@endsection
