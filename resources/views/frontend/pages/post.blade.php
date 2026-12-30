@extends('frontend.layout')

@section('title'){{ $post['title'] ?? '' }}@endsection

@section('content')
    <article>
        <header class="shell max-w-4xl py-12 text-center">
            <p class="flex flex-wrap justify-center gap-4">
                @foreach (($post['categories'] ?? []) as $category)
                    <a href="{{ $category['url'] ?? '#' }}" class="inline-flex min-h-6 items-center eyebrow hover:underline">{{ $category['name'] }}</a>
                @endforeach
            </p>
            <h1 class="display mt-4 text-4xl leading-tight sm:text-6xl">{{ $post['title'] ?? '' }}</h1>
            <p class="mt-5 text-xs text-stone">
                {{ $post['author_name'] ?? $siteName }} &middot;
                @if (! empty($post['created_at']))
                    {{ \Illuminate\Support\Carbon::parse($post['created_at'])->translatedFormat('j M Y') }} &middot;
                @endif
                {{ __('frontend.views', ['count' => $post['views'] ?? 0]) }}
            </p>
        </header>

        @if (! empty($post['image']))
            <div class="shell max-w-5xl">
                <img src="{{ $post['image'] }}" alt="{{ $post['title'] }}" class="aspect-[16/9] w-full object-cover">
            </div>
        @endif

        <div class="shell grid gap-12 py-12 lg:grid-cols-[minmax(0,1fr)_280px]">
            <div class="min-w-0">
                <div class="article-content">{!! $post['content'] ?? '' !!}</div>

                <section id="comments" class="mt-14 border-t border-line pt-10">
                    <h2 class="display text-3xl">{{ __('frontend.comments') }} <span class="text-stone">({{ $comments['total'] ?? 0 }})</span></h2>
                    @if (! empty($commentStatus))
                        <p class="mt-4 border-l-2 border-ink bg-white px-4 py-3 text-sm" role="status">{{ $commentStatus }}</p>
                    @endif
                    <div class="mt-7">
                        @include('frontend.components.comments.comment-list', ['postId' => $post['id'], 'comments' => $comments['data'] ?? []])
                    </div>
                    @include('frontend.components.pagination', ['paginator' => $comments])
                    <h3 class="eyebrow mb-4 mt-12">{{ __('frontend.leave_comment') }}</h3>
                    @include('frontend.components.comments.comment-form', ['postId' => $post['id']])
                </section>
            </div>
            @include('frontend.components.sidebar', ['widgets' => $sidebarWidgets])
        </div>
    </article>
@endsection
