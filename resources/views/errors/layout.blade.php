@extends('frontend.layout')

@section('title'){{ __('frontend.'.$key) }}@endsection

@section('content')
    <div class="shell py-24 text-center">
        <p class="eyebrow">{{ $code }}</p>
        <h1 class="display mt-4 text-5xl sm:text-7xl">{{ __('frontend.'.$key) }}</h1>
        <p class="mx-auto mt-5 max-w-md text-sm leading-7 text-stone">{{ __('frontend.'.$key.'_description') }}</p>
        <a href="{{ home_url() }}" class="btn btn-dark mt-8">{{ __('frontend.back_home') }}</a>
    </div>
@endsection
