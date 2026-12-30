@if (! empty($services))
    <ul class="shell grid grid-cols-2 gap-px border-b border-line text-center lg:grid-cols-4">
        @foreach ($services as $item)
            <li class="px-3 py-5">
                @include('frontend.components.nav-link', ['item' => $item, 'class' => 'inline-flex min-h-6 items-center text-[11px] font-semibold uppercase tracking-[0.18em]'])
            </li>
        @endforeach
    </ul>
@endif
