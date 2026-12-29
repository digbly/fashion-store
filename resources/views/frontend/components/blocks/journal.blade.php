@php
    $data = $block['data'] ?? [];
    $posts = $data['posts'] ?? [];
@endphp
@if (! empty($posts))
    <section class="shell border-t border-line py-16 sm:py-24">
        @include('frontend.components.section-heading', ['title' => $data['title'] ?? null, 'description' => $data['description'] ?? null])
        <div class="grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                @include('frontend.components.post-card', ['post' => $post])
            @endforeach
        </div>
    </section>
@endif
