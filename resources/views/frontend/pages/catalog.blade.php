@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @include('frontend.components.page-header', ['title' => $heading, 'description' => $subheading, 'crumbs' => $category ? [__('frontend.all_products') => home_url('collections/all')] : []])

    <nav class="shell flex gap-2 overflow-x-auto py-5" aria-label="{{ __('frontend.categories') }}">
        <a href="{{ home_url('collections/all') }}" @class(['btn whitespace-nowrap !px-5 !py-2.5', 'btn-dark' => ! $filters['category'], 'btn-line !border-line' => $filters['category']])>{{ __('frontend.all_products') }}</a>
        @foreach ($categories as $item)
            <a href="{{ $item['url'] }}" @if ($filters['category'] === $item['slug']) aria-current="page" @endif @class(['btn whitespace-nowrap !px-5 !py-2.5', 'btn-dark' => $filters['category'] === $item['slug'], 'btn-line !border-line' => $filters['category'] !== $item['slug']])>{{ $item['name'] }}</a>
        @endforeach
    </nav>

    <div class="shell grid gap-8 pb-20 lg:grid-cols-[250px_minmax(0,1fr)] lg:gap-10">
        @include('frontend.components.product-filters')

        <div class="min-w-0">
            <p class="mb-5 text-xs uppercase tracking-widest text-stone">{{ __('frontend.products_found', ['count' => $products['total']]) }}</p>
            @if (empty($products['data']))
                <div class="border border-line px-6 py-16 text-center">
                    <p class="display text-3xl">{{ __('frontend.no_products_found') }}</p>
                    <a href="{{ $baseUrl }}" class="btn btn-line mt-6">{{ __('frontend.clear_filters') }}</a>
                </div>
            @else
                @include('frontend.components.product-grid', ['products' => $products['data'], 'columns' => 3])
                @include('frontend.components.pagination', ['paginator' => $products])
            @endif
        </div>
    </div>
@endsection
