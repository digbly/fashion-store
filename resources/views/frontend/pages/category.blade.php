@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @include('frontend.components.page-header', ['title' => $heading, 'description' => $subheading])
    <div class="shell grid gap-12 py-12 lg:grid-cols-[minmax(0,1fr)_280px]">
        <div>
            @if (empty($posts['data']))
                <p class="text-sm text-stone">{{ __('frontend.no_posts') }}</p>
            @else
                <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2">
                    @foreach ($posts['data'] as $post)
                        @include('frontend.components.post-card', ['post' => $post])
                    @endforeach
                </div>
                @include('frontend.components.pagination', ['paginator' => $posts])
            @endif
        </div>
        @include('frontend.components.sidebar', ['widgets' => $sidebarWidgets])
    </div>
@endsection
