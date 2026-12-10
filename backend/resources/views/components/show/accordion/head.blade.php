<div>
    <h2 class="lg:text-lg font-medium text-black">
        <x-button.hover group-hover>
            {{ $title }}
        </x-button.hover>
    </h2>

    @if (!empty($description))
        @if (isset($link) && !empty($link))
            <a href="{{ $link }}">
                <span class="text-sm font-light text-black">
                    {!! $description !!}
                </span>
            </a>
        @else
            <span class="text-sm font-light text-black underline">
                {!! $description !!}
            </span>
        @endif

    @endif
</div>
