@php
    $parentId = $parentId ?? null;
    $user = auth()->user();
    $isTarget = (string) old('parent_id', '') === (string) ($parentId ?? '');
    $uid = 'comment-'.($parentId ?? 'new');
@endphp
<form action="{{ home_url('posts/'.$postId.'/comments') }}" method="POST" class="space-y-4">
    @csrf
    @if ($parentId)
        <input type="hidden" name="parent_id" value="{{ $parentId }}">
    @endif
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach (['name' => 'text', 'email' => 'email'] as $field => $type)
            <div>
                <label for="{{ $uid }}-{{ $field }}" class="field-label">{{ __('frontend.'.$field) }}</label>
                <input id="{{ $uid }}-{{ $field }}" type="{{ $type }}" name="{{ $field }}" value="{{ old($field, $user?->{$field}) }}" class="field">
                @error($field)<p class="mt-1 text-xs text-clay">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
    <div>
        <label for="{{ $uid }}-content" class="field-label">{{ __('frontend.content') }}</label>
        <textarea id="{{ $uid }}-content" name="content" rows="4" class="field">{{ $isTarget ? old('content') : '' }}</textarea>
        @error('content')<p class="mt-1 text-xs text-clay">{{ $message }}</p>@enderror
    </div>
    <button type="submit" class="btn btn-dark">{{ $parentId ? __('frontend.reply') : __('frontend.submit_comment') }}</button>
</form>
