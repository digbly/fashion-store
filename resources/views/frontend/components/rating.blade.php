<span class="inline-flex text-clay" role="img" aria-label="{{ __('frontend.rating') }}: {{ number_format((float) $rating, 1) }}/5">
    @for ($star = 1; $star <= 5; $star++)
        <span aria-hidden="true" @class(['opacity-25' => $star > round((float) $rating)])>&#9733;</span>
    @endfor
</span>
