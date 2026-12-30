<li>
    <p class="text-sm font-semibold">{{ $comment['author_name'] ?? '' }}
        @if (! empty($comment['created_at']))
            <span class="ml-2 text-xs font-normal text-stone">{{ \Illuminate\Support\Carbon::parse($comment['created_at'])->translatedFormat('j M Y, H:i') }}</span>
        @endif
    </p>
    <p class="mt-1 whitespace-pre-line text-sm leading-7 text-ink/80">{{ $comment['content'] ?? '' }}</p>
    <details class="mt-2">
        <summary class="inline-flex min-h-6 cursor-pointer items-center text-[11px] font-semibold uppercase tracking-widest text-clay">{{ __('frontend.reply') }}</summary>
        <div class="mt-4">
            @include('frontend.components.comments.comment-form', ['postId' => $postId, 'parentId' => $comment['id'] ?? null])
        </div>
    </details>
    @if (! empty($comment['replies']))
        <ul class="ml-4 mt-5 space-y-5 border-l border-line pl-5">
            @foreach ($comment['replies'] as $reply)
                @include('frontend.components.comments.comment-item', ['postId' => $postId, 'comment' => $reply])
            @endforeach
        </ul>
    @endif
</li>
