@if (empty($comments))
    <p class="text-sm text-stone">{{ __('frontend.no_comments') }}</p>
@else
    <ul class="space-y-7">
        @foreach ($comments as $comment)
            @include('frontend.components.comments.comment-item', ['postId' => $postId, 'comment' => $comment])
        @endforeach
    </ul>
@endif
