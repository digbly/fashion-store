@extends('frontend.layout')

@section('title'){{ $heading }}@endsection

@section('content')
    @if (empty($blocks['content']))
        @include('frontend.components.page-header', ['title' => $heading])
    @endif

    @if (! empty($content))
        <div class="shell max-w-3xl py-12">
            <div class="article-content">{!! $content !!}</div>
        </div>
    @endif

    @foreach (($blocks['content'] ?? []) as $block)
        @include('frontend.components.block-renderer', ['block' => $block])
    @endforeach

    @if (empty($content) && empty($blocks['content']))
        <p class="shell py-12 text-sm text-stone">{{ __('frontend.no_content') }}</p>
    @endif
@endsection
